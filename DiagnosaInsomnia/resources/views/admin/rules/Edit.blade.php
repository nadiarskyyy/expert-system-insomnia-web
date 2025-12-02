@extends('layouts.app')

@section('title', 'Edit Rule')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            <i class="fas fa-edit mr-2 text-blue-600"></i>Edit Rule
        </h2>

        <form action="{{ route('rules.update', $rule->id_rule) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label for="id_penyakit" class="block text-sm font-medium text-gray-700">Penyakit</label>
                    <select name="id_penyakit" id="id_penyakit" 
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                        <option value="">Pilih Penyakit</option>
                        @foreach($penyakit as $item)
                            <option value="{{ $item->id_penyakit }}" 
                                {{ old('id_penyakit', $rule->id_penyakit) == $item->id_penyakit ? 'selected' : '' }}>
                                {{ $item->nama_penyakit }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_penyakit')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="id_gejala" class="block text-sm font-medium text-gray-700">Gejala</label>
                    <select name="id_gejala" id="id_gejala" 
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                        <option value="">Pilih Gejala</option>
                        @foreach($gejala as $item)
                            <option value="{{ $item->id_gejala }}" 
                                {{ old('id_gejala', $rule->id_gejala) == $item->id_gejala ? 'selected' : '' }}>
                                {{ $item->kode_gejala }} - {{ $item->nama_gejala }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_gejala')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="bobot" class="block text-sm font-medium text-gray-700">Bobot</label>
                    <input type="number" name="bobot" id="bobot" step="0.01" min="0" max="1"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                           value="{{ old('bobot', $rule->bobot) }}" required>
                    @error('bobot')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500">Nilai antara 0.00 sampai 1.00</p>
                </div>

                <div class="flex justify-end space-x-3 pt-4">
                    <a href="{{ route('rules.index') }}" 
                       class="bg-gray-500 text-white py-2 px-4 rounded-lg hover:bg-gray-600 transition">
                        Batal
                    </a>
                    <button type="submit" 
                            class="bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition">
                        Update Rule
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection