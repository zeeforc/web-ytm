@extends('layout')
@section('title', 'Prestasi')
@push('styles')
<link rel="stylesheet" href="{{ asset('style/prestasi.css') }}">
@endpush
@section('content')

<header>
    <h1>Prestasi Sekolah KB-TK Tunas Mulia</h1>
    <nav>
        <ul>
            <li>Prestasi Siswa</li>
        </ul>
    </nav>

</header>
<section id="prestasi-sekolah" class="prestasi">

    <div class="prestasi-items">
        @foreach ($prestasis as $prestasi)
        <div class="prestasi-item">
            <img src="{{$prestasi->image_url }}" alt="Prestasi Murid">
        </div>
        @endforeach
    </div>
</section>
@endsection
