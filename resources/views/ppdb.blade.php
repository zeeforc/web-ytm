@extends('layout')
@section('title', 'PPDB - Info')
@push('styles')
<link rel="stylesheet" href="{{ asset('style/info.css') }}">
@endpush
@section('content')
<header>
    <div class="container">
        <h1>Pendaftaran Peserta Didik Baru</h1>
        <p>PPDB Tahun Ajaran 2024/2025</p>
    </div>
</header>
<div class="PPDB">
    @forelse($ppdbs as $ppdb)
    <img src="{{ $ppdb->image_url }}" alt="PPDB">
    @empty
    <p class="text-center">Belum ada poster PPDB.</p>
    @endforelse
</div>
@endsection
