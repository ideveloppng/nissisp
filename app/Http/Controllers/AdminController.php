<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Helpers\AuditLogger;

class AdminController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'super_admin') abort(403, 'Restricted to Super Admin');

        $groups = Group::with(['users' => function($q) {
            $q->whereIn('role',['member', 'cg', 'dcg', 'pso', 'nsa', 'hmi', 'comptroller', 'sa_cgis', 'foreign_attache']);
        }])->get();

        $orphanedUsers = User::whereNull('group_id')
                             ->whereIn('role',['member', 'cg', 'dcg', 'pso', 'nsa', 'hmi', 'comptroller', 'sa_cgis', 'foreign_attache'])
                             ->get();

        return view('admin.members', compact('groups', 'orphanedUsers'));
    }

    public function manageAdmins()
    {
        if (auth()->user()->role !== 'super_admin') abort(403);
        $admins = User::where('role', 'admin')->latest()->get();
        return view('admin.administrators', compact('admins'));
    }

    public function createMember(Request $request)
    {
        if (auth()->user()->role !== 'super_admin') abort(403);

        $request->validate([
            'group_id' => 'required|exists:groups,id',
        ]);

        $group = Group::findOrFail($request->group_id);
        $groupName = strtoupper($group->name);
        $isCgOrDcg = in_array($groupName, ['CG', 'DCG']);

        $request->validate([
            'name' => ['required', 'string', 'max:255', 'regex:/^[\pL\s\'-]+$/u'],
            'service_number' => array_values(array_filter([
                'required',
                'string',
                'max:50',
                'unique:users',
                $isCgOrDcg ? null : 'regex:/^NIS\/\d{5}$/',
            ])),
            'email' => ['required', 'string', 'email:rfc', 'max:255', 'unique:users'],
        ], [
            'name.regex' => 'Name may only contain letters, spaces, hyphens, and apostrophes.',
            'service_number.regex' => 'Service ID must be in the format NIS/XXXXX (5 digits), e.g. NIS/12345.',
            'email.email' => 'Please enter a valid email address.',
        ]);

        $role = 'member';
        if ($groupName === 'CG') {
            $role = 'cg';
        } elseif ($groupName === 'DCG') {
            $role = 'dcg';
        } elseif ($groupName === 'PSO') {
            $role = 'pso';
        } elseif ($groupName === 'NSA') {
            $role = 'nsa';
        } elseif ($groupName === 'MINISTRY OF INTERIOR') {
            $role = 'hmi'; 
        } elseif ($groupName === 'COMMAND') {
            $role = 'comptroller'; 
        } elseif ($groupName === 'SA-CGIS') {
            $role = 'sa_cgis'; 
        } elseif ($groupName === 'FOREIGN ATTACHE') {
            $role = 'foreign_attache'; 
        }

        $passcode = $this->generatePasscode();

        $user = User::create([
            'name' => $request->name, 
            'service_number' => $request->service_number,
            'email' => $request->email,
            'phone' => null, 
            'group_id' => $request->group_id, 
            'role' => $role,
            'password' => Hash::make($passcode),
        ]);

        if (class_exists(AuditLogger::class)) { AuditLogger::log('CREATE_USER', "Created User: {$user->service_number} as {$role}"); }
        
        return back()->with('user_created',[
            'name' => $user->name, 'passcode' => $passcode, 'role' => $role
        ]);
    }

    public function createAdmin(Request $request) { /* Same as before */ return back(); }
    public function deleteUser($id) { 
        $user = User::findOrFail($id); 
        $user->delete(); 
        return back()->with('success', 'Deleted'); 
    }

    private function generatePasscode() {
        $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charLength = strlen($chars);
        $randomStr = '';
        for ($i = 0; $i < 8; $i++) { $randomStr .= $chars[random_int(0, $charLength - 1)]; }
        $randomUpper = chr(random_int(65, 90)); 
        $randomNumber = random_int(0, 9);
        return $randomStr . $randomNumber . '@' . $randomUpper;
    }
}