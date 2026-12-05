<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\User;
use App\Models\Group;
use App\Models\SecureMessage;
use App\Models\DocumentView;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Log;
use App\Notifications\NewInformationAlert;
use App\Notifications\DocumentSharedAlert;
use Carbon\Carbon;

class DocumentController extends Controller
{
    private function isDcgVr($user) {
        return $user && $user->role === 'dcg' && (stripos($user->name, 'V&R') !== false || stripos($user->name, 'V & R') !== false);
    }

    private function visibleDocumentsQuery($user) {
        $query = Document::query();

        if (in_array($user->role, ['admin', 'super_admin'])) {
            return $query;
        }

        return $query->where(function($q) use ($user) {
            $q->whereHas('groups', fn($subQ) => $subQ->where('groups.id', $user->group_id))
              ->orWhereHas('users', fn($subQ) => $subQ->where('users.id', $user->id))
              ->orWhere('uploaded_by', $user->id);
        });
    }

    public function index() {
        $user = auth()->user();

        $accessibleDocsCount = $this->visibleDocumentsQuery($user)->count();
        $newThisWeekCount = $this->visibleDocumentsQuery($user)->where('created_at', '>=', now()->subDays(7))->count();
        $unreadNotifications = $user->unreadNotifications->count();

        $unreadMessages = 0;
        $chatRoles = ['cg', 'dcg', 'pso', 'nsa', 'hmi', 'comptroller', 'sa_cgis', 'foreign_attache'];
        if (in_array($user->role, $chatRoles)) {
            $unreadMessages = SecureMessage::where('receiver_id', $user->id)->whereNull('read_at')->count();
        }

        $canDispatch = in_array($user->role, ['admin', 'super_admin', 'cg', 'dcg', 'pso', 'nsa', 'hmi', 'sa_cgis', 'foreign_attache']);

        return view('dashboard', compact('accessibleDocsCount', 'newThisWeekCount', 'unreadNotifications', 'unreadMessages', 'canDispatch'));
    }

    public function dispatch() {
        $user = auth()->user();
        $userRole = $user->role;
        $groups = collect();

        // 1. FILTER TARGET UNITS
        if (in_array($userRole, ['admin', 'super_admin', 'cg', 'pso'])) {
            $groups = Group::all();
        } elseif ($userRole === 'dcg') {
            if ($this->isDcgVr($user)) {
                $groups = Group::whereNotIn('name',['NSA', 'Ministry of Interior', 'DCG'])->get();
            } else {
                $groups = Group::whereNotIn('name', ['NSA', 'Ministry of Interior', 'DCG', 'Foreign Attache'])->get();
            }
        } elseif (in_array($userRole, ['nsa', 'hmi'])) {
            $groups = Group::whereIn('name', ['CG', 'PSO'])->get();
        } elseif ($userRole === 'sa_cgis') {
            $groups = Group::whereIn('name',['CG', 'PSO', 'Foreign Attache'])->get();
        } elseif ($userRole === 'foreign_attache') {
            $groups = Group::whereIn('name', ['SA-CGIS'])->get();
        }

        // 2. FILTER DIRECT COMMAND PEERS
        $commandPeers = collect();
        if ($userRole === 'cg') {
            $commandPeers = User::whereIn('role',['dcg', 'pso', 'nsa', 'hmi', 'comptroller', 'sa_cgis', 'foreign_attache'])->get();
        } elseif ($userRole === 'dcg') {
            if ($this->isDcgVr($user)) {
                $commandPeers = User::whereIn('role',['cg', 'pso', 'comptroller', 'foreign_attache'])->where('id', '!=', $user->id)->orderBy('role', 'asc')->get();
            } else {
                $commandPeers = User::whereIn('role',['cg', 'pso', 'comptroller'])->where('id', '!=', $user->id)->orderBy('role', 'asc')->get();
            }
        } elseif ($userRole === 'pso') {
            $commandPeers = User::whereIn('role',['cg', 'dcg', 'pso', 'nsa', 'hmi', 'comptroller', 'sa_cgis', 'foreign_attache'])->where('id', '!=', $user->id)->orderBy('role', 'asc')->get();
        } elseif (in_array($userRole, ['nsa', 'hmi'])) {
            $commandPeers = User::whereIn('role', ['cg', 'pso'])->where('id', '!=', $user->id)->orderBy('role', 'asc')->get();
        } elseif ($userRole === 'sa_cgis') {
            $commandPeers = User::whereIn('role',['cg', 'pso', 'foreign_attache'])->where('id', '!=', $user->id)->orderBy('role', 'asc')->get();
        } elseif ($userRole === 'foreign_attache') {
            $commandPeers = User::whereIn('role', ['sa_cgis', 'dcg'])->where('id', '!=', $user->id)->get()
                                ->filter(fn($u) => $u->role !== 'dcg' || $this->isDcgVr($u))->sortBy('role');
        }

        return view('dispatch', compact('groups', 'commandPeers'));
    }

