@extends('layouts.app')

@section('title', 'Riwayat Diagnosa')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            <i class="fas fa-history mr-2 text-blue-600"></i>Riwayat Diagnosa
        </h2>

        @if($riwayat->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Tanggal</th>
                            <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Hasil Diagnosa</th>
                            <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Confidence</th>
                            <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Jumlah Gejala</th>
                            <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($riwayat as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm text-gray-600">
                                    {{ $item->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-4 py-3">
                                    @if($item->penyakit)
                                        <span class="font-medium text-green-600">{{ $item->penyakit->nama_penyakit }}</span>
                                    @else
                                        <span class="text-gray-500">Tidak terdeteksi</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if($item->confidence)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ $item->confidence }}%
                                        </span>
                                    @else
                                        <span class="text-gray-500">-</span>
                                    @endif
                                </td>
                             <td class="px-4 py-3 text-sm text-gray-600">
    @php
        $gejala = $item->gejala_terpilih ?? [];
        $jumlah = is_array($gejala) ? count($gejala) : 0;
    @endphp
    {{ $jumlah }} gejala
</td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('diagnosa.index') }}?riwayat={{ $item->id_konsultasi }}" 
                                       class="text-blue-600 hover:text-blue-900 text-sm">
                                        <i class="fas fa-redo mr-1"></i>Ulangi
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-history text-4xl mb-3"></i>
                <p>Belum ada riwayat diagnosa.</p>
                <a href="{{ route('diagnosa.index') }}" class="text-blue-600 hover:text-blue-800 mt-2 inline-block">
                    Lakukan diagnosa pertama Anda
                </a>
            </div>
        @endif
    </div>
</div>
@endsection