@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('meta_description', 'Dashboard admin dummy untuk panel pengelolaan Medicova.')

@section('content')

<section class="dashboard-shell">
    <div class="container">
        <div class="dashboard-hero">
            <div class="breadcrumb">
                <a href="{{ route('landing') }}">Beranda</a>
                <span class="breadcrumb-sep">/</span>
                <span>Dashboard Admin</span>
            </div>

            <div class="dashboard-hero__head">
                <div>
                    <div class="dashboard-kicker">Admin Panel</div>
                    <h1>Dashboard Admin Medicova</h1>
                    <p>Panel dummy untuk mengelola konten, produk, pengguna, dan transaksi tanpa database.</p>
                </div>

                <div class="dashboard-hero__meta">
                    <div class="dashboard-mini-stat">
                        <span class="dashboard-mini-stat__label">Role aktif</span>
                        <span class="dashboard-mini-stat__value">Admin</span>
                    </div>
                    <div class="dashboard-mini-stat">
                        <span class="dashboard-mini-stat__label">Akun login</span>
                        <span class="dashboard-mini-stat__value">admin@medicova.com</span>
                    </div>
                    <div class="dashboard-mini-stat">
                        <span class="dashboard-mini-stat__label">Akses</span>
                        <span class="dashboard-mini-stat__value">Full management</span>
                    </div>
                </div>
            </div>

            <div class="dashboard-hero__actions">
                <a href="{{ route('admin.articles') }}" class="btn btn-primary btn-sm">Kelola Artikel</a>
                <a href="{{ route('admin.products') }}" class="btn btn-ghost btn-sm">Kelola Produk</a>
                <a href="{{ route('admin.users') }}" class="btn btn-ghost btn-sm">Kelola Pengguna</a>
                <a href="{{ route('admin.transactions') }}" class="btn btn-ghost btn-sm">Kelola Transaksi</a>
            </div>
        </div>

        <div class="txn-summary">
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon txn-summary-card__icon--blue">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M4 4h12v12H4z" stroke="#1B4FD8" stroke-width="1.5"/><path d="M7 8h6M7 11h4" stroke="#1B4FD8" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">4</p>
                    <p class="txn-summary-card__lbl">Menu utama</p>
                </div>
            </div>
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon txn-summary-card__icon--green">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M10 3v14M3 10h14" stroke="#10B981" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">18</p>
                    <p class="txn-summary-card__lbl">Item terdaftar</p>
                </div>
            </div>
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon txn-summary-card__icon--amber">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><circle cx="10" cy="10" r="7" stroke="#F59E0B" stroke-width="1.5"/><path d="M10 7v4M10 13v.5" stroke="#F59E0B" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">7</p>
                    <p class="txn-summary-card__lbl">Menunggu review</p>
                </div>
            </div>
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon txn-summary-card__icon--neutral">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M6 6h8v8H6z" stroke="#64748B" stroke-width="1.5"/><path d="M8 8h4M8 10h4" stroke="#64748B" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">96%</p>
                    <p class="txn-summary-card__lbl">Kesiapan dashboard</p>
                </div>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="dashboard-card card">
                <div class="dashboard-card__head">
                    <div>
                        <p class="eyebrow">Admin Access</p>
                        <h2 class="dashboard-card__title">Akses kelola cepat</h2>
                    </div>
                    <span class="badge badge-blue">Admin</span>
                </div>
                <div class="dashboard-card__body">
                    <div class="dashboard-link-list">
                        <a href="{{ route('admin.articles') }}">Kelola Artikel</a>
                        <a href="{{ route('admin.products') }}">Kelola Produk Asuransi</a>
                        <a href="{{ route('admin.users') }}">Kelola Pengguna</a>
                        <a href="{{ route('admin.transactions') }}">Kelola Transaksi / Klaim</a>
                    </div>
                </div>
            </div>

            <div class="dashboard-card card">
                <div class="dashboard-card__head">
                    <div>
                        <p class="eyebrow">Ringkasan Admin</p>
                        <h2 class="dashboard-card__title">Status panel</h2>
                    </div>
                </div>
                <div class="dashboard-card__body">
                    <div class="dashboard-status-list">
                        <div class="dashboard-status-item">
                            <span class="dashboard-status-item__label">Login sebagai</span>
                            <span class="dashboard-status-item__value">admin@medicova.com</span>
                        </div>
                        <div class="dashboard-status-item">
                            <span class="dashboard-status-item__label">Fokus utama</span>
                            <span class="dashboard-status-item__value">Konten, katalog, user, transaksi</span>
                        </div>
                        <div class="dashboard-status-item">
                            <span class="dashboard-status-item__label">Logout cepat</span>
                            <span class="dashboard-status-item__value"><a href="{{ route('logout') }}" class="txn-view-btn">Logout</a></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
