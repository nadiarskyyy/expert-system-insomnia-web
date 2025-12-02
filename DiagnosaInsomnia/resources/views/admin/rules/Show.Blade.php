@extends('layouts.app')

@section('title', 'Detail Rule')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            <i class="fas fa-info-circle mr-2 text-blue-600"></i>Detail Rule
        </h2>

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Penyakit</label>
                <p class="mt-1 text-lg font-semibold text-gray-900">{{ $rule->penyakit->nama_penyakit }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Gejala</label>
                <p class="mt-1 text-gray-900">
                    <span class="font-medium">{{ $rule->gejala->kode_gejala }}</span> - 
                    {{ $rule->gejala->nama_gejala }}
                </p>
                <p class="mt-1 text-sm text-gray-600">{{ $rule->gejala->deskripsi_gejala }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Bobot</label>
                <p class="mt-1">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                        {{ $rule->bobot }}
                    </span>
                </p>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <a href="{{ route('rules.index') }}" 
                   class="bg-gray-500 text-white py-2 px-4 rounded-lg hover:bg-gray-600 transition">
                    Kembali
                </a>
                <a href="{{ route('rules.edit', $rule->id_rule) }}" 
                   class="bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition">
                    Edit Rule
                </a>
            </div>
        </div>
    </div>
</div>
@endsection