<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Psikolog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PsikologController extends Controller
{
    public function index(): View
    {
        $psikologs = Psikolog::withCount('jadwals')->latest()->get();

        return view('admin.psikolog.index', compact('psikologs'));
    }

    public function create(): View
    {
        return view('admin.psikolog.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'spesialisasi' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'tarif' => ['required', 'integer', 'min:0'],
            'alamat_praktik' => ['required', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'nama.required' => 'Nama psikolog wajib diisi.',
            'spesialisasi.required' => 'Spesialisasi wajib diisi.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'tarif.required' => 'Tarif konseling wajib diisi.',
            'tarif.integer' => 'Tarif harus berupa angka bulat.',
            'alamat_praktik.required' => 'Alamat praktik wajib diisi.',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('psikolog', 'public');
        }

        Psikolog::create($validated);

        return redirect()->route('admin.psikolog.index')
            ->with('success', 'Data psikolog berhasil ditambahkan.');
    }

    public function edit(Psikolog $psikolog): View
    {
        return view('admin.psikolog.edit', compact('psikolog'));
    }

    public function update(Request $request, Psikolog $psikolog): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'spesialisasi' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'tarif' => ['required', 'integer', 'min:0'],
            'alamat_praktik' => ['required', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'nama.required' => 'Nama psikolog wajib diisi.',
            'spesialisasi.required' => 'Spesialisasi wajib diisi.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'tarif.required' => 'Tarif konseling wajib diisi.',
            'tarif.integer' => 'Tarif harus berupa angka bulat.',
            'alamat_praktik.required' => 'Alamat praktik wajib diisi.',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($request->hasFile('foto')) {
            if ($psikolog->foto) {
                Storage::disk('public')->delete($psikolog->foto);
            }
            $validated['foto'] = $request->file('foto')->store('psikolog', 'public');
        }

        $psikolog->update($validated);

        return redirect()->route('admin.psikolog.index')
            ->with('success', 'Data psikolog berhasil diperbarui.');
    }

    public function destroy(Psikolog $psikolog): RedirectResponse
    {
        if ($psikolog->foto) {
            Storage::disk('public')->delete($psikolog->foto);
        }

        $psikolog->delete();

        return redirect()->route('admin.psikolog.index')
            ->with('success', 'Data psikolog berhasil dihapus.');
    }
}
