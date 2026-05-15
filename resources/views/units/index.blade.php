@extends('layouts.app', ['title' => 'Unit', 'subtitle' => 'Kelola daftar unit/bagian'])

@section('content')
    <div class="flex items-center justify-between mb-6">
        <p class="text-sm text-slate-500">Total <span class="font-semibold text-slate-700">{{ $units->total() }}</span> unit</p>
        <a href="{{ route('units.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 text-white rounded-lg text-sm font-semibold hover:bg-slate-800 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Unit
        </a>
    </div>

    @if (session('error'))
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        @if ($units->isEmpty())
            <div class="p-12 text-center">
                <svg class="w-12 h-12 mx-auto text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                <p class="text-slate-400 font-medium">Belum ada data unit.</p>
                <a href="{{ route('units.create') }}" class="text-indigo-600 text-sm hover:underline mt-1 inline-block">Tambah unit pertama</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50 text-left">
                            <th class="px-6 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500">Nama Unit</th>
                            <th class="px-6 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500 text-center">Jumlah Error</th>
                            <th class="px-6 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($units as $unit)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-3.5 font-semibold text-slate-900">{{ $unit->name }}</td>
                                <td class="px-6 py-3.5 text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700 ring-1 ring-indigo-600/10">
                                        {{ $unit->human_errors_count }}
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('units.edit', $unit) }}" class="px-2.5 py-1 text-xs font-medium text-indigo-600 hover:bg-indigo-50 rounded-md transition-colors">Edit</a>
                                        <form action="{{ route('units.destroy', $unit) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus unit ini?')">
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
                {{ $units->links() }}
            </div>
        @endif
    </div>
@endsection
