@extends('layouts.app')
@section('title', 'Edit Bus — ' . $bus->name)
@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300 tracking-tight mb-8">Edit Bus: {{ $bus->name }}</h1>
    <form method="POST" action="{{ route('admin.buses.update', $bus) }}" enctype="multipart/form-data"
          class="bg-white/90 backdrop-blur-xl border border-slate-300/50 rounded-3xl p-8 shadow-2xl space-y-5">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Bus</label>
                <input type="text" name="name" value="{{ old('name', $bus->name) }}" required
                    class="w-full bg-white/50 border border-slate-200 focus:border-blue-500/50 focus:ring-blue-500/20 text-slate-900 rounded-xl px-4 py-3 transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Plat Nomor</label>
                <input type="text" name="plate_number" value="{{ old('plate_number', $bus->plate_number) }}" required
                    class="w-full bg-white/50 border border-slate-200 focus:border-blue-500/50 focus:ring-blue-500/20 text-slate-900 rounded-xl px-4 py-3 transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                @error('plate_number')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Tipe Bus</label>
                <select name="type" class="w-full bg-white/50 border border-slate-200 focus:border-blue-500/50 focus:ring-blue-500/20 text-slate-900 rounded-xl px-4 py-3 transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                    <option value="economy"   {{ old('type', $bus->type) === 'economy'   ? 'selected' : '' }}>Economy</option>
                    <option value="executive" {{ old('type', $bus->type) === 'executive' ? 'selected' : '' }}>Executive</option>
                    <option value="sleeper"   {{ old('type', $bus->type) === 'sleeper'   ? 'selected' : '' }}>Sleeper</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Fasilitas</label>
                <input type="text" name="facilities" value="{{ old('facilities', $bus->facilities) }}"
                    class="w-full bg-white/50 border border-slate-200 focus:border-blue-500/50 focus:ring-blue-500/20 text-slate-900 rounded-xl px-4 py-3 transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
            </div>
        </div>

        <div class="border-t border-slate-200 pt-5 mt-5">
            <label class="block text-sm font-medium text-slate-700 mb-3">Foto Armada</label>
            <div class="flex flex-col sm:flex-row gap-6 items-start">
                @if($bus->image)
                    <div class="shrink-0 relative group">
                        <img src="{{ Storage::url($bus->image) }}" alt="Foto {{ $bus->name }}"
                             class="w-48 h-32 object-cover rounded-xl border border-slate-300 shadow-md">
                        <div class="mt-3 flex items-center gap-2">
                            <input type="checkbox" name="remove_image" id="remove_image" value="1" class="w-4 h-4 accent-red-500">
                            <label for="remove_image" class="text-sm text-red-400 hover:text-red-300">Hapus Foto Saat Ini</label>
                        </div>
                    </div>
                @else
                    <div class="w-48 h-32 shrink-0 bg-slate-50 rounded-xl border border-dashed border-slate-300 flex flex-col items-center justify-center text-slate-500">
                        <span class="text-3xl mb-2">📸</span>
                        <span class="text-xs">Belum Ada Foto</span>
                    </div>
                @endif
                
                <div class="flex-1 w-full">
                    <label class="block text-sm text-slate-600 mb-2">Ganti/Unggah Foto Baru</label>
                    <input type="file" name="image" accept="image/*"
                        class="block w-full text-sm text-slate-600
                               file:mr-4 file:py-2.5 file:px-4
                               file:rounded-xl file:border-0
                               file:text-sm file:font-semibold
                               file:bg-blue-600 file:text-white
                               hover:file:bg-blue-500
                               border border-slate-300 bg-slate-50 rounded-xl focus:outline-none">
                    <p class="text-xs text-slate-500 mt-2">Format: JPG, PNG, WEBP. Maks 2MB.</p>
                    @error('image')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $bus->is_active) ? 'checked' : '' }}
                class="w-4 h-4 accent-blue-500">
            <label for="is_active" class="text-sm text-slate-700">Bus Aktif</label>
        </div>
        <div class="flex gap-3 pt-2">
            <a href="{{ route('admin.buses.index') }}" class="flex-1 py-3 text-center border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 hover:text-slate-900 rounded-xl font-bold transition-all">Batal</a>
            <button type="submit" class="flex-1 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-slate-900 font-bold rounded-xl shadow-lg transition-all active:scale-95">Update Bus</button>
        </div>
    </form>
</div>
@endsection
