@extends('layout')
@section('title', 'Home')
@push('styles')
<link rel="stylesheet" href="{{ asset('style/home.css') }}">
@endpush
@section('content')

<section class="home" style="height: 80vh; width: 100%">
    <div class="header">
        <h2 id="typing"></h2>
    </div>
</section>

<div class="date-content">
    <div class="date-container">
        <p>Today's date is: <span id="currentDate"></span></p>
    </div>
</div>
<header>
    <h1>Agenda Sekolah</h1>
</header>
<div class="agenda-content">
    <section class="agenda-icons">
        <!-- Agenda Guru -->
        <div class="icon">
            <a href="/teacher">
                <i class="fas fa-chalkboard-teacher"></i>
                <h3>Agenda Guru</h3>
            </a>
        </div>
        <div class="icon">
            <a href="/student-activity">
                <i class="fas fa-user-graduate"></i>
                <h3>Agenda Siswa</h3>
            </a>
        </div>
    </section>
</div>
@endsection
