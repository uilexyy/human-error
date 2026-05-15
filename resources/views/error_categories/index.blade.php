@extends('layouts.app', ['title' => 'Kategori Error', 'subtitle' => 'Kelola jenis dan tingkat keparahan error'])

@section('content')
    <div class="flex items-center justify-between mb-6">
        <p class="text-sm text-slate-500">Total <span class="font-semibold text-slate-700">{{ $categories->total() }}</span> kategori</p>
        <a href="{{ route('error-categories.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 text-white rounded-lg text-sm font-semibold hover:bg-slate-800 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Kategori
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        @if ($categories->isEmpty())
            <div class="p-12 text-center">
                <svg class="w-12 h-12 mx-auto text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                <p class="text-slate-400 font-medium">Belum ada kategori error.</p>
                <a href="{{ route('error-categories.create') }}" class="text-indigo-600 text-sm hover:underline mt-1 inline-block">Tambah kategori pertama</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50 text-left">
                            <th class="px-6 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500">Warna</th>
                            <th class="px-6 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500">Nama</th>
                            <th class="px-6 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500">Deskripsi</th>
                            <th class="px-6 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500">Severity</th>
                            <th class="px-6 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500 text-center">Digunakan</th>
                            <th class="px-6 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($categories as $category)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-3.5">
                                    <span class="w-6 h-6 rounded-lg block shadow-sm" style="background: {{ $category->color }}"></span>
                                </td>
                                <td class="px-6 py-3.5 font-semibold text-slate-900">{{ $category->name }}</td>
                                <td class="px-6 py-3.5 text-slate-500 max-w-xs truncate">{{ $category->description ?? '-' }}</td>
                                <td class="px-6 py-3.5">
                                    @php
                                        $severityStyles = [
                                            'low' => 'bg-slate-100 text-slate-700 ring-1 ring-slate-600/10',
                                            'medium' => 'bg-blue-50 text-blue-700 ring-1 ring-blue-600/10',
                                            'high' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-600/10',
                                            'critical' => 'bg-red-50 text-red-700 ring-1 ring-red-600/10',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $severityStyles[$category->severity_level] ?? 'bg-slate-50 text-slate-600' }}">
                                        {{ ucfirst($category->severity_level) }}
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-center">
                                    <span class="inline-flex items-center justify-center min-w-[1.75rem] h-7 px-1.5 rounded-full text-xs font-bold {{ $category->human_errors_count > 0 ? 'bg-red-50 text-red-700 ring-1 ring-red-600/10' : 'bg-slate-50 text-slate-400' }}">
                                        {{ $category->human_errors_count }}
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('error-categories.edit', $category) }}" class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium text-indigo-600 hover:bg-indigo-50 rounded-md transition-colors">Edit</a>
                                        <form action="{{ route('error-categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                            @csrf @method('DELETE')
                                            <button class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded-md transition-colors">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
@endsection