    public function repository() {
        $user = auth()->user();
        $query = Document::with(['groups', 'views.user']);
        
        if (in_array($user->role, ['admin', 'super_admin'])) { 
            $documents = $query->latest()->get(); 
        } else {
            $documents = $query->where(function($q) use ($user) {
                $q->whereHas('groups', fn($subQ) => $subQ->where('groups.id', $user->group_id))
                  ->orWhereHas('users', fn($subQ) => $subQ->where('users.id', $user->id))
                  ->orWhere('uploaded_by', $user->id);
            })->latest()->get();
        }
        
        // Pass same groups/peers to repository for sharing modal
        $userRole = $user->role;
        $groups = collect();
        if (in_array($userRole,['admin', 'super_admin', 'cg', 'pso'])) { 
            $groups = Group::all(); 
        } elseif ($userRole === 'dcg') { 
            if ($this->isDcgVr($user)) { $groups = Group::whereNotIn('name', ['NSA', 'Ministry of Interior', 'DCG'])->get(); } 
            else { $groups = Group::whereNotIn('name', ['NSA', 'Ministry of Interior', 'DCG', 'Foreign Attache'])->get(); }
        } elseif (in_array($userRole, ['nsa', 'hmi'])) { 
            $groups = Group::whereIn('name',['CG', 'PSO'])->get(); 
        } elseif ($userRole === 'sa_cgis') { 
            $groups = Group::whereIn('name', ['CG', 'PSO', 'Foreign Attache'])->get();
        } elseif ($userRole === 'foreign_attache') { 
            $groups = Group::whereIn('name', ['SA-CGIS'])->get(); 
        }
        
        $commandPeers = collect();
        if ($userRole === 'cg') { 
            $commandPeers = User::whereIn('role',['dcg', 'pso', 'nsa', 'hmi', 'comptroller', 'sa_cgis', 'foreign_attache'])->get(); 
        } elseif ($userRole === 'dcg') { 
            if ($this->isDcgVr($user)) { $commandPeers = User::whereIn('role',['cg', 'pso', 'comptroller', 'foreign_attache'])->where('id', '!=', $user->id)->orderBy('role', 'asc')->get(); } 
            else { $commandPeers = User::whereIn('role',['cg', 'pso', 'comptroller'])->where('id', '!=', $user->id)->orderBy('role', 'asc')->get(); }
        } elseif ($userRole === 'pso') { 
            $commandPeers = User::whereIn('role',['cg', 'dcg', 'pso', 'nsa', 'hmi', 'comptroller', 'sa_cgis', 'foreign_attache'])->where('id', '!=', $user->id)->orderBy('role', 'asc')->get(); 
        } elseif (in_array($userRole, ['nsa', 'hmi'])) { 
            $commandPeers = User::whereIn('role', ['cg', 'pso'])->where('id', '!=', $user->id)->orderBy('role', 'asc')->get(); 
        } elseif ($userRole === 'sa_cgis') { 
            $commandPeers = User::whereIn('role',['cg', 'pso', 'foreign_attache'])->where('id', '!=', $user->id)->orderBy('role', 'asc')->get(); 
        } elseif ($userRole === 'foreign_attache') { 
            $commandPeers = User::whereIn('role', ['sa_cgis', 'dcg'])->where('id', '!=', $user->id)->get()->filter(fn($u) => $u->role !== 'dcg' || $this->isDcgVr($u))->sortBy('role'); 
        }

        return view('repository', compact('documents', 'groups', 'commandPeers'));
    }

