<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Club;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::with('club')->get();
        return view('members.index', compact('members'));
    }
    public function create()
    {
        $clubs = Club::all();
        return view('members.create', compact('clubs'));
    }
    public function store(Request $r)
    {
        Member::create($r->all());
        return redirect()->route('members.index');
    }
    public function edit(Member $member)
    {
        $clubs = Club::all();
        return view('members.edit', compact('member', 'clubs'));
    }
    public function update(Request $r, Member $member)
    {
        $member->update($r->all());
        return redirect()->route('members.index');
    }
    public function destroy(Member $member)
    {
        $member->delete();
        return redirect()->route('members.index');
    }
}
