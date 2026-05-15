@extends('layouts.app', ['title' => 'Edit Catatan Error', 'subtitle' => 'Perbarui catatan kesalahan karyawan'])

@section('content')
    <div class="max-w-3xl">
        <form action="{{ route('human-errors.update', $humanError) }}" method="POST" class="bg-white rounded-xl border border-slate-200 shadow-sm p-8 space-y-6">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Karyawan <span class="text-red-500">*</span></label>
                    <input type="text" name="employee_name" value="{{ old('employee_name', $humanError->employee_name) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    @error('employee_name') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Unit <span class="text-red-500">*</span></label>
                    <select name="unit_id" required
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="">Pilih Unit</option>
                        @foreach ($units as $unit)
                            <option value="{{ $unit->id }}" {{ old('unit_id', $humanError->unit_id) == $unit->id ? 'selected' : '' }}>{{ $unit->name }}</option>
                        @endforeach
                    </select>
                    @error('unit_id') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kategori Error <span class="text-red-500">*</span></label>
                <select name="error_category_id" required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('error_category_id', $humanError->error_category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('error_category_id') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Deskripsi Kejadian <span class="text-red-500">*</span></label>
                <textarea name="description" rows="4" required
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">{{ old('description', $humanError->description) }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Akar Masalah</label>
                    <textarea name="root_cause" rows="3"
                              class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">{{ old('root_cause', $humanError->root_cause) }}</textarea>
                    @error('root_cause') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Dampak</label>
                    <textarea name="impact" rows="3"
                              class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">{{ old('impact', $humanError->impact) }}</textarea>
                    @error('impact') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tindakan yang Diambil</label>
                    <textarea name="action_taken" rows="3"
                              class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">{{ old('action_taken', $humanError->action_taken) }}</textarea>
                    @error('action_taken') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Status <span class="text-red-500">*</span></label>
                    <select name="status" required
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="open" {{ old('status', $humanError->status) === 'open' ? 'selected' : '' }}>Open</option>
                        <option value="investigating" {{ old('status', $humanError->status) === 'investigating' ? 'selected' : '' }}>Investigating</option>
                        <option value="resolved" {{ old('status', $humanError->status) === 'resolved' ? 'selected' : '' }}>Resolved</option>
                        <option value="closed" {{ old('status', $humanError->status) === 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                    @error('status') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tanggal Kejadian <span class="text-red-500">*</span></label>
                    <input type="datetime-local" name="occurred_at" value="{{ old('occurred_at', $humanError->occurred_at?->format('Y-m-d\TH:i')) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    @error('occurred_at') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tanggal Selesai</label>
                    <input type="datetime-local" name="resolved_at" value="{{ old('resolved_at', $humanError->resolved_at?->format('Y-m-d\TH:i')) }}"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    @error('resolved_at') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                <button type="submit" class="px-5 py-2.5 bg-slate-900 text-white rounded-lg text-sm font-semibold hover:bg-slate-800 transition-colors shadow-sm">Perbarui</button>
                <a href="{{ route('human-errors.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 hover:text-slate-800 transition-colors">Batal</a>
            </div>
        </form>
    </div>
@endsection
