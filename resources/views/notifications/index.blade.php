@extends('layouts.app')

@section('title', 'Notifikasi Saya')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-slate-900">Notifikasi In-App</h1>
        <form method="POST" action="{{ route('notifications.mark-all-read') }}">
            @csrf
            <button type="submit" class="px-3 py-1.5 text-xs font-medium bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg">
                Tandai Semua Sudah Dibaca
            </button>
        </form>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100">
        @forelse ($notifications as $notif)
            <div class="p-4 flex items-center justify-between gap-4 {{ $notif->read_at ? 'bg-white' : 'bg-emerald-50/50' }}">
                <div>
                    <p class="text-sm font-medium text-slate-900">{{ $notif->data['message'] ?? 'Notifikasi baru dari TokoKita' }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $notif->created_at->diffForHumans() }}</p>
                </div>
                <a href="{{ route('notifications.read', $notif->id) }}" class="text-xs font-semibold text-emerald-700 hover:underline">
                    Lihat
                </a>
            </div>
        @empty
            <div class="p-8 text-center text-sm text-slate-500">Belum ada notifikasi untuk Anda.</div>
        @endforelse
    </div>
    <div class="mt-4">{{ $notifications->links() }}</div>
@endsection
