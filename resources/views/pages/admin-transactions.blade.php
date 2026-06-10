@extends('layouts.app')

@section('title', 'Kelola Transaksi / Klaim')
@section('meta_description', 'Panel dummy untuk kelola transaksi dan klaim Medicova.')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="{{ route('landing') }}">Beranda</a>
            <span class="breadcrumb-sep">/</span>
            <span>Kelola Transaksi / Klaim</span>
        </div>
        <h1>Kelola Transaksi / Klaim</h1>
        <p>Simulasi UI untuk memantau pembayaran premi, status klaim, dan tindak lanjut.</p>
    </div>
</div>

<section class="section--sm">
    <div class="container">
        <div class="txn-summary">
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon txn-summary-card__icon--blue">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><rect x="2" y="5" width="16" height="10" rx="2" stroke="#1B4FD8" stroke-width="1.5"/><path d="M2 9h16" stroke="#1B4FD8" stroke-width="1.5"/><path d="M6 13h2M10 13h4" stroke="#1B4FD8" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">48</p>
                    <p class="txn-summary-card__lbl">Total transaksi</p>
                </div>
            </div>
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon txn-summary-card__icon--green">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M10 3v14M3 10h14" stroke="#10B981" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">39</p>
                    <p class="txn-summary-card__lbl">Berhasil / disetujui</p>
                </div>
            </div>
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon txn-summary-card__icon--amber">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><circle cx="10" cy="10" r="7" stroke="#F59E0B" stroke-width="1.5"/><path d="M10 7v4M10 13v.5" stroke="#F59E0B" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">7</p>
                    <p class="txn-summary-card__lbl">Menunggu verifikasi</p>
                </div>
            </div>
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon txn-summary-card__icon--neutral">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M5 6h10v8H5z" stroke="#64748B" stroke-width="1.5"/><path d="M7 8h6M7 11h4" stroke="#64748B" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">2</p>
                    <p class="txn-summary-card__lbl">Ditolak</p>
                </div>
            </div>
        </div>

        <div class="txn-controls">
            <div class="search-bar">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="7" cy="7" r="4.5" stroke="currentColor" stroke-width="1.4"/><path d="M10.5 10.5l2.5 2.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                <input type="text" placeholder="Cari nomor transaksi atau klaim...">
            </div>
            <div class="filter-tabs">
                <button class="filter-tab active">Semua</button>
                <button class="filter-tab">Premi</button>
                <button class="filter-tab">Klaim</button>
            </div>
            <div class="ml-auto">
                <a href="{{ route('transaction-history') }}" class="btn btn-primary btn-sm">Lihat Halaman User</a>
            </div>
        </div>

        <div class="txn-table-wrap">
            <table class="txn-table">
                <thead>
                    <tr>
                        <th>Referensi</th>
                        <th>Jenis</th>
                        <th>Produk / Keterangan</th>
                        <th>Tanggal</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="txn-ref">#TXN-2024-0614</td>
                        <td><span class="badge badge-blue">Premi</span></td>
                        <td>
                            <p class="txn-plan">MediShield Premium Family</p>
                            <p class="txn-plan-sub">Pembayaran premi bulan Juni</p>
                        </td>
                        <td class="txn-date">14 Jun 2024</td>
                        <td class="txn-amount">Rp 350.000</td>
                        <td><span class="badge badge-green">Berhasil</span></td>
                        <td><a href="{{ route('transaction-history') }}" class="txn-view-btn">Buka</a></td>
                    </tr>
                    <tr>
                        <td class="txn-ref">#KLM-2024-0589</td>
                        <td><span class="badge badge-navy">Klaim</span></td>
                        <td>
                            <p class="txn-plan">Rawat Inap - RS Hermina Surabaya</p>
                            <p class="txn-plan-sub">Appendicitis, 3 hari rawat inap</p>
                        </td>
                        <td class="txn-date">02 Jun 2024</td>
                        <td class="txn-amount">Rp 2.750.000</td>
                        <td><span class="txn-badge-pending">Diproses</span></td>
                        <td><a href="{{ route('transaction-history') }}" class="txn-view-btn">Review</a></td>
                    </tr>
                    <tr>
                        <td class="txn-ref">#KLM-2024-0412</td>
                        <td><span class="badge badge-navy">Klaim</span></td>
                        <td>
                            <p class="txn-plan">Rawat Jalan - Klinik Sehat Bersama</p>
                            <p class="txn-plan-sub">Konsultasi umum + resep</p>
                        </td>
                        <td class="txn-date">18 Apr 2024</td>
                        <td class="txn-amount">Rp 450.000</td>
                        <td><span class="badge badge-green">Disetujui</span></td>
                        <td><a href="{{ route('transaction-history') }}" class="txn-view-btn">Detail</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

@endsection
