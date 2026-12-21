<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::latest()->get();
        return view('announcements.index', compact('announcements'));
    }

    public function create()
    {
        return view('announcements.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'content' => 'required|string|max:500',
            'type' => 'required|in:info,penting,jadwal',
        ]);

        Announcement::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'type' => $validated['type'],
            'show_in_ticker' => $request->boolean('show_in_ticker'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('pengumuman.index')
            ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Announcement $pengumuman)
    {
        return view('announcements.edit', ['announcement' => $pengumuman]);
    }

    public function update(Request $request, Announcement $pengumuman)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'content' => 'required|string|max:500',
            'type' => 'required|in:info,penting,jadwal',
        ]);

        $pengumuman->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'type' => $validated['type'],
            'show_in_ticker' => $request->boolean('show_in_ticker'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('pengumuman.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $pengumuman)
    {
        $pengumuman->delete();

        return redirect()->route('pengumuman.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }
}