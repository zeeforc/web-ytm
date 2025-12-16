@extends('layout')
@section('title', 'Profile')
@push('styles')
<link rel="stylesheet" href="{{ asset('style/profile.css') }}">
@endpush
@section('content')

<div class="animasi">
    <h2>Profil Sekolah</h2>
</div>

<section id="tentang-kami" class="py-5">
    <div class="container">
        <h3 class="text-center mb-5 ">Tentang Kami</h3>
        <div class="row align-items-center">
            <div class="col-md-6">
                <img src="{{asset('assets/image/profil.webp')}}" class="img-fluid rounded shadow" alt="Tentang Kami" />
            </div>
            <div class="col-md-6">
                <h2 class="kb">Kb-Tk Tunas Mulia</h2>
                <p>
                    Selamat datang di KB-TK Tunas Mulia, tempat kami mendidik
                    generasi muda dengan kasih sayang dan dedikasi. Kami berkomitmen
                    untuk memberikan pendidikan berkualitas tinggi dengan fasilitas
                    modern serta lingkungan yang ramah anak.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Visi Misi Section -->
<section id="visi-misi" class="py-5 bg-light">
    <div class="container">
        <h3 class="text-center mb-5">Visi & Misi</h3>

        <div class="row">
            @forelse($visis as $visi)
            <div class="col-md-6">
                <h4>{{ $visi->visi_title }}</h4>
                <p>{!! nl2br(e($visi->visi_desk)) !!}</p>
            </div>

            <div class="col-md-6">
                <h4>{{ $visi->misi_title }}</h4>
                <p>{!! nl2br(e($visi->misi_desk)) !!}</p>
            </div>
            @empty
            <p class="text-center">Belum ada Data.</p>
            @endforelse
        </div>
    </div>
</section>

<!-- Struktur Sekolah -->
@if($kepsek)
<section class="kepala-sekolah text-center mb-5">
    <img src="{{ $kepsek->image_url }}" alt="{{ $kepsek->name }}">
    <h3>{{ $kepsek->name }}</h3>
    <p>{{ $kepsek->position }}</p>
</section>
@endif

<section class="tenaga-pendidik text-center row">
    @foreach($gurus as $guru)
    <div class="col-md-4 mb-4 tenaga-pendidik-item">
        <img src="{{ $guru->image_url }}" alt="{{ $guru->name }}">
        <p>{{ $guru->position }}</p>
    </div>
    @endforeach
</section>
@endsection