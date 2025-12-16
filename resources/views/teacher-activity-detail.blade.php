@extends('layout')

@section('title', 'Agenda Guru')

@push('styles')
<link rel="stylesheet" href="{{ asset('style/guru.css') }}">
@endpush

@section('content')
<header>
    <h1>Agenda Guru</h1>
</header>

<div class="agenda-container">
    @forelse ($teachers as $activity)
    <div class="agenda-item">
        <img src="{{ $activity->image_url }}" alt="{{ $activity->teacher_activity_title }}">
        <div class="agenda-details">
            <h3>{{ $activity->teacher_activity_title }}</h3>
            <p><strong>Tanggal:</strong> {{ \Illuminate\Support\Carbon::parse($activity->date)->translatedFormat('d F
                Y') }}</p>
            <p>{{ $activity->teacher_activity_desk }}</p>
        </div>
    </div>
    @empty
    <p>Belum ada agenda guru.</p>
    @endforelse

    <a href="{{ url('/') }}" class="btn">Kembali</a>
</div>
@endsection