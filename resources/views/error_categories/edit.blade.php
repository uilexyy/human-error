@extends('layouts.app', ['title' => 'Edit Kategori Error', 'subtitle' => 'Perbarui kategori error'])

@section('content')
    <div class="max-w-2xl">
        <form action="{{ route('error-categories.update', $errorCategory) }}" method="POST" class="bg-white rounded-xl border border-slate-200 shadow-sm p-8 space-y-6">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Kategori <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $errorCategory->name) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    @error('name') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tingkat Severity <span class="text-red-500">*</span></label>
                    <select name="severity_level" required
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="low" {{ old('severity_level', $errorCategory->severity_level) === 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ old('severity_level', $errorCategory->severity_level) === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ old('severity_level', $errorCategory->severity_level) === 'high' ? 'selected' : '' }}>High</option>
                        <option value="critical" {{ old('severity_level', $errorCategory->severity_level) === 'critical' ? 'selected' : '' }}>Critical</option>
                    </select>
                    @error('severity_level') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Deskripsi</label>
                <textarea name="description" rows="3"
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">{{ old('description', $errorCategory->description) }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Warna</label>
                <div class="flex items-center gap-4">
                    <input type="color" name="color" value="{{ old('color', $errorCategory->color) }}"
                           class="w-12 h-12 rounded-lg border border-slate-300 cursor-pointer">
                    <input type="text" name="color_text" value="{{ old('color', $errorCategory->color) }}"
                           class="flex-1 rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                           placeholder="#6b7280" maxlength="7">
                </div>
                @error('color') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                <button type="submit" class="px-5 py-2.5 bg-slate-900 text-white rounded-lg text-sm font-semibold hover:bg-slate-800 transition-colors shadow-sm">Perbarui</button>
                <a href="{{ route('error-categories.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 hover:text-slate-800 transition-colors">Batal</a>
            </div>
        </form>
    </div>
@endsection
