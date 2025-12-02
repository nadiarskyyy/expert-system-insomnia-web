@extends('layouts.app')

@section('title', 'Data Rules')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-ruler-combined mr-2 text-blue-600"></i>Data Rules
            </h2>
            <a href="{{ route('rules.create') }}" 
               class="bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-plus mr-2"></i>Tambah Rule
            </a>
        </div>

        @if($rules->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Penyakit</th>
                            <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Gejala</th>
                            <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Bobot</th>
                            <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($rules as $rule)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    <span class="font-medium text-gray-900">{{ $rule->penyakit->nama_penyakit }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <div>
                                        <span class="font-medium text-gray-900">{{ $rule->gejala->kode_gejala }}</span>
                                        <span class="text-gray-600">- {{ $rule->gejala->nama_gejala }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $rule->bobot }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('rules.edit', $rule->id_rule) }}" 
                                           class="text-yellow-600 hover:text-yellow-900">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('rules.destroy', $rule->id_rule) }}" method="POST" 
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus rule ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-exclamation-triangle text-3xl mb-3"></i>
                <p>Belum ada data rules.</p>
            </div>
        @endif
    </div>
</div>
@endsection