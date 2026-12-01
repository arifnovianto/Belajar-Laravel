@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')

    <h1 class="text-3xl font-bold text-green-700 mb-6">Edit Buku</h1>

    <div class="bg-white rounded-xl shadow p-6 max-w-lg">
        <form method="POST" action="/buku/{{ $buku->id }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Judul</label>
                <input type="text" name="judul"
                    value="{{ $buku->judul }}"
                    class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-400"
                    required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Pengarang</label>
                <input type="text" name="pengarang"
                    value="{{ $buku->pengarang }}"
                    class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-400"
                    required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Harga</label>
                <input type="number" name="harga"
                    value="{{ $buku->harga }}"
                    class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-400"
                    required>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium mb-1">Stok</label>
                <input type="number" name="stok"
                    value="{{ $buku->stok }}"
                    class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-400"
                    required>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                    class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">
                    Update
                </button>
                <a href="/buku"
                    class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">
                    Batal
                </a>
            </div>
        </form>
    </div>

@endsection
