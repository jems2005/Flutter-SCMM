<?php

namespace App\Http\Controllers;

use App\Models\Club;
use Illuminate\Http\Request;

class ClubController extends Controller {

    public function index() {
        $clubs = Club::all();
        return view('clubs.index', compact('clubs'));
    }

    public function create() {
        return view('clubs.create');
    }

    public function store(Request $request) {
        Club::create($request->all());
        return redirect('/clubs');
    }

    public function edit($id) {
        $club = Club::findOrFail($id);
        return view('clubs.edit', compact('club'));
    }

    public function update(Request $request, $id) {
        $club = Club::findOrFail($id);
        $club->update($request->all());
        return redirect('/clubs');
    }

    public function destroy($id) {
        $club = Club::findOrFail($id);
        $club->delete();
        return redirect('/clubs');
    }
}
