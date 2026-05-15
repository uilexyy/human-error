@extends('layouts.app', ['title' => 'Laporan Error', 'subtitle' => 'Export data error ke Excel'])

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-xl border border-slate-200 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <p class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Total Error</p>
                <span class="w-10 h-10 rounded-lg bg-red-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                </span>
            </div>
            <p class="text-3xl font-bold text-slate-900">{{ $totalErrors }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <p class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Hasil Filter</p>
                <span class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                </span>
            </div>
            <p class="text-3xl font-bold text-indigo-600">{{ $filteredTotal }}</p>
        </div>
        <a href="{{ route('reports.export', request()->query()) }}"
           class="bg-gradient-to-br from-emerald-500 to-emerald-700 rounded-xl p-6 hover:from-emerald-600 hover:to-emerald-800 transition-all shadow-md hover:shadow-lg group">
            <div class="flex items-center justify-between mb-3">
                <p class="text-sm font-semibold text-emerald-100 uppercase tracking-wide">Download</p>
                <span class="w-10 h-10 rounded-lg bg-white/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                </span>
            </div>
            <p class="text-2xl font-bold text-white">Export Excel</p>
            <p class="text-sm text-emerald-100 mt-1">Data sesuai filter akan diexport</p>
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Status</label>
                <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $s)
                        <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Nama Karyawan</label>
                <input type="text" name="employee_name" value="{{ request('employee_name') }}" placeholder="Cari nama..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Unit</label>
                <select name="unit_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <option value="">Semua Unit</option>
                    @foreach ($units as $unit)
                        <option value="{{ $unit->id }}" {{ request('unit_id') == $unit->id ? 'selected' : '' }}>{{ $unit->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Kategori</label>
                <select name="error_category_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('error_category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">&nbsp;</label>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 px-4 py-2 bg-slate-900 text-white rounded-lg text-sm font-semibold hover:bg-slate-800 transition-colors">Filter</button>
                    <a href="{{ route('reports.index') }}" class="flex-1 px-4 py-2 border border-slate-300 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 transition-colors text-center">Reset</a>
                </div>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        @if ($errors->isEmpty())
            <div class="p-12 text-center">
                <svg class="w-12 h-12 mx-auto text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <p class="text-slate-400 font-medium">Tidak ada data laporan dengan filter yang dipilih.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50 text-left">
                            <th class="px-4 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500">#</th>
                            <th class="px-4 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500">Karyawan</th>
                            <th class="px-4 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500">Unit</th>
                            <th class="px-4 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500">Kategori</th>
                            <th class="px-4 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500">Deskripsi</th>
                            <th class="px-4 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500">Status</th>
                            <th class="px-4 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500">Tgl Kejadian</th>
                            <th class="px-4 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500">Tgl Selesai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($errors as $i => $error)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-4 py-3 text-slate-400 text-xs">{{ $errors->firstItem() + $i }}</td>
                                <td class="px-4 py-3">
                                    <span class="font-semibold text-slate-900">{{ $error->employee_name }}</span>
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $error->unit?->name ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full" style="background: {{ $error->category->color }}"></span>
                                        <span class="text-slate-700">{{ $error->category->name }}</span>
                                    </span>
                                </td>
                                <td class="px-4 py-3 max-w-xs truncate text-slate-600">{{ $error->description }}</td>
                                <td class="px-4 py-3">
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
                                <td class="px-4 py-3 text-sm text-slate-400 whitespace-nowrap">{{ $error->occurred_at->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 text-sm text-slate-400 whitespace-nowrap">{{ $error->resolved_at?->format('d/m/Y') ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $errors->links() }}
            </div>
        @endif
    </div>
@endsection
