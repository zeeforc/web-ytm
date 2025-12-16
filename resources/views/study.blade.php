@extends('layout')
@section('title', 'Model Pembelajaran')
@push('styles')
<link rel="stylesheet" href="{{ asset('style/model.css') }}">
@endpush
@section('content')

<header class="text-white text-center py-5" style="background-color: rgb(60, 121, 0)">
    <h1>Informasi Sekolah</h1>
    <p class="lead">
        Menjadi yang terbaik dalam pendidikan dan pengembangan siswa.

    </p>
</header>


<!-- Kurikulum Section -->
<div class="container">
    <section class="section">
        <div class="text-center" style="margin-top: 3rem; margin-bottom: 6rem">
            <h2>Kurikulum</h2>
            <p class="text-muted" style="border-bottom: 2px solid; padding-bottom: 1rem">Kurikulum Tingkat Satuan
                Pendidikan dan Kurikulum Merdeka yang dikembangkan secara professional dan kurikulum merdeka bermain
                (tahap sosialisasi)

                Pendidikan Karakter di sekolah serta pemantauan bersama oleh guru dan orang tua
            </p>
            <ul>
                <li>Mengaji, sholat, hafalan surat-surat pendek, hadist dan do’a harian</li>
                <li>Pengenalan bahasa asing: Bahasa Arab dan Bahasa Inggris </li>
                <li>Kegiatan Extra Drumband, berenang, vokal / musik, melukis / mewarnai,bhs Arab dan tari</li>
            </ul>
        </div>
        <div class="kurikulum">
            @if($studies)
            <img src="{{ $studies->image_url }}" alt="{{ $studies->study_profile_title }}">
            <div class="kurikulum-content">
                <h2>{{ $studies->study_profile_title }}</h2>
                <ul>
                    <li>{{ $studies->study_profile_desk }}</li>
                </ul>
            </div>
            @else
            <p class="text-center">Belum ada data kurikulum.</p>
            @endif
        </div>
    </section>

    <!-- Ekstrakurikuler Section -->
    <section class="section p-5">
        <div class="text-center" style="margin-top: 3rem; margin-bottom: 6rem">
            <h2>Ekstrakurikuler</h2>
            <p class="text-muted" style="border-bottom: 2px solid; padding-bottom: 1rem">
                Berbagai kegiatan ekstrakurikuler untuk mengembangkan bakat siswa.
            </p>
        </div>
        <div class="row justify-content-center extra">
            @foreach ($extras as $extra)
            <div class="col-md-4 mb-3 extra-item">
                <div class="card">
                    <img src="{{$extra->image_url }}" alt="{{ $extra->extra_title }}">
                    <div class="card-body">
                        <p class="card-text">
                            {{$extra->extra_title}}
                        </p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    <!--fasilitas-->
    <section class="section">
        <div class="text-center" style="margin-top: 3rem; margin-bottom: 6rem">
            <h2>Fasilitas Sekolah</h2>
            <p class="text-muted" style="border-bottom: 2px solid; padding-bottom: 1rem">
                Fasilitas yang mendukung proses belajar mengajar dan kegiatan siswa.
            </p>
        </div>
        <div class="row justify-content-center extra">
            @foreach ($saranas as $sarana)
            <div class="col-md-4 mb-3 extra-item">
                <div class="card">
                    <img src="{{$sarana->image_url }}" alt="{{ $sarana->facility_title }}">
                    <div class="card-body">
                        <p class="card-text">
                            {{ $sarana->facility_title }}
                        </p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
