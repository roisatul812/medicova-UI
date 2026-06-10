@extends('layouts.app')

@section('title', 'Kelola Pengguna')
@section('meta_description', 'Panel dummy untuk kelola pengguna Medicova.')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="{{ route('landing') }}">Beranda</a>
            <span class="breadcrumb-sep">/</span>
            <span>Kelola Pengguna</span>
        </div>
        <h1>Kelola Pengguna</h1>
        <p>Simulasi UI untuk melihat status akun, akses, dan preferensi pengguna.</p>
    </div>
</div>

<section class="section--sm">
    <div class="container">
        <div class="txn-summary">
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon txn-summary-card__icon--blue">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><circle cx="10" cy="7" r="3" stroke="#1B4FD8" stroke-width="1.5"/><path d="M4 16c1.5-3 4-4 6-4s4.5 1 6 4" stroke="#1B4FD8" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">1.248</p>
                    <p class="txn-summary-card__lbl">Total pengguna</p>
                </div>
            </div>
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon txn-summary-card__icon--green">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M10 3v14M3 10h14" stroke="#10B981" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">1.020</p>
                    <p class="txn-summary-card__lbl">Akun aktif</p>
                </div>
            </div>
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon txn-summary-card__icon--amber">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><circle cx="10" cy="10" r="7" stroke="#F59E0B" stroke-width="1.5"/><path d="M10 7v4M10 13v.5" stroke="#F59E0B" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">18</p>
                    <p class="txn-summary-card__lbl">Verifikasi pending</p>
                </div>
            </div>
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon txn-summary-card__icon--neutral">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M5 6h10v8H5z" stroke="#64748B" stroke-width="1.5"/><path d="M7 8h6M7 11h4" stroke="#64748B" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">96%</p>
                    <p class="txn-summary-card__lbl">Akun terverifikasi</p>
                </div>
            </div>
        </div>

        <div class="txn-controls">
            <div class="search-bar">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="7" cy="7" r="4.5" stroke="currentColor" stroke-width="1.4"/><path d="M10.5 10.5l2.5 2.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                <input type="text" placeholder="Cari nama pengguna atau email...">
            </div>
            <div class="filter-tabs">
                <button class="filter-tab active">Semua</button>
                <button class="filter-tab">Aktif</button>
                <button class="filter-tab">Pending</button>
            </div>
            <div class="ml-auto">
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">Buka Dashboard</a>
            </div>
        </div>

        <div class="txn-table-wrap">
            <table class="txn-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th>Status</th>
                        <th>Plan</th>
                        <th>Login Terakhir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <p class="txn-plan">Andi Wirawan</p>
                            <p class="txn-plan-sub">Jakarta</p>
                        </td>
                        <td class="txn-date">user@medicova.com</td>
                        <td><span class="badge badge-blue">User</span></td>
                        <td><span class="badge badge-green">Aktif</span></td>
                        <td class="txn-amount">Premium</td>
                        <td class="txn-date">Hari ini</td>
                        <td><a href="{{ route('dashboard') }}" class="txn-view-btn">Detail</a></td>
                    </tr>
                    <tr>
                        <td>
                            <p class="txn-plan">Sinta Maulida</p>
                            <p class="txn-plan-sub">Surabaya</p>
                        </td>
                        <td class="txn-date">sinta@medicova.com</td>
                        <td><span class="badge badge-blue">User</span></td>
                        <td><span class="badge badge-green">Aktif</span></td>
                        <td class="txn-amount">Family</td>
                        <td class="txn-date">Kemarin</td>
                        <td><a href="{{ route('dashboard') }}" class="txn-view-btn">Detail</a></td>
                    </tr>
                    <tr>
                        <td>
                            <p class="txn-plan">Rizky Pratama</p>
                            <p class="txn-plan-sub">Bandung</p>
                        </td>
                        <td class="txn-date">rizky@medicova.com</td>
                        <td><span class="badge badge-slate">Admin</span></td>
                        <td><span class="txn-badge-pending">Pending</span></td>
                        <td class="txn-amount">-</td>
                        <td class="txn-date">3 hari lalu</td>
                        <td><a href="{{ route('dashboard') }}" class="txn-view-btn">Review</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

@endsection
