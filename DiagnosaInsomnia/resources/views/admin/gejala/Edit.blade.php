@extends('layouts.app')

@section('title', 'Edit Gejala')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            <i class="fas fa-edit mr-2 text-blue-600"></i>Edit Gejala
        </h2>

        <form action="{{ route('gejala.update', $gejala->id_gejala) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label for="kode_gejala" class="block text-sm font-medium text-gray-700">Kode Gejala</label>
                    <input type="text" name="kode_gejala" id="kode_gejala" 
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                           value="{{ old('kode_gejala', $gejala->kode_gejala) }}" required>
                    @error('kode_gejala')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nama_gejala" class="block text-sm font-medium text-gray-700">Nama Gejala</label>
                    <input type="text" name="nama_gejala" id="nama_gejala" 
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                           value="{{ old('nama_gejala', $gejala->nama_gejala) }}" required>
                    @error('nama_gejala')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="deskripsi_gejala" class="block text-sm font-medium text-gray-700">Deskripsi Gejala</label>
                    <textarea name="deskripsi_gejala" id="deskripsi_gejala" rows="4"
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                              required>{{ old('deskripsi_gejala', $gejala->deskripsi_gejala) }}</textarea>
                    @error('deskripsi_gejala')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end space-x-3 pt-4">
                    <a href="{{ route('gejala.index') }}" 
                       class="bg-gray-500 text-white py-2 px-4 rounded-lg hover:bg-gray-600 transition">
                        Batal
                    </a>
                    <button type="submit" 
                            class="bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition">
                        Update Gejala
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection