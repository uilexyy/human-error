@extends('layouts.app', ['title' => 'Karyawan', 'subtitle' => 'Manajemen data karyawan'])

@section('content')
    <div class="flex items-center justify-between mb-6">
        <p class="text-sm text-slate-500">Total <span class="font-semibold text-slate-700">{{ $employees->total() }}</span> karyawan</p>
        <a href="{{ route('employees.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 text-white rounded-lg text-sm font-semibold hover:bg-slate-800 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Karyawan
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        @if ($employees->isEmpty())
            <div class="p-12 text-center">
                <svg class="w-12 h-12 mx-auto text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <p class="text-slate-400 font-medium">Belum ada data karyawan.</p>
                <a href="{{ route('employees.create') }}" class="text-indigo-600 text-sm hover:underline mt-1 inline-block">Tambah karyawan pertama</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50 text-left">
                            <th class="px-6 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500">Kode</th>
                            <th class="px-6 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500">Nama</th>
                            <th class="px-6 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500">Jabatan</th>
                            <th class="px-6 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500">Departemen</th>
                            <th class="px-6 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500 text-center">Error</th>
                            <th class="px-6 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500">Bergabung</th>
                            <th class="px-6 py-3.5 font-semibold text-xs uppercase tracking-wider text-slate-500 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($employees as $employee)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-3.5 font-mono text-xs text-slate-500">{{ $employee->employee_code }}</td>
                                <td class="px-6 py-3.5">
                                    <a href="{{ route('employees.show', $employee) }}" class="font-semibold text-slate-900 hover:text-indigo-600 transition-colors">{{ $employee->name }}</a>
                                </td>
                                <td class="px-6 py-3.5 text-slate-600">{{ $employee->position }}</td>
                                <td class="px-6 py-3.5">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">{{ $employee->department }}</span>
                                </td>
                                <td class="px-6 py-3.5 text-center">
                                    <span class="inline-flex items-center justify-center min-w-[1.75rem] h-7 px-1.5 rounded-full text-xs font-bold {{ $employee->human_errors_count > 0 ? 'bg-red-50 text-red-700 ring-1 ring-red-600/10' : 'bg-slate-50 text-slate-400' }}">
                                        {{ $employee->human_errors_count }}
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-slate-400 text-xs">{{ $employee->joined_at?->format('d M Y') ?? '-' }}</td>
                                <td class="px-6 py-3.5 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('employees.edit', $employee) }}" class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium text-indigo-600 hover:bg-indigo-50 rounded-md transition-colors">Edit</a>
                                        <form action="{{ route('employees.destroy', $employee) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus karyawan ini?')">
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
                {{ $employees->links() }}
            </div>
        @endif
    </div>
@endsection