    public function store(Request $request) {
        if (!in_array($request->user()->role,['admin', 'super_admin', 'cg', 'dcg', 'pso', 'nsa', 'hmi', 'sa_cgis', 'foreign_attache'])) abort(403);
        ini_set('memory_limit', '512M');

        $rules =[
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'doc'   => 'required|array|min:1',
            'doc.*' => 'file|mimes:pdf,jpg,jpeg,png|max:51200',
        ];
        if (in_array($request->user()->role, ['admin', 'super_admin'])) { $rules['groups'] = 'required|array'; }
        $request->validate($rules);

        try {
            $files = $request->file('doc');
            $multiple = count($files) > 1;
            $createdDocs = [];

            foreach ($files as $file) {
                $path = $file->store('docs', 'local');
                $title = $multiple ? $request->title . ' — ' . pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) : $request->title;
                $createdDocs[] = Document::create([
                    'title' => $title,
                    'description' => $request->description,
                    'file_path' => $path,
                    'uploaded_by' => auth()->id(),
                    'is_printable' => $request->has('is_printable'),
                ]);
            }

            $targetGroups =[]; $targetUsersArray =[];
            
            if ($request->has('groups')) {
                $reqGroups = collect($request->groups);
                if (in_array($request->user()->role,['admin', 'super_admin'])) {
                    $reqGroups = $reqGroups->reject(fn($id) => $id == Group::where('name', 'COMMAND')->value('id'));
                } elseif ($request->user()->role === 'dcg') {
                    if ($this->isDcgVr($request->user())) {
                        $bannedIds = Group::whereIn('name', ['NSA', 'Ministry of Interior', 'DCG'])->pluck('id')->toArray();
                    } else {
                        $bannedIds = Group::whereIn('name',['NSA', 'Ministry of Interior', 'DCG', 'Foreign Attache'])->pluck('id')->toArray();
                    }
                    $reqGroups = $reqGroups->reject(fn($id) => in_array($id, $bannedIds));
                } elseif (in_array($request->user()->role, ['nsa', 'hmi'])) {
                    $reqGroups = $reqGroups->intersect(Group::whereIn('name', ['CG', 'PSO'])->pluck('id')->toArray());
                } elseif ($request->user()->role === 'sa_cgis') {
                    $reqGroups = $reqGroups->intersect(Group::whereIn('name', ['CG', 'PSO', 'Foreign Attache'])->pluck('id')->toArray());
                } elseif ($request->user()->role === 'foreign_attache') {
                    $reqGroups = $reqGroups->intersect(Group::whereIn('name', ['SA-CGIS'])->pluck('id')->toArray());
                }
                $targetGroups = array_merge($targetGroups, $reqGroups->toArray());
            }

            if (in_array($request->user()->role,['cg', 'dcg', 'pso', 'nsa', 'hmi', 'sa_cgis', 'foreign_attache']) && $request->has('command_recipients')) {
                if (in_array('all', $request->command_recipients)) {
                    $allowedGroups =[];
                    if ($request->user()->role === 'cg') {
                        $allowedGroups =['DCG', 'PSO', 'NSA', 'HMI', 'COMMAND', 'SA-CGIS', 'Foreign Attache'];
                    } elseif ($request->user()->role === 'dcg') {
                        $allowedGroups = $this->isDcgVr($request->user()) ?['CG', 'PSO', 'COMMAND', 'Foreign Attache'] : ['CG', 'PSO', 'COMMAND'];
                    } elseif ($request->user()->role === 'pso') {
                        $allowedGroups =['CG', 'DCG', 'PSO', 'NSA', 'HMI', 'COMMAND', 'SA-CGIS', 'Foreign Attache'];
                    } elseif (in_array($request->user()->role,['nsa', 'hmi'])) {
                        $allowedGroups = ['CG', 'PSO'];
                    } elseif ($request->user()->role === 'sa_cgis') {
                        $allowedGroups = ['CG', 'PSO', 'Foreign Attache'];
                    } elseif ($request->user()->role === 'foreign_attache') {
                        $allowedGroups = ['SA-CGIS'];
                    }
                    
                    $targetGroups = array_merge($targetGroups, Group::whereIn('name', $allowedGroups)->pluck('id')->toArray());
                } else {
                    $targetUsers = collect($request->command_recipients);
                    if ($request->user()->role === 'dcg') {
                        if ($this->isDcgVr($request->user())) {
                            $targetUsers = $targetUsers->intersect(User::whereIn('role',['cg', 'pso', 'comptroller', 'foreign_attache'])->pluck('id')->toArray());
                        } else {
                            $targetUsers = $targetUsers->intersect(User::whereIn('role', ['cg', 'pso', 'comptroller'])->pluck('id')->toArray());
                        }
                    } elseif (in_array($request->user()->role,['nsa', 'hmi'])) {
                        $targetUsers = $targetUsers->intersect(User::whereIn('role', ['cg', 'pso'])->pluck('id')->toArray());
                    } elseif ($request->user()->role === 'sa_cgis') {
                        $targetUsers = $targetUsers->intersect(User::whereIn('role', ['cg', 'pso', 'foreign_attache'])->pluck('id')->toArray());
                    } elseif ($request->user()->role === 'foreign_attache') {
                        $allowedUserIds = User::whereIn('role', ['sa_cgis', 'dcg'])->get()->filter(fn($u) => $u->role !== 'dcg' || $this->isDcgVr($u))->pluck('id')->toArray();
                        $targetUsers = $targetUsers->intersect($allowedUserIds);
                    }
                    $targetUsersArray = $targetUsers->toArray();
                }
            }

            $allRecipients = collect();
            if (!empty($targetGroups)) $allRecipients = $allRecipients->merge(User::whereIn('group_id', $targetGroups)->where('is_active', true)->get());
            if (!empty($targetUsersArray)) $allRecipients = $allRecipients->merge(User::whereIn('id', $targetUsersArray)->where('is_active', true)->get());

            $rolesToNotify =['admin', 'super_admin'];
            if ($request->user()->role !== 'cg') $rolesToNotify[] = 'cg';
            $allRecipients = $allRecipients->merge(User::whereIn('role', $rolesToNotify)->where('is_active', true)->get());
            $allRecipients = $allRecipients->reject(fn($user) => $user->id === auth()->id())->unique('id');

            foreach ($createdDocs as $doc) {
                $doc->groups()->sync(array_unique($targetGroups));
                if (!empty($targetUsersArray)) $doc->users()->sync($targetUsersArray);

                try {
                    Notification::send($allRecipients, new NewInformationAlert($doc));
                } catch (\Exception $e) { Log::error('Notification Failed: ' . $e->getMessage()); }
            }

            if (count($createdDocs) === 1) {
                $shareableLink = URL::temporarySignedRoute('share.page', now()->addHours(24), ['id' => $createdDocs[0]->id]);
                $request->session()->put('share_link', $shareableLink);
                $request->session()->put('success', 'Document uploaded successfully.');
            } else {
                $request->session()->put('success', count($createdDocs) . ' documents uploaded successfully.');
            }

            return redirect()->route('command.dispatch');

        } catch (\Exception $e) {
            return redirect()->route('command.dispatch')->withErrors(['msg' => 'Upload Error: ' . $e->getMessage()]);
        }
    }

    public function share(Request $request, $id) {
        $doc = Document::findOrFail($id);
        $user = auth()->user();
        
        $hasAccess = in_array($user->role,['admin', 'super_admin']) || $doc->uploaded_by === $user->id || $doc->groups->contains($user->group_id) || $doc->users->contains($user->id);
        if (!$hasAccess) abort(403, 'Permission denied.');

        $targetGroups =[]; $targetUsersArray =[]; 

        if ($request->has('groups')) {
            $reqGroups = collect($request->groups);
            if ($user->role === 'dcg') {
                if ($this->isDcgVr($user)) {
                    $bannedIds = Group::whereIn('name',['NSA', 'Ministry of Interior', 'DCG'])->pluck('id')->toArray();
                } else {
                    $bannedIds = Group::whereIn('name',['NSA', 'Ministry of Interior', 'DCG', 'Foreign Attache'])->pluck('id')->toArray();
                }
                $reqGroups = $reqGroups->reject(fn($gId) => in_array($gId, $bannedIds));
            } elseif (in_array($user->role, ['nsa', 'hmi'])) {
                $reqGroups = $reqGroups->intersect(Group::whereIn('name', ['CG', 'PSO'])->pluck('id')->toArray());
            } elseif ($user->role === 'sa_cgis') {
                $reqGroups = $reqGroups->intersect(Group::whereIn('name', ['CG', 'PSO', 'Foreign Attache'])->pluck('id')->toArray());
            } elseif ($user->role === 'foreign_attache') {
                $reqGroups = $reqGroups->intersect(Group::whereIn('name', ['SA-CGIS'])->pluck('id')->toArray());
            }
            $targetGroups = $reqGroups->toArray();
        }

        if (in_array($user->role,['cg', 'dcg', 'pso', 'nsa', 'hmi', 'sa_cgis', 'foreign_attache']) && $request->has('command_recipients')) {
            if (in_array('all', $request->command_recipients)) {
                $allowedGroups = [];
                if ($user->role === 'cg') $allowedGroups =['DCG', 'PSO', 'NSA', 'HMI', 'COMMAND', 'SA-CGIS', 'Foreign Attache'];
                elseif ($user->role === 'dcg') {
                    $allowedGroups = $this->isDcgVr($user) ? ['CG', 'PSO', 'COMMAND', 'Foreign Attache'] :['CG', 'PSO', 'COMMAND'];
                }
                elseif ($user->role === 'pso') $allowedGroups =['CG', 'DCG', 'PSO', 'NSA', 'HMI', 'COMMAND', 'SA-CGIS', 'Foreign Attache'];
                elseif (in_array($user->role,['nsa', 'hmi'])) $allowedGroups = ['CG', 'PSO'];
                elseif ($user->role === 'sa_cgis') $allowedGroups = ['CG', 'PSO', 'Foreign Attache'];
                elseif ($user->role === 'foreign_attache') $allowedGroups = ['SA-CGIS'];
                $targetGroups = array_merge($targetGroups, Group::whereIn('name', $allowedGroups)->pluck('id')->toArray());
            } else {
                $targetUsers = collect($request->command_recipients);
                if ($user->role === 'dcg') {
                    if ($this->isDcgVr($user)) {
                        $targetUsers = $targetUsers->intersect(User::whereIn('role',['cg', 'pso', 'comptroller', 'foreign_attache'])->pluck('id')->toArray());
                    } else {
                        $targetUsers = $targetUsers->intersect(User::whereIn('role',['cg', 'pso', 'comptroller'])->pluck('id')->toArray());
                    }
                } elseif (in_array($user->role, ['nsa', 'hmi'])) {
                    $targetUsers = $targetUsers->intersect(User::whereIn('role', ['cg', 'pso'])->pluck('id')->toArray());
                } elseif ($user->role === 'sa_cgis') {
                    $targetUsers = $targetUsers->intersect(User::whereIn('role', ['cg', 'pso', 'foreign_attache'])->pluck('id')->toArray());
                } elseif ($user->role === 'foreign_attache') {
                    $allowedUserIds = User::whereIn('role', ['sa_cgis', 'dcg'])->get()->filter(fn($u) => $u->role !== 'dcg' || $this->isDcgVr($u))->pluck('id')->toArray();
                    $targetUsers = $targetUsers->intersect($allowedUserIds);
                }
                $targetUsersArray = $targetUsers->toArray();
            }
        }

        if (empty($targetGroups) && empty($targetUsersArray)) return back()->withErrors(['msg' => 'Please select recipient.']);

        $doc->groups()->syncWithoutDetaching(array_unique($targetGroups));
        if (!empty($targetUsersArray)) $doc->users()->syncWithoutDetaching($targetUsersArray);

        try {
            $allRecipients = collect();
            if (!empty($targetGroups)) $allRecipients = $allRecipients->merge(User::whereIn('group_id', $targetGroups)->where('is_active', true)->get());
            if (!empty($targetUsersArray)) $allRecipients = $allRecipients->merge(User::whereIn('id', $targetUsersArray)->where('is_active', true)->get());
            $allRecipients = $allRecipients->reject(fn($u) => $u->id === $user->id);
            Notification::send($allRecipients->unique('id'), new DocumentSharedAlert($doc, $user));
        } catch (\Exception $e) {}

        return back()->with('success', 'Document forwarded successfully.');
    }

    public function checkNewDocuments(Request $request) { 
        $lastCheck = $request->query('timestamp'); 
        $user = auth()->user();

        $fileQuery = Document::where('created_at', '>', $lastCheck);
        
        if (!in_array($user->role,['admin', 'super_admin'])) {
            $fileQuery->where(function($q) use ($user) {
                $q->whereHas('groups', function($subQ) use ($user) {
                    $subQ->where('groups.id', $user->group_id);
                })->orWhereHas('users', function($subQ) use ($user) {
                    $subQ->where('users.id', $user->id);
                })->orWhere('uploaded_by', $user->id);
            });
        }
        
        $newDocs = $fileQuery->count();

        $unreadMessages = 0;
        if (in_array($user->role,['cg', 'dcg', 'pso', 'nsa', 'hmi', 'comptroller', 'sa_cgis', 'foreign_attache'])) {
            $unreadMessages = SecureMessage::where('receiver_id', $user->id)
                ->whereNull('read_at')->count();
        }

        return response()->json([
            'new_docs' => $newDocs,
            'new_messages' => $unreadMessages,
            'timestamp' => Carbon::now()->toDateTimeString()
        ]);
    }
    
    public function viewPage(Request $request, $id) {
        $doc = Document::findOrFail($id);
        $user = auth()->user();
        $hasAccess = in_array($user->role, ['admin', 'super_admin']) || $doc->uploaded_by === $user->id || $doc->groups->contains($user->group_id) || $doc->users->contains($user->id);
        if (!$hasAccess) abort(403, 'UNAUTHORIZED ACCESS LOGGED');
        DocumentView::firstOrCreate(['document_id' => $doc->id, 'user_id' => $user->id], ['viewed_at' => now()]);
        return view('secure-viewer',['document' => $doc, 'streamUrl' => route('document.file', $id)]);
    }

    public function streamDocument(Request $request, $id) {
        $doc = Document::findOrFail($id);
        if (!Storage::disk('local')->exists($doc->file_path)) abort(404);
        return response()->file(Storage::disk('local')->path($doc->file_path));
    }

    public function destroy(Request $request, $id) { 
        if ($request->user()->role !== 'super_admin') abort(403);
        $doc = Document::findOrFail($id);
        if (Storage::disk('local')->exists($doc->file_path)) Storage::disk('local')->delete($doc->file_path);
        $doc->delete();
        return back()->with('success', 'Document permanently deleted.');
    }

    public function sharedPage(Request $request, $id) { 
        if (!$request->hasValidSignature()) abort(403, 'Link Expired or Invalid');
         
        if (!auth()->check()) {
            session()->put('url.intended', $request->fullUrl());
            return redirect()->route('login')->withErrors(['msg' => 'Authentication required to view this classified document.']);
        }

        $doc = Document::findOrFail($id);
        $user = auth()->user();
         
        $hasAccess = in_array($user->role, ['admin', 'super_admin']) 
                      || $doc->uploaded_by === $user->id
                      || $doc->groups->contains($user->group_id)
                      || $doc->users->contains($user->id);

        if (!$hasAccess) abort(403, 'Access Denied: You do not have clearance for this document.');
         
        DocumentView::firstOrCreate(['document_id' => $doc->id, 'user_id' => $user->id],['viewed_at' => now()]);

        $streamUrl = URL::temporarySignedRoute('share.stream', now()->addHours(2), ['id' => $doc->id]);
        return view('secure-viewer',['document' => $doc, 'streamUrl' => $streamUrl, 'isShared' => true]);
    }

    public function sharedStream(Request $request, $id) { 
        if (!$request->hasValidSignature()) abort(403);
        if (!auth()->check()) abort(403, 'Unauthenticated');
        $doc = Document::findOrFail($id);
        return response()->file(Storage::disk('local')->path($doc->file_path));
    }
}