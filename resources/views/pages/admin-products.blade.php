@extends('layouts.app')

@section('title', 'Kelola Produk Asuransi')
@section('meta_description', 'Panel dummy untuk kelola produk asuransi Medicova.')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="{{ route('landing') }}">Beranda</a>
            <span class="breadcrumb-sep">/</span>
            <span>Kelola Produk Asuransi</span>
        </div>
        <h1>Kelola Produk Asuransi</h1>
        <p>Daftar produk dummy untuk simulasi manajemen katalog dan status plan.</p>
    </div>
</div>

<section class="section--sm">
    <div class="container">
        <div class="txn-summary">
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon txn-summary-card__icon--blue">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><rect x="3" y="4" width="14" height="12" rx="2" stroke="#1B4FD8" stroke-width="1.5"/><path d="M6 8h8M6 11h5" stroke="#1B4FD8" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">18</p>
                    <p class="txn-summary-card__lbl">Total produk</p>
                </div>
            </div>
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon txn-summary-card__icon--green">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M10 3v14M3 10h14" stroke="#10B981" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">12</p>
                    <p class="txn-summary-card__lbl">Aktif</p>
                </div>
            </div>
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon txn-summary-card__icon--amber">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><circle cx="10" cy="10" r="7" stroke="#F59E0B" stroke-width="1.5"/><path d="M10 7v4M10 13v.5" stroke="#F59E0B" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">4</p>
                    <p class="txn-summary-card__lbl">Perlu review</p>
                </div>
            </div>
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon txn-summary-card__icon--neutral">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M5 7h10M5 10h10M5 13h10" stroke="#64748B" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">Rp 145k</p>
                    <p class="txn-summary-card__lbl">Premi terendah</p>
                </div>
            </div>
        </div>

        <div class="txn-controls">
            <div class="search-bar">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="7" cy="7" r="4.5" stroke="currentColor" stroke-width="1.4"/><path d="M10.5 10.5l2.5 2.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                <input type="text" placeholder="Cari nama produk...">
            </div>
            <div class="filter-tabs">
                <button class="filter-tab active">Semua</button>
                <button class="filter-tab">Kesehatan</button>
                <button class="filter-tab">Kritis</button>
            </div>
            <div class="ml-auto">
                <a href="{{ route('insurance') }}" class="btn btn-primary btn-sm">Tambah Produk</a>
            </div>
        </div>

        <div class="txn-table-wrap">
            <table class="txn-table">
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Premi</th>
                        <th>Limit Tahunan</th>
                        <th>Status</th>
                        <th>Rating</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <p class="txn-plan">MediShield Premium</p>
                            <p class="txn-plan-sub">Kesehatan komprehensif keluarga</p>
                        </td>
                        <td><span class="badge badge-blue">Kesehatan</span></td>
                        <td class="txn-amount">Rp 350.000</td>
                        <td class="txn-date">Rp 500 jt</td>
                        <td><span class="badge badge-green">Aktif</span></td>
                        <td class="txn-date">4.9/5</td>
                        <td><a href="{{ route('insurance.detail', ['id' => 2]) }}" class="txn-view-btn">Lihat</a></td>
                    </tr>
                    <tr>
                        <td>
                            <p class="txn-plan">MediShield Basic Care</p>
                            <p class="txn-plan-sub">Entry-level, rawat inap saja</p>
                        </td>
                        <td><span class="badge badge-blue">Kesehatan</span></td>
                        <td class="txn-amount">Rp 145.000</td>
                        <td class="txn-date">Rp 100 jt</td>
                        <td><span class="badge badge-green">Aktif</span></td>
                        <td class="txn-date">4.6/5</td>
                        <td><a href="{{ route('insurance.detail', ['id' => 1]) }}" class="txn-view-btn">Lihat</a></td>
                    </tr>
                    <tr>
                        <td>
                            <p class="txn-plan">MediShield Critical Guard</p>
                            <p class="txn-plan-sub">Perlindungan penyakit kritis</p>
                        </td>
                        <td><span class="badge badge-blue">Kritis</span></td>
                        <td class="txn-amount">Rp 195.000</td>
                        <td class="txn-date">Rp 500 jt</td>
                        <td><span class="txn-badge-pending">Review</span></td>
                        <td class="txn-date">4.7/5</td>
                        <td><a href="{{ route('insurance.detail', ['id' => 3]) }}" class="txn-view-btn">Lihat</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

@endsection
