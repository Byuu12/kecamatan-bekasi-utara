<?php

namespace App\Http\Controllers;

use App\Models\PublicInfo;
use Illuminate\Http\Request;

class PublicInfoController extends Controller
{
    private array $iconOptions = [
        'clipboard' => 'Ketentuan / Dokumen',
        'clock' => 'Jam Operasional / Waktu',
        'shield' => 'Keamanan / Bebas Pungli',
        'accessibility' => 'Aksesibilitas / Ramah Warga',
        'megaphone' => 'Pengumuman / Imbauan',
        'building' => 'Gedung / Instansi',
        'info' => 'Informasi Umum',
    ];

    public function index()
    {
        $infos = PublicInfo::orderBy('sort_order')->orderBy('id')->get();
        return view('public_infos.index', compact('infos'));
    }

    public function create()
    {
        $iconOptions = $this->iconOptions;
        return view('public_infos.create', compact('iconOptions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'icon' => 'required|string|max:40',
            'theme' => 'required|in:blue,amber,green',
            'sort_order' => 'required|integer|min:1|max:99',
            'points_text' => 'required|string',
        ]);

        PublicInfo::create([
            'title' => $validated['title'],
            'icon' => $validated['icon'],
            'theme' => $validated['theme'],
            'sort_order' => $validated['sort_order'],
            'points' => $this->linesToArray($validated['points_text']),
        ]);

        return redirect()->route('info-masyarakat.index')
            ->with('success', 'Informasi masyarakat berhasil ditambahkan.');
    }

    public function edit(PublicInfo $info_masyarakat)
    {
        $iconOptions = $this->iconOptions;
        return view('public_infos.edit', [
            'info' => $info_masyarakat,
            'iconOptions' => $iconOptions,
        ]);
    }

    public function update(Request $request, PublicInfo $info_masyarakat)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'icon' => 'required|string|max:40',
            'theme' => 'required|in:blue,amber,green',
            'sort_order' => 'required|integer|min:1|max:99',
            'points_text' => 'required|string',
        ]);

        $info_masyarakat->update([
            'title' => $validated['title'],
            'icon' => $validated['icon'],
            'theme' => $validated['theme'],
            'sort_order' => $validated['sort_order'],
            'points' => $this->linesToArray($validated['points_text']),
        ]);

        return redirect()->route('info-masyarakat.index')
            ->with('success', 'Informasi masyarakat berhasil diperbarui.');
    }

    public function destroy(PublicInfo $info_masyarakat)
    {
        $info_masyarakat->delete();

        return redirect()->route('info-masyarakat.index')
            ->with('success', 'Informasi masyarakat berhasil dihapus.');
    }

    private function linesToArray(string $text): array
    {
        return array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $text))
        ));
    }
}