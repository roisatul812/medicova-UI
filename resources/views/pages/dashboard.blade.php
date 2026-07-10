@extends('layouts.app')

@section('title', 'Dashboard User')
@section('meta_description', 'Ringkasan akun dummy Medicova untuk simulasi alur user.')

@section('content')

<section class="dashboard-shell">
    <div class="container">
        <div class="dashboard-hero">
            <div class="breadcrumb">
                <a href="{{ route('landing') }}">Beranda</a>
                <span class="breadcrumb-sep">/</span>
                <span>Dashboard</span>
            </div>

            <div class="dashboard-hero__head">
                <div>
                    <div class="dashboard-kicker">Dashboard User</div>
                    <h1>Selamat datang kembali, <br> Jake Shim</h1>
                    <p>Ini adalah ringkasan dummy account Medicova untuk melihat aktivitas, status polis, dan pintasan fitur utama.</p>
                </div>

                <div class="dashboard-hero__meta">
                    <div class="dashboard-mini-stat">
                        <span class="dashboard-mini-stat__label">Status akun</span>
                        <span class="dashboard-mini-stat__value">Aktif</span>
                    </div>
                    <div class="dashboard-mini-stat">
                        <span class="dashboard-mini-stat__label">Plan utama</span>
                        <span class="dashboard-mini-stat__value">MediShield Premium</span>
                    </div>
                    <div class="dashboard-mini-stat">
                        <span class="dashboard-mini-stat__label">Login terakhir</span>
                        <span class="dashboard-mini-stat__value">Hari ini, 09.24</span>
                    </div>
                </div>
            </div>

            <div class="dashboard-hero__actions">
                <a href="{{ route('ai-assistant') }}" class="btn btn-primary btn-sm">Tanya AI</a>
                <a href="{{ route('transaction-history') }}" class="btn btn-ghost btn-sm">Riwayat Transaksi</a>
                <a href="{{ route('cart') }}" class="btn btn-ghost btn-sm">Keranjang</a>
                <a href="{{ route('payment') }}" class="btn btn-ghost btn-sm">Pembayaran</a>
            </div>
        </div>

        <div class="txn-summary">
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon txn-summary-card__icon--blue">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M4 11l4-4 3 3 5-5" stroke="#1B4FD8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M4 16h12" stroke="#1B4FD8" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">3</p>
                    <p class="txn-summary-card__lbl">Polis aktif</p>
                </div>
            </div>
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon txn-summary-card__icon--green">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M10 3v14M3 10h14" stroke="#10B981" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">2</p>
                    <p class="txn-summary-card__lbl">Klaim diproses</p>
                </div>
            </div>
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon txn-summary-card__icon--amber">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M5 10h10M10 5v10" stroke="#F59E0B" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">Rp 4,2 jt</p>
                    <p class="txn-summary-card__lbl">Total premi tahun ini</p>
                </div>
            </div>
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon txn-summary-card__icon--neutral">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M6 6h8v8H6z" stroke="#64748B" stroke-width="1.5"/><path d="M8 8h4M8 10h4" stroke="#64748B" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">92%</p>
                    <p class="txn-summary-card__lbl">Kecocokan AI</p>
                </div>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="dashboard-card card">
                <div class="dashboard-card__head">
                    <div>
                        <p class="eyebrow">Ringkasan Akun</p>
                        <h2 class="dashboard-card__title">Status perlindungan Anda</h2>
                    </div>
                    <span class="badge badge-blue">Premium</span>
                </div>
                <div class="dashboard-card__body">
                    <div class="dashboard-status-list">
                        <div class="dashboard-status-item">
                            <span class="dashboard-status-item__label">Plan aktif</span>
                            <span class="dashboard-status-item__value">MediShield Premium Family</span>
                        </div>
                        <div class="dashboard-status-item">
                            <span class="dashboard-status-item__label">Masa aktif</span>
                            <span class="dashboard-status-item__value">01 Jul 2024 - 30 Jun 2025</span>
                        </div>
                        <div class="dashboard-status-item">
                            <span class="dashboard-status-item__label">Metode pembayaran</span>
                            <span class="dashboard-status-item__value">Kartu kredit berakhir 11/28</span>
                        </div>
                    </div>

                    <div class="dashboard-divider"></div>

                    <div class="dashboard-link-list">
                        <a href="{{ route('insurance') }}">Lihat katalog produk</a>
                        <a href="{{ route('articles') }}">Baca artikel terbaru</a>
                        <a href="{{ route('transaction-history') }}">Cek riwayat transaksi</a>
                    </div>
                </div>
            </div>

            <div class="dashboard-card card">
                <div class="dashboard-card__head">
                    <div>
                        <p class="eyebrow">Shortcut</p>
                        <h2 class="dashboard-card__title">Akses cepat</h2>
                    </div>
                </div>
                <div class="dashboard-card__body">
                    <div class="dashboard-quick-grid">
                        <a href="{{ route('ai-assistant') }}" class="dashboard-quick-item">
                            <span class="dashboard-quick-item__icon">AI</span>
                            <span>
                                <strong>AI Assistant</strong>
                                <small>Tanya plan dan klaim</small>
                            </span>
                        </a>
                        <a href="{{ route('cart') }}" class="dashboard-quick-item">
                            <span class="dashboard-quick-item__icon">01</span>
                            <span>
                                <strong>Keranjang</strong>
                                <small>Lanjutkan checkout</small>
                            </span>
                        </a>
                        <a href="{{ route('payment') }}" class="dashboard-quick-item">
                            <span class="dashboard-quick-item__icon">02</span>
                            <span>
                                <strong>Pembayaran</strong>
                                <small>Selesaikan transaksi</small>
                            </span>
                        </a>
                        <a href="{{ route('transaction-history') }}" class="dashboard-quick-item">
                            <span class="dashboard-quick-item__icon">TX</span>
                            <span>
                                <strong>Transaksi</strong>
                                <small>Status premi & klaim</small>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="dashboard-grid dashboard-grid--bottom">
            <div class="dashboard-card card">
                <div class="dashboard-card__head">
                    <div>
                        <p class="eyebrow">Aktivitas Terbaru</p>
                        <h2 class="dashboard-card__title">Timeline akun dummy</h2>
                    </div>
                </div>
                <div class="dashboard-card__body">
                    <div class="dashboard-activity-list">
                        <div class="dashboard-activity-item">
                            <span class="dashboard-activity-item__dot"></span>
                            <div>
                                <strong>Pembayaran premi berhasil</strong>
                                <p>Premi bulan Juni dibayar melalui kartu kredit.</p>
                            </div>
                            <span class="dashboard-activity-item__time">09.24</span>
                        </div>
                        <div class="dashboard-activity-item">
                            <span class="dashboard-activity-item__dot"></span>
                            <div>
                                <strong>Klaim rawat jalan diproses</strong>
                                <p>Nomor referensi #KLM-2024-0412 sedang diverifikasi.</p>
                            </div>
                            <span class="dashboard-activity-item__time">Kemarin</span>
                        </div>
                        <div class="dashboard-activity-item">
                            <span class="dashboard-activity-item__dot"></span>
                            <div>
                                <strong>Rekomendasi plan diperbarui</strong>
                                <p>Medico AI menyesuaikan plan keluarga untuk kebutuhan baru.</p>
                            </div>
                            <span class="dashboard-activity-item__time">2 hari lalu</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dashboard-card card">
                <div class="dashboard-card__head">
                    <div>
                        <p class="eyebrow">Rekomendasi AI</p>
                        <h2 class="dashboard-card__title">Plan yang cocok</h2>
                    </div>
                </div>
                <div class="dashboard-card__body">
                    <div class="dashboard-plan-mini">
                        <div>
                            <strong>MediShield Premium</strong>
                            <p>Proteksi keluarga komprehensif dengan rawat jalan dan gigi.</p>
                        </div>
                        <span class="badge badge-green">92% match</span>
                    </div>
                    <div class="dashboard-plan-mini">
                        <div>
                            <strong>MediShield Critical Guard</strong>
                            <p>Perlindungan tambahan untuk penyakit kritis dan rawat inap.</p>
                        </div>
                        <span class="badge badge-slate">Opsional</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
