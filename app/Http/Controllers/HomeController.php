<?php

namespace App\Http\Controllers;

use App\Models\Dessert;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->query('kategori');
        $q = $request->query('q');

        $desserts = Dessert::query()
            ->when($kategori, fn ($query) => $query->where('kategori', $kategori))
            ->when($q, fn ($query) => $query->where('nama_dessert', 'like', "%{$q}%"))
            ->orderBy('nama_dessert')
            ->get();

        $kategoriList = Dessert::select('kategori')->distinct()->orderBy('kategori')->pluck('kategori');

        return view('home', compact('desserts', 'kategoriList', 'kategori', 'q'));
    }
}
