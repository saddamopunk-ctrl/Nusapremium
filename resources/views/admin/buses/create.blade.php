@extends('layouts.app')
@section('title', 'Tambah Bus')
@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300 tracking-tight mb-8">Tambah Armada Bus</h1>
    <form method="POST" action="{{ route('admin.buses.store') }}" enctype="multipart/form-data"
          class="bg-white/90 backdrop-blur-xl border border-slate-300/50 rounded-3xl p-8 shadow-2xl space-y-5">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Bus <span class="text-red-400">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full bg-white/50 border border-slate-200 focus:border-blue-500/50 focus:ring-blue-500/20 text-slate-900 rounded-xl px-4 py-3 transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                @error('name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Plat Nomor <span class="text-red-400">*</span></label>
                <input type="text" name="plate_number" value="{{ old('plate_number') }}" required placeholder="B 1234 ABC"
                    class="w-full bg-white/50 border border-slate-200 focus:border-blue-500/50 focus:ring-blue-500/20 text-slate-900 rounded-xl px-4 py-3 transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                @error('plate_number')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Tipe Bus <span class="text-red-400">*</span></label>
                <select name="type" class="w-full bg-white/50 border border-slate-200 focus:border-blue-500/50 focus:ring-blue-500/20 text-slate-900 rounded-xl px-4 py-3 transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                    <option value="economy" {{ old('type') === 'economy' ? 'selected' : '' }}>Economy</option>
                    <option value="executive" {{ old('type') === 'executive' ? 'selected' : '' }}>Executive</option>
                    <option value="sleeper" {{ old('type') === 'sleeper' ? 'selected' : '' }}>Sleeper</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Jumlah Kursi <span class="text-red-400">*</span></label>
                <input type="number" name="total_seats" value="{{ old('total_seats', 40) }}" min="10" max="60" required
                    class="w-full bg-white/50 border border-slate-200 focus:border-blue-500/50 focus:ring-blue-500/20 text-slate-900 rounded-xl px-4 py-3 transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                <p class="text-xs text-slate-500 mt-1">Kursi akan di-generate otomatis (A, B, C, D per baris)</p>
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Foto Bus (Opsional)</label>
            <input type="file" name="image" accept="image/*"
                class="block w-full text-sm text-slate-600
                       file:mr-4 file:py-2.5 file:px-4
                       file:rounded-xl file:border-0
                       file:text-sm file:font-semibold
                       file:bg-blue-600 file:text-white
                       hover:file:bg-blue-500
                       border border-slate-300 bg-slate-50 rounded-xl focus:outline-none">
            <p class="text-xs text-slate-500 mt-1.5">Maksimal ukuran file: 2MB (Hanya JPG, PNG, WEBP)</p>
            @error('image')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Fasilitas</label>
            <input type="text" name="facilities" value="{{ old('facilities') }}" placeholder="AC, WiFi, Toilet"
                class="w-full bg-white/50 border border-slate-200 focus:border-blue-500/50 focus:ring-blue-500/20 text-slate-900 rounded-xl px-4 py-3 transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
        </div>
        <div class="flex items-center gap-3">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', 1) ? 'checked' : '' }}
                class="w-4 h-4 accent-blue-500">
            <label for="is_active" class="text-sm text-slate-700">Bus Aktif</label>
        </div>
        <div class="flex gap-3 pt-2">
            <a href="{{ route('admin.buses.index') }}" class="flex-1 py-3 text-center border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 hover:text-slate-900 rounded-xl font-bold transition-all">Batal</a>
            <button type="submit" class="flex-1 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-slate-900 font-bold rounded-xl shadow-lg transition-all active:scale-95">Simpan Bus</button>
        </div>
    </form>
</div>
@endsection
