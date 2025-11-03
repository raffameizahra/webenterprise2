@extends('layouts.app')

@section('title', 'Kirim Pesan')

@push('styles')
<style>
    /* ✅ Hero Banner */ 
    .contact-hero { 
        position: relative; 
        height: 550px; 
        overflow: hidden; 
        background: url('{{ asset('images/becak.png') }}') center/cover no-repeat; 
    }

    .contact-hero .hero-overlay { 
        position: absolute; 
        inset: 0; 
        background: linear-gradient(90deg, rgba(70, 7, 78, 0.9) 0%, rgba(25, 123, 208, 0.2) 100%); opacity: 0.8; z-index: 1; 
    }

    .contact-hero .hero-content { 
        position: absolute; 
        top: 437px; 
        left: 123px; 
        z-index: 2; 
        color: white; 
        font-size: 36px; 
        line-height: 43px; 
        text-align: left; 
        text-transform: uppercase; 
        letter-spacing: 0.5px; 
        font-family: 'Ubuntu-Medium', sans-serif; 
        margin: 0; 
        padding: 0; 
        /* ❗ Penting: Hilangkan semua efek visual tambahan */ 
        outline: none; 
        box-shadow: none; 
        background: transparent; 
        border: none; 
        -webkit-font-smoothing: antialiased; 
        -moz-osx-font-smoothing: grayscale; 
    }

    .contact-hero .hero-content h1 { 
        margin: 0; 
        padding: 0; 
        outline: none; 
        box-shadow: none; 
        background: transparent; 
        border: none; 
        display: inline; /* Agar tidak memakan ruang berlebih */ 
    }

    /* ====== CONTAINER ====== */
    .contact-container {
        max-width: 1000px;
        margin: 100px auto;
        padding: 0 20px;
    }

    .contact-container h2 {
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 40px;
        color: #444;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* ====== FORM STYLE ====== */
    form {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px 40px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group.full {
        grid-column: 1 / span 2;
    }

    label {
        font-size: 14px;
        font-weight: 500;
        color: #444;
        margin-bottom: 8px;
    }

    input,
    textarea {
        border: 1px solid #ccc;
        border-radius: 6px;
        padding: 12px 14px;
        font-size: 14px;
        color: #333;
        background: #fff;
        outline: none;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    input::placeholder,
    textarea::placeholder {
        color: #aaa;
    }

    input:focus,
    textarea:focus {
        border-color: #197BD0;
        box-shadow: 0 0 0 2px rgba(25, 123, 208, 0.2);
    }

    textarea {
        resize: none;
        min-height: 140px;
    }

    /* ====== RECAPTCHA + BUTTON ====== */
    .form-footer {
        grid-column: 1 / span 2;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 10px;
        flex-wrap: wrap;
        gap: 20px;
    }

    .contact-btn {
        background: 
            linear-gradient(white, white) padding-box,
            linear-gradient(90deg, #46074E 0%, #197BD0 80%) border-box;
        color: #197BD0;
        border: 2px solid transparent;
        padding: 10px 35px;
        border-radius: 25px;
        font-weight: 500;
        font-size: 15px;
        letter-spacing: 0.5px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .contact-btn:hover {
        opacity: 0.9;
        transform: translateY(-2px);
    }

    /* ====== RESPONSIVE ====== */
    @media (max-width: 768px) {
        form {
            grid-template-columns: 1fr;
        }

        .form-footer {
            flex-direction: column;
            align-items: flex-start;
        }

        .contact-btn {
            width: 100%;
            text-align: center;
        }
    }

    /* ====== LOKASI KAMI ====== */
    .location-section {
        max-width: 1000px;
        margin: 100px auto;
        padding: 0 20px;
        color: #333;
    }

    .location-section h2 {
        font-size: 20px;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 40px;
        color: #444;
    }

    .location-card {
        margin-bottom: 50px;
    }

    .location-card h3 {
        font-size: 15px;
        font-weight: 600;
        margin-bottom: 10px;
        color: #444;
        text-transform: uppercase;
    }

    .location-card p {
        font-size: 14px;
        line-height: 1.7;
        color: #666;
        margin: 5px 0;
    }

</style>
@endpush

@section('content')
<!-- Hero Banner --> 
<section class="contact-hero"> 
    <div class="hero-overlay"></div> 
    <div class="hero-content"> 
        <h1>HUBUNGI KAMI</h1> 
    </div> 
</section>

<div class="contact-container">
    <h2>KIRIM PESAN</h2>
    <form action="#" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">Nama*</label>
            <input type="text" id="name" name="name" placeholder="Nama lengkap Anda" required>
        </div>

        <div class="form-group">
            <label for="email">Email*</label>
            <input type="email" id="email" name="email" placeholder="Alamat email Anda" required>
        </div>

        <div class="form-group">
            <label for="company">Perusahaan/Organisasi</label>
            <input type="text" id="company" name="company" placeholder="Nama perusahaan atau organisasi">
        </div>

        <div class="form-group">
            <label for="phone">Telepon</label>
            <input type="text" id="phone" name="phone" placeholder="Nomor telepon Anda">
        </div>

        <div class="form-group full">
            <label for="message">Isi Pesan*</label>
            <textarea id="message" name="message" placeholder="Isi pesan Anda..." required></textarea>
        </div>

        <!-- reCAPTCHA + Tombol -->
        <div class="form-footer">
            <div class="g-recaptcha" data-sitekey="ISI_SITE_KEY_KAMU"></div>
            <button type="submit" class="contact-btn">KIRIM PESAN</button>
        </div>
    </form>
</div>

<!-- Script Google reCAPTCHA -->
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<!-- Lokasi Kami -->
<section class="location-section">
    <h2>LOKASI KAMI</h2>

    <div class="location-card">
        <h3>KANTOR PUSAT</h3>
        <div class="divider"></div>
        <p>Gedung Ir. H. M. Suseno - Jl. R.P Soeroso No.6, Menteng, Jakarta Pusat</p>
        <p>Phone : (+62 21) 398 38706 - Fax: (+62 21) 316 1701</p>
        <p>Hotline: +6281519400071 / +62811998167</p>
    </div>

    <div class="location-card">
        <h3>KANTOR CABANG</h3>
        <div class="divider"></div>
        <p>Gedung Ir. H. M. Suseno - Jl. R.P Soeroso No.6, Menteng, Jakarta Pusat</p>
        <p>Phone : (+62 21) 398 38706 - Fax: (+62 21) 316 1701</p>
        <p>Hotline: +6281519400071 / +62811998167</p>
    </div>
</section>
@endsection
