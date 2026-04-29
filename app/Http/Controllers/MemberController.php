<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->toString();
        $perPage = $request->integer('per_page', 10);
        $perPage = in_array($perPage, [5, 10, 25, 50], true) ? $perPage : 10;

        $members = Member::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('member_number', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhereRaw('CAST(birth_date AS TEXT) LIKE ?', ["%{$search}%"]);
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('members.index', compact('members', 'search', 'perPage'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_number' => 'required|unique:members,member_number',
            'name' => 'required|string|max:255',
            'birth_date' => 'required|date',
        ]);

        Member::create($validated);

        return redirect()->route('members.index')
            ->with('success', 'Member created successfully.');
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function show(Member $member)
    {
        $member->loadCount([
            'borrowings',
            'activeBorrowings',
        ]);

        $borrowings = $member->borrowings()
            ->with('book')
            ->latest()
            ->take(5)
            ->get();

        return view('members.show', compact('member', 'borrowings'));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'member_number' => 'required|unique:members,member_number,' . $member->id,
            'name' => 'required|string|max:255',
            'birth_date' => 'required|date',
        ]);

        $member->update($validated);

        return redirect()->route('members.index')
            ->with('success', 'Member updated successfully.');
    }

    public function destroy(Member $member)
    {
        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Member deleted successfully.');
    }
}
