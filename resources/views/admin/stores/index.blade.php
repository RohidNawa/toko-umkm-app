@extends('layouts.app')

@section('title', 'Verifikasi & Toko UMKM')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Manajemen &amp; Verifikasi Toko UMKM</h1>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3 text-left">Nama Toko</th>
                    <th class="px-4 py-3 text-left">Pemilik</th>
                    <th class="px-4 py-3 text-left">Kategori</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($stores as $store)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-slate-900">{{ $store->name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $store->owner->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $store->category_name }}</td>
                        <td class="px-4 py-3"><span class="px-2 py-0.5 text-xs rounded-full bg-slate-100">{{ $store->status }}</span></td>
                        <td class="px-4 py-3 text-right"><a href="{{ route('admin.stores.show', $store) }}" class="text-indigo-600 font-medium hover:underline">Tinjau</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $stores->links() }}</div>
@endsection
