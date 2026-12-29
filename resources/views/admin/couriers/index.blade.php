@extends('layouts.app')

@section('title', 'Master Kurir')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-slate-900">Master Jasa Kurir</h1>
        <a href="{{ route('admin.couriers.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg">+ Tambah Kurir</a>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3 text-left">Kode</th>
                    <th class="px-4 py-3 text-left">Nama Kurir</th>
                    <th class="px-4 py-3 text-left">Estimasi</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($couriers as $c)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs">{{ $c->code }}</td>
                        <td class="px-4 py-3 font-medium">{{ $c->name }}</td>
                        <td class="px-4 py-3">{{ $c->estimated_days }}</td>
                        <td class="px-4 py-3">{{ $c->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="px-4 py-3 text-right space-x-2 text-xs font-medium">
                            <a href="{{ route('admin.couriers.edit', $c) }}" class="text-indigo-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.couriers.destroy', $c) }}" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $couriers->links() }}</div>
@endsection
