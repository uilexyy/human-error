@extends('layouts.app', ['title' => 'Catatan Error', 'subtitle' => 'Semua catatan kesalahan karyawan'])

@section('content')
    <div class="flex items-center justify-between mb-6">
        <p class="text-sm text-slate-500">Total <span class="font-semibold text-slate-700">{{ $errors->total() }}</span> catatan</p>
        <a href="{{ route('human-errors.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 text-white rounded-lg text-sm font-semibold hover:bg-slate-800 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Catatan
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama / deskripsi..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>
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
                    <a href="{{ route('human-errors.index') }}" class="flex-1 px-4 py-2 border border-slate-300 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 transition-colors text-center">Reset</a>
                </div>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        @if ($errors->isEmpty())
            <div class="p-12 text-center">
                <svg class="w-12 h-12 mx-auto text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                <p class="text-slate-400 font-medium">Belum ada catatan error.</p>
                <a href="{{ route('human-errors.create') }}" class="text-indigo-600 text-sm hover:underline mt-1 inline-block">Tambah catatan pertama</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50 text-left">
                            <th class="px-6 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500">Nama Karyawan</th>
                            <th class="px-6 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500">Unit</th>
                            <th class="px-6 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500">Kategori</th>
                            <th class="px-6 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500">Deskripsi</th>
                            <th class="px-6 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500">Status</th>
                            <th class="px-6 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500">Tanggal</th>
                            <th class="px-6 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($errors as $error)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-3.5 font-semibold text-slate-900">{{ $error->employee_name }}</td>
                                <td class="px-6 py-3.5 text-slate-600">{{ $error->unit?->name ?? '-' }}</td>
                                <td class="px-6 py-3.5">
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full" style="background: {{ $error->category->color }}"></span>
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
                                <td class="px-6 py-3.5 text-sm text-slate-400">{{ $error->occurred_at->format('d/m/Y') }}</td>
                                <td class="px-6 py-3.5 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('human-errors.show', $error) }}" class="px-2.5 py-1 text-xs font-medium text-indigo-600 hover:bg-indigo-50 rounded-md transition-colors">Detail</a>
                                        <a href="{{ route('human-errors.edit', $error) }}" class="px-2.5 py-1 text-xs font-medium text-indigo-600 hover:bg-indigo-50 rounded-md transition-colors">Edit</a>
                                        <form action="{{ route('human-errors.destroy', $error) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus catatan ini?')">
                                            @csrf @method('DELETE')
                                            <button class="px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded-md transition-colors">Hapus</button>
                                        </form>
                                    </div>
                                </td>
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
