@extends('layouts.app', ['title' => 'Edit Unit', 'subtitle' => 'Perbarui nama unit/bagian'])

@section('content')
    <div class="max-w-lg">
        <form action="{{ route('units.update', $unit) }}" method="POST" class="bg-white rounded-xl border border-slate-200 shadow-sm p-8 space-y-6">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Unit <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $unit->name) }}" required placeholder="Masukkan nama unit"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                @error('name') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                <button type="submit" class="px-5 py-2.5 bg-slate-900 text-white rounded-lg text-sm font-semibold hover:bg-slate-800 transition-colors shadow-sm">Simpan</button>
                <a href="{{ route('units.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 hover:text-slate-800 transition-colors">Batal</a>
            </div>
        </form>
    </div>
@endsection
