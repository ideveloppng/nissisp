<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SecureMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewChatMessageAlert;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ChatController extends Controller
{
    // Helper to identify DCG V&R
    private function isDcgVr($user) {
        return $user && $user->role === 'dcg' && (stripos($user->name, 'V&R') !== false || stripos($user->name, 'V & R') !== false);
    }

    // Dynamic Chat Matrix
    private function getAllowedChatRoles($user) {
        switch($user->role) {
            case 'cg':  return['cg', 'dcg', 'pso', 'nsa', 'hmi', 'comptroller', 'sa_cgis', 'foreign_attache'];
            case 'pso': return['cg', 'dcg', 'pso', 'nsa', 'hmi', 'comptroller', 'sa_cgis', 'foreign_attache'];
            case 'dcg': 
                return $this->isDcgVr($user) ? ['cg', 'pso', 'comptroller', 'foreign_attache'] :['cg', 'pso', 'comptroller'];
            case 'sa_cgis': return['cg', 'pso', 'foreign_attache'];
            case 'foreign_attache': return ['sa_cgis', 'dcg']; // Filtered further below
            case 'nsa': return ['cg', 'pso'];
            case 'hmi': return ['cg', 'pso'];
            case 'comptroller': return['cg', 'dcg', 'pso']; 
            default:    return[];
        }
    }

    public function index() {
        $currentUser = auth()->user();
        $allowedRoles = $this->getAllowedChatRoles($currentUser);
        
        if ($currentUser->role === 'comptroller') {
            $sentTo = SecureMessage::where('sender_id', $currentUser->id)->pluck('receiver_id')->toArray();
            $receivedFrom = SecureMessage::where('receiver_id', $currentUser->id)->pluck('sender_id')->toArray();
            $contactIds = array_unique(array_merge($sentTo, $receivedFrom));
            $users = User::whereIn('id', $contactIds)->whereIn('role', $allowedRoles)->orderBy('role', 'asc')->get();
        } else {
            $usersQuery = User::whereIn('role', $allowedRoles)->where('id', '!=', $currentUser->id)->orderBy('role', 'asc')->get();
            
            // If FA, ensure they ONLY see the DCG V&R, not all DCGs
            if ($currentUser->role === 'foreign_attache') {
                $usersQuery = $usersQuery->filter(fn($u) => $u->role !== 'dcg' || $this->isDcgVr($u));
            }
            $users = $usersQuery;
        }
        return view('chat.index', compact('users'));
    }

    public function show($id) {
        $currentUser = auth()->user();
        $allowedRoles = $this->getAllowedChatRoles($currentUser);
        $receiver = User::findOrFail($id);
        
        if (!in_array($receiver->role, $allowedRoles)) abort(403, 'Unauthorized communication channel.');
        
        if ($currentUser->role === 'foreign_attache' && $receiver->role === 'dcg' && !$this->isDcgVr($receiver)) {
            abort(403, 'Foreign Attaches can only communicate with DCG V&R.');
        }

        if ($currentUser->role === 'comptroller') {
            $hasHistory = SecureMessage::where(fn($q) => $q->where('sender_id', $receiver->id)->where('receiver_id', $currentUser->id))
                ->orWhere(fn($q) => $q->where('sender_id', $currentUser->id)->where('receiver_id', $receiver->id))->exists();
            if (!$hasHistory) abort(403, 'Comptrollers cannot initiate new conversations.');
            
            $contactIds = array_unique(array_merge(SecureMessage::where('sender_id', $currentUser->id)->pluck('receiver_id')->toArray(), SecureMessage::where('receiver_id', $currentUser->id)->pluck('sender_id')->toArray()));
            $users = User::whereIn('id', $contactIds)->whereIn('role', $allowedRoles)->orderBy('role', 'asc')->get();
        } else {
            $usersQuery = User::whereIn('role', $allowedRoles)->where('id', '!=', $currentUser->id)->orderBy('role', 'asc')->get();
            if ($currentUser->role === 'foreign_attache') {
                $usersQuery = $usersQuery->filter(fn($u) => $u->role !== 'dcg' || $this->isDcgVr($u));
            }
            $users = $usersQuery;
        }

        return view('chat.show', compact('receiver', 'users'));
    }

    public function send(Request $request) {
        $request->validate(['receiver_id' => 'required', 'message' => 'required']);
        $currentUser = auth()->user();
        $allowedRoles = $this->getAllowedChatRoles($currentUser);
        $receiver = User::findOrFail($request->receiver_id);

        if (!in_array($receiver->role, $allowedRoles)) return response()->json(['error' => 'Unauthorized'], 403);
        
        if ($currentUser->role === 'foreign_attache' && $receiver->role === 'dcg' && !$this->isDcgVr($receiver)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        SecureMessage::create([
            'sender_id' => $currentUser->id,
            'receiver_id' => $receiver->id,
            'content' => Crypt::encryptString($request->message),
        ]);
        try { $receiver->notify(new NewChatMessageAlert($currentUser)); } catch (\Exception $e) {}
        return response()->json(['status' => 'sent']);
    }

    public function broadcast(Request $request) {
        if (auth()->user()->role !== 'cg') abort(403, 'Only CG can broadcast');
        $request->validate(['message' => 'required']);
        
        $recipients = User::whereIn('role',['dcg', 'pso', 'nsa', 'hmi', 'comptroller', 'sa_cgis', 'foreign_attache'])->get();
        $sender = auth()->user();
        
        foreach ($recipients as $recipient) {
            SecureMessage::create(['sender_id' => $sender->id, 'receiver_id' => $recipient->id, 'content' => Crypt::encryptString($request->message)]);
            try { $recipient->notify(new NewChatMessageAlert($sender)); } catch (\Exception $e) {}
        }
        return back()->with('success', 'Global command broadcast sent successfully.');
    }

    public function poll($id) {
        $authId = auth()->id();
        SecureMessage::where('expires_at', '<', now())->delete();

        $messages = SecureMessage::where(fn($q) => $q->where('sender_id', $authId)->where('receiver_id', $id))
            ->orWhere(fn($q) => $q->where('sender_id', $id)->where('receiver_id', $authId))
            ->orderBy('created_at', 'desc')->get();

        foreach ($messages as $msg) {
            if ($msg->receiver_id == $authId && is_null($msg->read_at)) {
                $msg->update(['read_at' => now(), 'expires_at' => now()->addMinutes(10)]);
            }
        }

        $formatted = $messages->map(function($msg) use ($authId) {
            try { $decrypted = Crypt::decryptString($msg->content); } catch (\Exception $e) { $decrypted = "[CORRUPTED]"; }
            $secondsLeft = $msg->expires_at ? now()->diffInSeconds($msg->expires_at, false) : 0;
            return[
                'id' => $msg->id, 'content' => $decrypted, 'is_me' => $msg->sender_id === $authId,
                'time' => $msg->created_at->format('H:i'), 'expires_in' => max(0, $secondsLeft), 'is_expiring' => !is_null($msg->expires_at)
            ];
        });
        return response()->json($formatted);
    }

    public function groupChat() {
        $currentUser = auth()->user();
        $allowedRoles = $this->getAllowedChatRoles($currentUser);
        $usersQuery = User::whereIn('role', $allowedRoles)->where('id', '!=', $currentUser->id)->orderBy('role', 'asc')->get();
        if ($currentUser->role === 'foreign_attache') {
            $usersQuery = $usersQuery->filter(fn($u) => $u->role !== 'dcg' || $this->isDcgVr($u));
        }
        $users = $usersQuery;
        return view('chat.group', compact('users'));
    }

    public function sendGroup(Request $request) {
        $request->validate(['message' => 'required']);
        DB::table('group_messages')->insert([
            'sender_id' => auth()->id(),
            'content' => Crypt::encryptString($request->message),
            'expires_at' => now()->addMinutes(10),
            'created_at' => now(),
            'updated_at' => now()
        ]);
        return response()->json(['status' => 'sent']);
    }

    public function pollGroup() {
        DB::table('group_messages')->where('expires_at', '<', now())->delete();
        $messages = DB::table('group_messages')
            ->join('users', 'group_messages.sender_id', '=', 'users.id')
            ->select('group_messages.*', 'users.name', 'users.role')
            ->orderBy('group_messages.created_at', 'desc')->get();

        $authId = auth()->id();
        $formatted = $messages->map(function($msg) use ($authId) {
            try { $decrypted = Crypt::decryptString($msg->content); } catch (\Exception $e) { $decrypted = "[CORRUPTED]"; }
            $secondsLeft = now()->diffInSeconds(Carbon::parse($msg->expires_at), false);
            return[
                'id' => $msg->id, 'sender_name' => $msg->name, 'sender_role' => strtoupper($msg->role),
                'content' => $decrypted, 'is_me' => $msg->sender_id == $authId,
                'time' => Carbon::parse($msg->created_at)->format('H:i'), 'expires_in' => max(0, $secondsLeft), 'is_expiring' => true
            ];
        });
        return response()->json($formatted);
    }
}