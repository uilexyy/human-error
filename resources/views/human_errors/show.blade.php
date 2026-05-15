@extends('layouts.app', ['title' => 'Detail Error', 'subtitle' => 'Informasi lengkap catatan error'])

@section('content')
    <div class="max-w-3xl">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-8 py-5 bg-gradient-to-r from-slate-50 to-white border-b border-slate-200 flex items-start justify-between">
                <div>
                    <div class="flex items-center gap-3 mb-1">
                        <span class="w-3 h-3 rounded-full" style="background: {{ $humanError->category->color }}"></span>
                        <span class="text-sm font-semibold text-slate-500 uppercase tracking-wider">{{ $humanError->category->name }}</span>
                        @php
                            $severityStyles = [
                                'low' => 'bg-slate-100 text-slate-700 ring-1 ring-slate-600/10',
                                'medium' => 'bg-blue-50 text-blue-700 ring-1 ring-blue-600/10',
                                'high' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-600/10',
                                'critical' => 'bg-red-50 text-red-700 ring-1 ring-red-600/10',
                            ];
                        @endphp
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $severityStyles[$humanError->category->severity_level] ?? 'bg-slate-50 text-slate-600' }}">
                            {{ ucfirst($humanError->category->severity_level) }}
                        </span>
                    </div>
                    <p class="text-sm text-slate-400">ID #{{ $humanError->id }}</p>
                </div>
                @php
                    $statusStyles = [
                        'open' => 'bg-red-50 text-red-700 ring-1 ring-red-600/10',
                        'investigating' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-600/10',
                        'resolved' => 'bg-blue-50 text-blue-700 ring-1 ring-blue-600/10',
                        'closed' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/10',
                    ];
                @endphp
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $statusStyles[$humanError->status] ?? 'bg-slate-50 text-slate-600' }}">
                    {{ ucfirst($humanError->status) }}
                </span>
            </div>

            <div class="p-8 space-y-6">
                <div class="flex items-center gap-4 pb-4 border-b border-slate-100">
                    <span class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 font-bold text-lg">{{ substr($humanError->employee_name, 0, 1) }}</span>
                    <div>
                        <p class="font-bold text-slate-900 text-lg">{{ $humanError->employee_name }}</p>
                        <p class="text-xs text-slate-400">{{ $humanError->unit?->name ?? '-' }}</p>
                    </div>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Deskripsi Kejadian</p>
                    <div class="p-4 bg-slate-50 rounded-lg">
                        <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-wrap">{{ $humanError->description }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if ($humanError->root_cause)
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Akar Masalah</p>
                            <div class="p-4 bg-amber-50 rounded-lg">
                                <p class="text-sm text-amber-800 leading-relaxed whitespace-pre-wrap">{{ $humanError->root_cause }}</p>
                            </div>
                        </div>
                    @endif
                    @if ($humanError->impact)
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Dampak</p>
                            <div class="p-4 bg-red-50 rounded-lg">
                                <p class="text-sm text-red-800 leading-relaxed whitespace-pre-wrap">{{ $humanError->impact }}</p>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if ($humanError->action_taken)
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Tindakan yang Diambil</p>
                            <div class="p-4 bg-blue-50 rounded-lg">
                                <p class="text-sm text-blue-800 leading-relaxed whitespace-pre-wrap">{{ $humanError->action_taken }}</p>
                            </div>
                        </div>
                    @endif

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-slate-100">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Tanggal Kejadian</p>
                        <p class="text-sm font-medium text-slate-900">{{ $humanError->occurred_at->format('d F Y H:i') }}</p>
                        <p class="text-xs text-slate-400">{{ $humanError->occurred_at->diffForHumans() }}</p>
                    </div>
                    @if ($humanError->resolved_at)
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Tanggal Selesai</p>
                            <p class="text-sm font-medium text-slate-900">{{ $humanError->resolved_at->format('d F Y H:i') }}</p>
                            <p class="text-xs text-slate-400">{{ $humanError->resolved_at->diffForHumans() }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="px-8 py-4 bg-slate-50 border-t border-slate-200 flex items-center gap-3">
                <a href="{{ route('human-errors.edit', $humanError) }}" class="px-5 py-2 bg-slate-900 text-white rounded-lg text-sm font-semibold hover:bg-slate-800 transition-colors shadow-sm">Edit</a>
                <form action="{{ route('human-errors.destroy', $humanError) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus catatan ini?')">
                    @csrf @method('DELETE')
                    <button class="px-5 py-2 border border-red-200 text-red-600 rounded-lg text-sm font-semibold hover:bg-red-50 transition-colors">Hapus</button>
                </form>
                <a href="{{ route('human-errors.index') }}" class="px-5 py-2 text-sm font-medium text-slate-600 hover:text-slate-800 transition-colors ml-auto">Kembali</a>
            </div>
        </div>
    </div>
@endsection
