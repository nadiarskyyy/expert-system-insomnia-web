@extends('layouts.app')

@section('title', 'Edit Penyakit')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            <i class="fas fa-edit mr-2 text-blue-600"></i>Edit Penyakit
        </h2>

        <form action="{{ route('penyakit.update', $penyakit->id_penyakit) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label for="nama_penyakit" class="block text-sm font-medium text-gray-700">Nama Penyakit</label>
                    <input type="text" name="nama_penyakit" id="nama_penyakit" 
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                           value="{{ old('nama_penyakit', $penyakit->nama_penyakit) }}" required>
                    @error('nama_penyakit')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="4"
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                              required>{{ old('deskripsi', $penyakit->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="solusi" class="block text-sm font-medium text-gray-700">Solusi / Rekomendasi</label>
                    <textarea name="solusi" id="solusi" rows="6"
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                              required>{{ old('solusi', $penyakit->solusi) }}</textarea>
                    @error('solusi')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end space-x-3 pt-4">
                    <a href="{{ route('penyakit.index') }}" 
                       class="bg-gray-500 text-white py-2 px-4 rounded-lg hover:bg-gray-600 transition">
                        Batal
                    </a>
                    <button type="submit" 
                            class="bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition">
                        Update Penyakit
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection