@extends('layouts.app')

@section('title', 'Kelola Artikel')
@section('meta_description', 'Panel dummy untuk kelola artikel Medicova.')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="{{ route('landing') }}">Beranda</a>
            <span class="breadcrumb-sep">/</span>
            <span>Kelola Artikel</span>
        </div>
        <h1>Kelola Artikel</h1>
        <p>Panel UI dummy untuk memantau status artikel, draft, dan performa konten.</p>
    </div>
</div>

<section class="section--sm">
    <div class="container">
        <div class="txn-summary">
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon txn-summary-card__icon--blue">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><rect x="4" y="3" width="12" height="14" rx="2" stroke="#1B4FD8" stroke-width="1.5"/><path d="M7 7h6M7 10h6M7 13h4" stroke="#1B4FD8" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">24</p>
                    <p class="txn-summary-card__lbl">Artikel aktif</p>
                </div>
            </div>
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon txn-summary-card__icon--green">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M10 3v14M3 10h14" stroke="#10B981" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">8</p>
                    <p class="txn-summary-card__lbl">Sudah terbit</p>
                </div>
            </div>
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon txn-summary-card__icon--amber">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><circle cx="10" cy="10" r="7" stroke="#F59E0B" stroke-width="1.5"/><path d="M10 7v4M10 13v.5" stroke="#F59E0B" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">4</p>
                    <p class="txn-summary-card__lbl">Draft</p>
                </div>
            </div>
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon txn-summary-card__icon--neutral">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M6 6h8v8H6z" stroke="#64748B" stroke-width="1.5"/><path d="M8 8h4M8 10h4" stroke="#64748B" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">1.2k</p>
                    <p class="txn-summary-card__lbl">Rata-rata views</p>
                </div>
            </div>
        </div>

        <div class="txn-controls">
            <div class="search-bar">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="7" cy="7" r="4.5" stroke="currentColor" stroke-width="1.4"/><path d="M10.5 10.5l2.5 2.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                <input type="text" placeholder="Cari judul artikel...">
            </div>
            <div class="filter-tabs">
                <button class="filter-tab active">Semua</button>
                <button class="filter-tab">Published</button>
                <button class="filter-tab">Draft</button>
            </div>
            <div class="ml-auto">
                <a href="{{ route('articles') }}" class="btn btn-primary btn-sm">Tambah Artikel</a>
            </div>
        </div>

        <div class="txn-table-wrap">
            <table class="txn-table">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Penulis</th>
                        <th>Tanggal</th>
                        <th>Views</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <p class="txn-plan">Memahami Manfaat Asuransi Kesehatan Komprehensif</p>
                            <p class="txn-plan-sub">SEO: rawat inap vs rawat jalan</p>
                        </td>
                        <td><span class="badge badge-blue">Panduan</span></td>
                        <td><span class="badge badge-green">Published</span></td>
                        <td>dr. Rahma Santika</td>
                        <td class="txn-date">12 Jun 2024</td>
                        <td class="txn-amount">2.340</td>
                        <td><a href="{{ route('article.detail', ['slug' => 'memahami-manfaat-asuransi-kesehatan-komprehensif']) }}" class="txn-view-btn">Lihat</a></td>
                    </tr>
                    <tr>
                        <td>
                            <p class="txn-plan">5 Kesalahan Umum Saat Mengajukan Klaim Asuransi</p>
                            <p class="txn-plan-sub">Konten edukasi klaim</p>
                        </td>
                        <td><span class="badge badge-blue">Klaim</span></td>
                        <td><span class="badge badge-green">Published</span></td>
                        <td>Medicova Editorial</td>
                        <td class="txn-date">8 Jun 2024</td>
                        <td class="txn-amount">1.120</td>
                        <td><a href="{{ route('article.detail', ['slug' => '5-kesalahan-umum-saat-mengajukan-klaim-asuransi']) }}" class="txn-view-btn">Lihat</a></td>
                    </tr>
                    <tr>
                        <td>
                            <p class="txn-plan">Panduan Klaim Rawat Jalan Tanpa Antri</p>
                            <p class="txn-plan-sub">Butuh ilustrasi hero baru</p>
                        </td>
                        <td><span class="badge badge-slate">Draft</span></td>
                        <td><span class="txn-badge-pending">Draft</span></td>
                        <td>Medicova Editorial</td>
                        <td class="txn-date">1 Jun 2024</td>
                        <td class="txn-amount">—</td>
                        <td><a href="{{ route('articles') }}" class="txn-view-btn">Edit</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

@endsection
