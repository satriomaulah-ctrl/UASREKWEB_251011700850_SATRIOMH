<?php

namespace App\Http\Controllers;

use App\Models\Dessert;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DessertController extends Controller
{
    private function rules(bool $isUpdate = false): array
    {
        return [
            'nama_dessert' => 'required|string|max:100',
            'komposisi' => 'required|string|max:500',
            'harga' => 'required|integer|min:0|max:99999999',
            'kategori' => ['required', Rule::in(Dessert::KATEGORI)],
            'gambar' => ($isUpdate ? 'nullable' : 'required') . '|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    private function messages(): array
    {
        return [
            'nama_dessert.required' => 'Nama dessert wajib diisi.',
            'nama_dessert.max' => 'Nama dessert maksimal 100 karakter.',
            'komposisi.required' => 'Komposisi wajib diisi.',
            'komposisi.max' => 'Komposisi maksimal 500 karakter.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.integer' => 'Harga harus berupa angka bulat.',
            'harga.min' => 'Harga tidak boleh negatif.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'kategori.in' => 'Kategori tidak valid.',
            'gambar.required' => 'Gambar wajib diunggah.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    public function index()
    {
        $desserts = Dessert::orderByDesc('id_dessert')->get();
        return view('admin.dessert.index', compact('desserts'));
    }

    public function create()
    {
        return view('admin.dessert.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());
        $data['gambar'] = $request->file('gambar')->store('desserts', 'public');

        Dessert::create($data);

        return redirect()->route('admin.dessert.index')->with('success', 'Data dessert berhasil ditambahkan.');
    }

    public function show(Dessert $dessert)
    {
        return view('admin.dessert.show', compact('dessert'));
    }

    public function edit(Dessert $dessert)
    {
        return view('admin.dessert.edit', compact('dessert'));
    }

    public function update(Request $request, Dessert $dessert)
    {
        $data = $request->validate($this->rules(true), $this->messages());

        if ($request->hasFile('gambar')) {
            Storage::disk('public')->delete($dessert->gambar);
            $data['gambar'] = $request->file('gambar')->store('desserts', 'public');
        } else {
            unset($data['gambar']);
        }

        $dessert->update($data);

        return redirect()->route('admin.dessert.index')->with('success', 'Data dessert berhasil diperbarui.');
    }

    public function destroy(Dessert $dessert)
    {
        Storage::disk('public')->delete($dessert->gambar);
        $dessert->delete();

        return redirect()->route('admin.dessert.index')->with('success', 'Data dessert berhasil dihapus.');
    }

    public function exportPdf()
    {
        $desserts = Dessert::orderBy('id_dessert')->get();

        return Pdf::loadView('admin.dessert.pdf', compact('desserts'))
            ->setPaper('a4', 'landscape')
            ->download('laporan-menu-dessert.pdf');
    }
}
