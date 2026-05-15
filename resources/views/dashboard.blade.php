@extends('layouts.app', ['title' => 'Dashboard', 'subtitle' => 'Overview sistem monitoring error'])

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl border border-slate-200 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <p class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Total Error</p>
                <span class="w-10 h-10 rounded-lg bg-red-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                </span>
            </div>
            <p class="text-3xl font-bold text-slate-900">{{ $totalErrors }}</p>
            <p class="text-xs text-slate-400 mt-1">Semua catatan error</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <p class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Perlu Ditindak</p>
                <span class="w-10 h-10 rounded-lg bg-amber-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <p class="text-3xl font-bold text-amber-600">{{ $openErrors }}</p>
            <p class="text-xs text-slate-400 mt-1">Status open / investigating</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <p class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Terselesaikan</p>
                <span class="w-10 h-10 rounded-lg bg-emerald-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <p class="text-3xl font-bold text-emerald-600">{{ $resolvedErrors }}</p>
            <p class="text-xs text-slate-400 mt-1">Status resolved / closed</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <p class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Total Kategori</p>
                <span class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                </span>
            </div>
            <p class="text-3xl font-bold text-slate-900">{{ $totalCategories }}</p>
            <p class="text-xs text-slate-400 mt-1">Kategori error terdaftar</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <h2 class="text-base font-bold text-slate-900 mb-4 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                Error per Kategori
            </h2>
            @if ($errorsByCategory->isEmpty())
                <div class="py-8 text-center">
                    <p class="text-sm text-slate-400">Belum ada data.</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($errorsByCategory as $cat)
                        <div class="flex items-center justify-between py-1">
                            <div class="flex items-center gap-3">
                                <span class="w-3.5 h-3.5 rounded-full" style="background: {{ $cat->color }}"></span>
                                <span class="text-sm font-medium text-slate-700">{{ $cat->name }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="w-24 h-2 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full transition-all" style="width: {{ $errorsByCategory->max('human_errors_count') > 0 ? ($cat->human_errors_count / $errorsByCategory->max('human_errors_count')) * 100 : 0 }}%; background: {{ $cat->color }}"></div>
                                </div>
                                <span class="text-sm font-bold text-slate-700 w-6 text-right">{{ $cat->human_errors_count }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <h2 class="text-base font-bold text-slate-900 mb-4 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                Tren Error per Bulan
            </h2>
            @if ($errorsByMonth->isEmpty())
                <div class="py-8 text-center">
                    <p class="text-sm text-slate-400">Belum ada data.</p>
                </div>
            @else
                <div class="space-y-2">
                    @foreach ($errorsByMonth as $item)
                        <div class="flex items-center justify-between py-1">
                            <span class="text-sm text-slate-600 font-medium">{{ $item->month }}</span>
                            <div class="flex items-center gap-3">
                                <div class="w-24 h-2 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full bg-indigo-500 transition-all" style="width: {{ $errorsByMonth->max('total') > 0 ? ($item->total / $errorsByMonth->max('total')) * 100 : 0 }}%"></div>
                                </div>
                                <span class="text-sm font-bold text-slate-700 w-6 text-right">{{ $item->total }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                Error Terbaru
            </h2>
            <a href="{{ route('human-errors.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-700 transition-colors">Lihat Semua &rarr;</a>
        </div>
        @if ($recentErrors->isEmpty())
            <div class="p-12 text-center">
                <p class="text-sm text-slate-400">Belum ada catatan error.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50 text-left">
                            <th class="px-6 py-3 font-semibold text-xs uppercase tracking-wider text-slate-500">Karyawan</th>
                            <th class="px-6 py-3 font-semibold text-xs uppercase tracking-wider text-slate-500">Kategori</th>
                            <th class="px-6 py-3 font-semibold text-xs uppercase tracking-wider text-slate-500">Deskripsi</th>
                            <th class="px-6 py-3 font-semibold text-xs uppercase tracking-wider text-slate-500">Status</th>
                            <th class="px-6 py-3 font-semibold text-xs uppercase tracking-wider text-slate-500">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($recentErrors as $error)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-3.5">
                                    <span class="font-medium text-slate-900">{{ $error->employee_name }}</span>
                                    <p class="text-xs text-slate-400">{{ $error->unit?->name ?? '-' }}</p>
                                </td>
                                <td class="px-6 py-3.5">
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full" style="background: {{ $error->category->color }}"></span>
                                        <span class="text-slate-700">{{ $error->category->name }}</span>
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 max-w-xs truncate text-slate-600">{{ $error->description }}</td>
                                <td class="px-6 py-3.5">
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
                                </td>
                                <td class="px-6 py-3.5 text-sm text-slate-400">{{ $error->occurred_at->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
