<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
{
    $search = $request->search;

    $members = Member::with('user')
        ->when($search, function ($query) use ($search) {

            $query->where('membership_no', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($q) use ($search) {

                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");

                  });

        })
        ->latest()
        ->paginate(10);

    return view('members.index', compact('members', 'search'));
}

    public function create()
    {
        $users = User::whereDoesntHave('member')->get();

        return view('members.create', compact('users'));
    }
    public function store(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'phone' => 'required|max:15',
        'address' => 'required',
        'status' => 'required',
    ]);

    $lastMember = Member::latest()->first();

    $nextId = $lastMember ? $lastMember->id + 1 : 1;

    $membershipNo = 'MEM' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

    Member::create([
        'user_id' => $request->user_id,
        'membership_no' => $membershipNo,
        'phone' => $request->phone,
        'address' => $request->address,
        'status' => $request->status,
    ]);

    return redirect()
        ->route('members.index')
        ->with('success', 'Member Added Successfully.');
}
public function edit(Member $member)
{
    $users = User::all();

    return view('members.edit', compact('member', 'users'));
}
public function update(Request $request, Member $member)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'phone' => 'required|max:15',
        'address' => 'required',
        'status' => 'required',
    ]);

    $member->update([
        'user_id' => $request->user_id,
        'phone' => $request->phone,
        'address' => $request->address,
        'status' => $request->status,
    ]);

    return redirect()
        ->route('members.index')
        ->with('success', 'Member Updated Successfully.');
}
}