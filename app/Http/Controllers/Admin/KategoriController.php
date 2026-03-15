<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::latest()->paginate(10);
        return view('admin.kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|max:100|unique:kategori',
            'deskripsi' => 'nullable'
        ]);

        // Generate slug dari nama kategori
        $validated['slug'] = Str::slug($validated['nama_kategori']);

        Kategori::create($validated);

        return redirect()->route('admin.kategori.index')
                        ->with('success', 'Kategori berhasil ditambahkan');
    }

    public function show(Kategori $kategori)
    {
        $events = $kategori->events()->withCount('pendaftaran')->latest()->paginate(10);
        return view('admin.kategori.show', compact('kategori', 'events'));
    }

    public function edit(Kategori $kategori)
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|max:100|unique:kategori,nama_kategori,' . $kategori->id,
            'deskripsi' => 'nullable'
        ]);
        if ($kategori->nama_kategori !== $validated['nama_kategori']) {
            $validated['slug'] = Str::slug($validated['nama_kategori']);
        }

        $kategori->update($validated);

        return redirect()->route('admin.kategori.index')
                        ->with('success', 'Kategori berhasil diperbarui');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->events()->count() > 0) {
            return redirect()->route('admin.kategori.index')
                            ->with('error', 'Tidak dapat menghapus kategori karena masih digunakan oleh beberapa event');
        }

        $kategori->delete();

        return redirect()->route('admin.kategori.index')
                        ->with('success', 'Kategori berhasil dihapus');
    }
}
