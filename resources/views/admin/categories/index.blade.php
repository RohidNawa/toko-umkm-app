@extends('layouts.app')

@section('title', 'Master Kategori')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-slate-900">Master Kategori Produk (2 Tingkat)</h1>
        <a href="{{ route('admin.categories.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg">+ Tambah Kategori</a>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3 text-left">Nama Kategori</th>
                    <th class="px-4 py-3 text-left">Induk</th>
                    <th class="px-4 py-3 text-left">Slug</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($categories as $cat)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $cat->name }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $cat->parent->name ?? 'Kategori Induk' }}</td>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $cat->slug }}</td>
                        <td class="px-4 py-3">{{ $cat->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="px-4 py-3 text-right space-x-2 text-xs font-medium">
                            <a href="{{ route('admin.categories.edit', $cat) }}" class="text-indigo-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $categories->links() }}</div>
@endsection
