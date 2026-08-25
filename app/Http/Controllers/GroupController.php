<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    // Show the Management Page
    public function index()
    {
        // FIX: Check for 'super_admin', not 'admin'
        if (auth()->user()->role !== 'super_admin') abort(403, 'Access Restricted to Super Admin');

        $groups = Group::withCount('users')->get();
        return view('admin.groups', compact('groups'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'super_admin') abort(403);

        $request->validate(['name' => 'required|string|max:50|unique:groups']);

        Group::create(['name' => $request->name]);

        return back()->with('success', 'Group created successfully.');
    }

    public function destroy(Request $request, $id)
    {
        if (auth()->user()->role !== 'super_admin') abort(403);

        $group = Group::findOrFail($id);

        if ($group->users()->count() > 0) {
            return back()->withErrors(['msg' => 'Cannot delete group. Re-assign members first.']);
        }

        $group->delete();

        return back()->with('success', 'Group deleted.');
    }
}
