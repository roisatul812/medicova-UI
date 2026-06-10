@extends('layouts.app')

@section('title', 'Artikel Kesehatan')
@section('meta_description', 'Baca artikel kesehatan, tips klaim, dan panduan asuransi Medicova.')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="{{ route('landing') }}">Beranda</a>
            <span class="breadcrumb-sep">/</span>
            <span>Artikel Kesehatan</span>
        </div>
        <h1>Artikel Kesehatan</h1>
        <p>Temukan panduan singkat tentang asuransi, klaim, dan kesehatan keluarga.</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="articles-grid">
            <div class="article-card">
                <div class="article-card__img">
                    <div class="article-card__img-inner article-card__img-inner--blue">
                        <svg width="48" height="48" viewBox="0 0 48 48" fill="none"><rect x="16" y="10" width="16" height="28" rx="3" stroke="#1B4FD8" stroke-width="2"/><path d="M20 18h8M20 24h8M20 30h5" stroke="#1B4FD8" stroke-width="1.5" stroke-linecap="round"/></svg>
                    </div>
                </div>
                <div class="article-card__body">
                    <div class="article-card__meta">
                        <span>Asuransi</span>
                        <span>5 menit baca</span>
                        <span>12 Jun 2025</span>
                    </div>
                    <div class="article-card__title">Cara Memilih Asuransi Kesehatan yang Tepat di Usia 30-an</div>
                    <div class="article-card__excerpt">Panduan memilih plan yang sesuai kebutuhan dan anggaran Anda.</div>
                    <a href="{{ route('article.detail', ['slug' => 'cara-memilih-asuransi-kesehatan-usia-30-an']) }}" class="article-card__link">Baca Selengkapnya &rarr;</a>
                </div>
            </div>

            <div class="article-card">
                <div class="article-card__img">
                    <div class="article-card__img-inner article-card__img-inner--green">
                        <svg width="48" height="48" viewBox="0 0 48 48" fill="none"><circle cx="24" cy="24" r="12" stroke="#065F46" stroke-width="2"/><path d="M24 18v6l4 2" stroke="#065F46" stroke-width="1.5" stroke-linecap="round"/></svg>
                    </div>
                </div>
                <div class="article-card__body">
                    <div class="article-card__meta">
                        <span>Kesehatan</span>
                        <span>4 menit baca</span>
                        <span>8 Jun 2025</span>
                    </div>
                    <div class="article-card__title">5 Pemeriksaan Kesehatan Rutin yang Wajib Dilakukan Setiap Tahun</div>
                    <div class="article-card__excerpt">Deteksi dini membantu menjaga kesehatan jangka panjang.</div>
                    <a href="{{ route('article.detail', ['slug' => 'pemeriksaan-kesehatan-rutin-tahunan']) }}" class="article-card__link">Baca Selengkapnya &rarr;</a>
                </div>
            </div>

            <div class="article-card">
                <div class="article-card__img">
                    <div class="article-card__img-inner article-card__img-inner--amber">
                        <svg width="48" height="48" viewBox="0 0 48 48" fill="none"><path d="M24 12l3 9h9l-7 5 3 9-8-6-8 6 3-9-7-5h9z" stroke="#92400E" stroke-width="2" stroke-linejoin="round"/></svg>
                    </div>
                </div>
                <div class="article-card__body">
                    <div class="article-card__meta">
                        <span>Tips Klaim</span>
                        <span>6 menit baca</span>
                        <span>1 Jun 2025</span>
                    </div>
                    <div class="article-card__title">Panduan Lengkap Mengajukan Klaim Asuransi Kesehatan Tanpa Ribet</div>
                    <div class="article-card__excerpt">Kenali alur dan dokumen yang diperlukan agar klaim lebih lancar.</div>
                    <a href="{{ route('article.detail', ['slug' => 'panduan-klaim-asuransi-kesehatan']) }}" class="article-card__link">Baca Selengkapnya &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection