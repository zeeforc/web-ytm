@extends('layout')
@section('title', 'Galery')
@push('styles')
<link rel="stylesheet" href="{{ asset('style/galeri.css') }}">
@endpush
@section('content')
<div class="galery">
    <div class="heading">
        <h3> Kegiatan <span>Guru & Siswa</span></h3>
    </div>
</div>

<!--galery-->
<div class="container">
    @forelse($galeries as $gallery)
    @foreach($gallery->image_urls as $url)
    <a href="{{ $url }}" data-lightbox="models" data-title="Galeri">
        <div class="box">
            <img src="{{ $url }}" alt="Galeri" />
        </div>
    </a>
    @endforeach
    @empty
    <p class="text-center">Belum ada galeri.</p>
    @endforelse
</div>
@endsection
