<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\GaleriProgram;
use App\Models\AboutPage;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $programs = Program::orderBy('nama_program')->get();
        $galeriPreview = GaleriProgram::latest()->take(3)->get();
        $aboutPage = AboutPage::first();

        return view('home', compact('programs', 'galeriPreview', 'aboutPage'));
    }

    public function editAbout()
    {
        $aboutPage = AboutPage::firstOrCreate([], [
            'judul' => 'Lembaga Pelatihan Kerja Jepang Terpercaya',
            'paragraf_1' => 'LPK Hoshizora Gakuin adalah lembaga pelatihan kerja yang fokus pada persiapan tenaga kerja Indonesia untuk bekerja di Jepang. Didirikan sejak 2016, kami telah membantu lebih dari 500 alumni mewujudkan mimpi mereka berkarir di Negeri Sakura.',
            'paragraf_2' => 'Dengan instruktur berpengalaman, fasilitas modern, dan kurikulum yang terus diperbarui sesuai kebutuhan industri Jepang, kami berkomitmen memberikan yang terbaik untuk setiap peserta didik kami.',
            'poin' => "Terdaftar resmi di Kemnaker RI\nInstruktur bersertifikat & berpengalaman\nFasilitas belajar modern & nyaman\nJaminan penyaluran kerja ke Jepang",
        ]);
        return view('about.edit', compact('aboutPage'));
    }

    public function updateAbout(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'paragraf_1' => ['required', 'string'],
            'paragraf_2' => ['required', 'string'],
            'poin' => ['required', 'string'],
        ]);
        $aboutPage = AboutPage::first();
        if (!$aboutPage) $aboutPage = new AboutPage();
        $aboutPage->fill($validated)->save();

        return redirect()->route('home')->with('pesan', 'Konten Tentang Kami berhasil diperbarui.');
    }
}
