@extends('layout')
@section('title', 'contact')
@push('styles')
<link rel="stylesheet" href="{{ asset('style/contact.css') }}">
@endpush
@section('content')
<section id="section-wrapper">
    <div class="box-wrapper">
        <div class="info-wrap">
            <h2 class="info-title">contact Information</h2>
            <h3 class="info-sub-title">Fil up</h3>
            <ul class="info-details">
                <li>
                    <i class="fa-solid fa-phone icon"></i>
                    <span>Phone:</span><a href="tel:0335-774425">0335-774425
                    </a>
                </li>
                <li>
                    <i class="fa-solid fa-location-dot icon"></i>
                    <span>Lokasi:</span><a href="">JL.Raya Pakuniran KM 134</a>
                </li>
                <li>
                    <i class="fa-solid fa-paper-plane icon"></i>
                    <span>Email:</span><a href="mailto:tunasmulia@gmail.com"> tktunasmulia@gmail.com</a>
                </li>
            </ul>
            <ul class="social-icons">
                <li>
                    <a href="https://www.instagram.com/kbtktunasmulia/">
                        <i class="fa-brands fa-instagram"></a></i>
                    </a>
                </li>
                <li>
                    <a href="">
                        <i class="fa-brands fa-facebook"></i>
                    </a>
                </li>
            </ul>
        </div>
        <div class="form-wrap">
            <form action="https://formspree.io/f/xyzgqogy" method="POST">
                <h2 class="form-title">Send us a message</h2>
                <div class="form-fields">
                    <div class="form-group">
                        <input type="text" class="fnama" name="first_name" placeholder="First Name" required />
                    </div>
                    <div class="form-group">
                        <input type="text" class="lnama" name="last_name" placeholder="Last Name" required />
                    </div>
                    <div class="form-group">
                        <input type="email" class="email" name="email" placeholder="Email" required />
                    </div>
                    <div class="form-group">
                        <input type="tel" class="phone" name="phone" placeholder="Phone" required />
                    </div>
                    <div class="form-group">
                        <textarea name="message" placeholder="Message" required></textarea>
                    </div>
                </div>
                <input type="submit" value="Send Message" class="submit-button" />
            </form>

        </div>
    </div>
</section>
@endsection
