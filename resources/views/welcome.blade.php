@extends('layouts.layout')

@section('title', 'Selamat Datang')

@section('content')
<div class="flex flex-col items-center justify-center min-h-[80vh] text-center px-6 hero-gradient reveal">

    <div class="max-w-4xl">
        <div
            class="animate-ios inline-block px-4 py-1.5 mb-6 text-xs font-semibold tracking-widest text-blue-600 uppercase bg-blue-50/50 border border-blue-100 rounded-full reveal">
            E-Izin Digital Ecosystem
        </div>

        <h1
            class="text-5xl md:text-7xl font-extrabold tracking-tight text-gray-900 leading-[1.1] mb-6 reveal reveal-delay-1">
            Izin sekolah <br>
            <span class="text-blue-600">dalam satu ketukan.</span>
        </h1>

        <p class="text-lg md:text-xl text-gray-500 mb-12 max-w-2xl mx-auto leading-relaxed reveal reveal-delay-2">
            Cara paling modern untuk mengelola perizinan siswa. <br class="hidden md:block">
            Cepat, transparan, dan sepenuhnya digital.
        </p>

        <div class="flex flex-col sm:flex-row justify-center items-center gap-5 reveal reveal-delay-3">
            <a href="/pengajuan"
                class="w-full sm:w-auto px-10 py-4 bg-black text-white rounded-2xl font-semibold hover:opacity-80 transition-all shadow-xl shadow-gray-200 transform hover:scale-105 active:scale-95">
                Ajukan Izin
            </a>

            <a href="/cek-status"
                class="w-full sm:w-auto px-10 py-4 glass text-gray-900 rounded-2xl font-semibold hover:bg-white transition-all border border-gray-200 transform hover:scale-105 active:scale-95">
                Lihat Status
            </a>
        </div>
    </div>
</div>

<div class="max-w-6xl mx-auto px-6 py-20 grid grid-cols-1 md:grid-cols-3 gap-8">
    <div class="ios-card p-10 reveal reveal-delay-1">
        <div class="text-3xl mb-4">⚡️</div>
        <h3 class="text-xl font-bold mb-2">Instan</h3>
        <p class="text-gray-500">Tidak perlu lagi mencari guru piket keliling sekolah.</p>
    </div>

    <div class="ios-card p-10 reveal reveal-delay-2">
        <div class="text-3xl mb-4">🛡️</div>
        <h3 class="text-xl font-bold mb-2">Aman</h3>
        <p class="text-gray-500">Data tersimpan rapi dan tidak akan hilang seperti kertas.</p>
    </div>

    <div class="ios-card p-10 reveal reveal-delay-3">
        <div class="text-3xl mb-4">📱</div>
        <h3 class="text-xl font-bold mb-2">Mobile First</h3>
        <p class="text-gray-500">Akses dari smartphone mana saja, kapan saja.</p>
    </div>
</div>
@endsection