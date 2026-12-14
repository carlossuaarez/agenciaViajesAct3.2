<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index()
    {
        $notes = Note::all();
        return view('notes.index', compact('notes'));
    }

    public function create()
    {
        return view('notes.create');
    }

    public function store(Request $request)
    {
        $done = $request->has('done') ? 1 : 0;

        Note::create([
            'title' => $request->title,
            'description' => $request->description,
            'date' => $request->date,
            'done' => $done,
        ]);

        return redirect()->route('note.index');
    }

    public function show(Note $note)
    {
        return view('notes.show', compact('note'));
    }

    public function edit(Note $note)
    {
        return view('notes.edit', compact('note'));
    }

    public function update(Request $request, Note $note)
    {
        $done = $request->has('done') ? 1 : 0;

        $note->update([
            'title' => $request->title,
            'description' => $request->description,
            'date' => $request->date,
            'done' => $done,
        ]);

        return redirect()->route('note.index');
    }

    public function destroy(Note $note)
    {
        $note->delete();
        return redirect()->route('note.index');
    }
}