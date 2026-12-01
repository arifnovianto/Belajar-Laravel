<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::all();
        return view('buku.index', ['buku' => $buku]);
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        Buku::create([
            'judul'     => $request->judul,
            'pengarang' => $request->pengarang,
            'harga'     => $request->harga,
            'stok'      => $request->stok,
        ]);

        return redirect('/buku');
    }

    public function edit($id)
    {
        $buku = Buku::find($id);
        return view('buku.edit', ['buku' => $buku]);
    }

    public function update(Request $request, $id)
    {
        Buku::where('id', $id)->update([
            'judul'     => $request->judul,
            'pengarang' => $request->pengarang,
            'harga'     => $request->harga,
            'stok'      => $request->stok,
        ]);

        return redirect('/buku');
    }

    public function destroy($id)
    {
        Buku::find($id)->delete();
        return redirect('/buku');
    }
}
