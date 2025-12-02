@extends('layouts.app')

@section('title', 'Detail Penyakit')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            <i class="fas fa-info-circle mr-2 text-blue-600"></i>Detail Penyakit
        </h2>

        <div class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Penyakit</label>
                <p class="mt-1 text-lg font-semibold text-gray-900">{{ $penyakit->nama_penyakit }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                <p class="mt-1 text-gray-900 leading-relaxed">{{ $penyakit->deskripsi }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Solusi / Rekomendasi</label>
                <div class="mt-1 bg-gray-50 p-4 rounded-lg">
                    <p class="text-gray-900 whitespace-pre-line">{{ $penyakit->solusi }}</p>
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <a href="{{ route('penyakit.index') }}" 
                   class="bg-gray-500 text-white py-2 px-4 rounded-lg hover:bg-gray-600 transition">
                    Kembali
                </a>
                <a href="{{ route('penyakit.edit', $penyakit->id_penyakit) }}" 
                   class="bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition">
                    Edit Penyakit
                </a>
            </div>
        </div>
    </div>
</div>
@endsection