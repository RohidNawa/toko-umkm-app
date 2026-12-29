@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Edit Kategori: {{ $category->name }}</h1>
@endsection

@section('content')
    <div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kategori Induk</label>
                <select name="parent_id" class="w-full rounded-lg border-slate-300 text-sm">
                    <option value="">-- Kategori Induk --</option>
                    @foreach ($parents as $p)
                        <option value="{{ $p->id }}" @selected($category->parent_id == $p->id)>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Kategori</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Ikon</label>
                <input type="text" name="icon" value="{{ old('icon', $category->icon) }}" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" @checked($category->is_active) class="rounded border-slate-300 text-indigo-600"> Aktif
            </label>
            <div class="pt-2">
                <button type="submit" class="px-5 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg">Perbarui Kategori</button>
            </div>
        </form>
    </div>
@endsection
