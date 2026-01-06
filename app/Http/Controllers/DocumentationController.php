<?php

namespace App\Http\Controllers;

use App\Models\Documentation;
use App\Models\Presence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentationController extends Controller
{
    public function index()
    {
        $documentations = Documentation::with('presence')->latest()->get();
        return view('documentation.index', compact('documentations'));
    }

    public function create()
    {
        $presences = Presence::all();
        return view('documentation.create', compact('presences'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'presence_id' => 'required|exists:presences,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|file|mimes:jpg,png,pdf,doc,docx|max:2048'
        ]);

        $data = $request->only('presence_id','title','description');

        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('documentation', 'public');
        }

        Documentation::create($data);

        return redirect()->route('documentation.index')->with('success', 'Dokumentasi berhasil ditambahkan.');
    }

    public function edit(Documentation $documentation)
    {
        $presences = Presence::all();
        return view('documentation.edit', compact('documentation', 'presences'));
    }

    public function update(Request $request, Documentation $documentation)
    {
        $request->validate([
            'presence_id' => 'required|exists:presences,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|file|mimes:jpg,png,pdf,doc,docx|max:2048'
        ]);

        $data = $request->only('presence_id','title','description');

        // Jika ada file baru, hapus file lama
        if ($request->hasFile('file')) {
            if ($documentation->file) {
                Storage::disk('public')->delete($documentation->file);
            }
            $data['file'] = $request->file('file')->store('documentation', 'public');
        }

        $documentation->update($data);

        return redirect()->route('documentation.index')->with('success', 'Dokumentasi berhasil diperbarui.');
    }

    public function destroy(Documentation $documentation)
    {
        if ($documentation->file) {
            Storage::disk('public')->delete($documentation->file);
        }

        $documentation->delete();
        return back()->with('success', 'Dokumentasi berhasil dihapus.');
    }
}
