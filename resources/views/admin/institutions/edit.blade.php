@extends('layouts.admin')

@section('title', 'Edit Lembaga')

@section('content')
<div class="max-w-3xl">
    <div class="mb-6">
        <a href="{{ route('admin.institutions.index') }}" class="text-sm text-primary-600 hover:font-bold transition-all">← Kembali ke Daftar</a>
        <h1 class="text-2xl font-bold text-gray-900 mt-2">Edit Lembaga: {{ $institution->name }}</h1>
    </div>

    <form action="{{ route('admin.institutions.update', $institution) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-8 space-y-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lembaga <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $institution->name) }}" required
                       class="w-full rounded-xl border-gray-200 focus:border-primary-500 focus:ring-primary-500 py-3 px-4">
                @error('name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Singkatan (Abbreviation)</label>
                    <input type="text" name="abbreviation" value="{{ old('abbreviation', $institution->abbreviation) }}" placeholder="Contoh: SEN"
                           class="w-full rounded-xl border-gray-200 focus:border-primary-500 focus:ring-primary-500 py-3 px-4">
                    @error('abbreviation') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Posisi Diagram Hero (1 s/d 6)</label>
                    <select name="position_order" class="w-full rounded-xl border-gray-200 focus:border-primary-500 focus:ring-primary-500 py-3 px-4">
                        <option value="">-- Tidak Tampil di Diagram Hero --</option>
                        @for($i=1; $i<=6; $i++)
                            <option value="{{ $i }}" {{ old('position_order', $institution->position_order) == $i ? 'selected' : '' }}>
                                Posisi {{ $i }} {{ $i == 1 ? '(Atas)' : ($i == 2 ? '(Kanan Atas)' : ($i == 3 ? '(Kanan Bawah)' : ($i == 4 ? '(Bawah)' : ($i == 5 ? '(Kiri Bawah)' : '(Kiri Atas)')))) }}
                            </option>
                        @endfor
                    </select>
                    @error('position_order') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <x-image-upload 
                name="logo" 
                :value="$institution->logo_url" 
                label="Logo Lembaga" 
                info="Format Square (1:1) direkomendasikan. Maks 2MB." 
                aspect="aspect-square w-32"
            />

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Slogan / Tagline</label>
                <input type="text" name="tagline" value="{{ old('tagline', $institution->tagline) }}" placeholder="Contoh: EXPORT TO EXECUTE"
                       class="w-full rounded-xl border-gray-200 focus:border-primary-500 focus:ring-primary-500 py-3 px-4">
                @error('tagline') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi Singkat</label>
                <textarea name="description" rows="4"
                          class="w-full rounded-xl border-gray-200 focus:border-primary-500 focus:ring-primary-500 py-3 px-4">{{ old('description', $institution->description) }}</textarea>
                @error('description') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                <div class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $institution->is_active) ? 'checked' : '' }} class="sr-only peer">
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600"></div>
                    <label for="is_active" class="ml-3 text-sm font-bold text-gray-700">Aktifkan Lembaga</label>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="px-8 py-3 bg-primary-600 text-white text-sm font-bold rounded-xl hover:bg-primary-700 transition-all shadow-md">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.institutions.index') }}" class="px-8 py-3 bg-white border border-gray-200 text-gray-600 text-sm font-bold rounded-xl hover:bg-gray-50 transition-all">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
