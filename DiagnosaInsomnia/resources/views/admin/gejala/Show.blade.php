@extends('layouts.app')

@section('title', 'Detail Gejala')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            <i class="fas fa-info-circle mr-2 text-blue-600"></i>Detail Gejala
        </h2>

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Kode Gejala</label>
                <p class="mt-1 text-lg font-semibold text-gray-900">{{ $gejala->kode_gejala }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Gejala</label>
                <p class="mt-1 text-gray-900">{{ $gejala->nama_gejala }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Deskripsi Gejala</label>
                <p class="mt-1 text-gray-900">{{ $gejala->deskripsi_gejala }}</p>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <a href="{{ route('gejala.index') }}" 
                   class="bg-gray-500 text-white py-2 px-4 rounded-lg hover:bg-gray-600 transition">
                    Kembali
                </a>
                <a href="{{ route('gejala.edit', $gejala->id_gejala) }}" 
                   class="bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition">
                    Edit Gejala
                </a>
            </div>
        </div>
    </div>
</div>
@endsection