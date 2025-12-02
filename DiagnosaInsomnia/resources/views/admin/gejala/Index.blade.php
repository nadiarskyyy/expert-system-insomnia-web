@extends('layouts.app')

@section('title', 'Data Gejala')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-list mr-2 text-blue-600"></i>Data Gejala
            </h2>
            <a href="{{ route('gejala.create') }}" 
               class="bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-plus mr-2"></i>Tambah Gejala
            </a>
        </div>

        @if($gejala->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Kode</th>
                            <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Nama Gejala</th>
                            <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Deskripsi</th>
                            <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($gejala as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $item->kode_gejala }}</td>
                                <td class="px-4 py-3">{{ $item->nama_gejala }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">
                                    {{ Str::limit($item->deskripsi_gejala, 50) }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('gejala.edit', $item->id_gejala) }}" 
                                           class="text-yellow-600 hover:text-yellow-900">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('gejala.destroy', $item->id_gejala) }}" method="POST" 
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus gejala ini?')">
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
                <p>Belum ada data gejala.</p>
            </div>
        @endif
    </div>
</div>
@endsection