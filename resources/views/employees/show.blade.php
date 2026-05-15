@extends('layouts.app', ['title' => $employee->name, 'subtitle' => 'Detail karyawan dan riwayat error'])

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">
                <div class="flex items-center gap-4 pb-4 border-b border-slate-100">
                    <span class="w-14 h-14 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 font-bold text-xl">{{ substr($employee->name, 0, 1) }}</span>
                    <div>
                        <p class="font-bold text-slate-900">{{ $employee->name }}</p>
                        <p class="text-xs text-slate-400">{{ $employee->position }}</p>
                    </div>
                </div>
                <div class="space-y-3.5">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Kode</p>
                        <p class="text-sm font-mono font-medium text-slate-900">{{ $employee->employee_code }}</p>
                    </div>
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Departemen</p>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">{{ $employee->department }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Bergabung</p>
                        <p class="text-sm text-slate-600">{{ $employee->joined_at?->format('d M Y') ?? '-' }}</p>
                    </div>
                    <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Error</p>
                        <p class="text-2xl font-bold {{ $employee->human_errors_count > 0 ? 'text-red-600' : 'text-slate-400' }}">{{ $employee->human_errors_count }}</p>
                    </div>
                </div>
                <div class="flex gap-2 pt-2">
                    <a href="{{ route('employees.edit', $employee) }}" class="flex-1 px-4 py-2 bg-slate-900 text-white rounded-lg text-sm font-semibold hover:bg-slate-800 transition-colors text-center shadow-sm">Edit</a>
                    <form action="{{ route('employees.destroy', $employee) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')" class="flex-1">
                        @csrf @method('DELETE')
                        <button class="w-full px-4 py-2 border border-red-200 text-red-600 rounded-lg text-sm font-semibold hover:bg-red-50 transition-colors">Hapus</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
                <div class="px-6 py-4 border-b border-slate-100">
                    <h2 class="text-base font-bold text-slate-900">Riwayat Error</h2>
                </div>
                @if ($errors->isEmpty())
                    <div class="p-12 text-center">
                        <svg class="w-12 h-12 mx-auto text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="text-slate-400 font-medium">Belum ada catatan error</p>
                        <p class="text-xs text-slate-400 mt-1">Karyawan ini belum memiliki riwayat error.</p>
                    </div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach ($errors as $error)
                            <div class="px-6 py-4 hover:bg-slate-50 transition-colors">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2 mb-1.5">
                                            <span class="w-2.5 h-2.5 rounded-full" style="background: {{ $error->category->color }}"></span>
                                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">{{ $error->category->name }}</span>
                                            <span class="text-xs text-slate-300">·</span>
                                            <span class="text-xs text-slate-400">{{ $error->occurred_at->format('d M Y H:i') }}</span>
                                        </div>
                                        <p class="text-sm font-medium text-slate-900">{{ $error->description }}</p>
                                        @if ($error->root_cause)
                                            <p class="text-xs text-slate-400 mt-1">Akar masalah: {{ Str::limit($error->root_cause, 120) }}</p>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        @php
                                            $statusStyles = [
                                                'open' => 'bg-red-50 text-red-700 ring-1 ring-red-600/10',
                                                'investigating' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-600/10',
                                                'resolved' => 'bg-blue-50 text-blue-700 ring-1 ring-blue-600/10',
                                                'closed' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/10',
                                            ];
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusStyles[$error->status] ?? 'bg-slate-50 text-slate-600' }}">
                                            {{ ucfirst($error->status) }}
                                        </span>
                                        <a href="{{ route('human-errors.show', $error) }}" class="px-2.5 py-1 text-xs font-medium text-indigo-600 hover:bg-indigo-50 rounded-md transition-colors">Detail</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="px-6 py-4 border-t border-slate-100">
                        {{ $errors->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
