<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function index()
    {
        $groups = Group::orderBy('start_from')->get();
        return view('groups.index', compact('groups'));
    }

    public function create()
    {
        return view('groups.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'start_from' => 'required|date',
            'is_active' => 'nullable',
        ]);

        $data['is_active'] = $request->has('is_active');

        Group::create($data);

        return redirect()->route('groups.index');
    }

    public function show(Group $group)
    {
        $group->load('students');
        return view('groups.show', compact('group'));
    }
}
