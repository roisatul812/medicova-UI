@extends('layouts.app')

@section('title', 'Keranjang Asuransi')
@section('meta_description', 'Tinjau dan konfirmasi paket asuransi kesehatan pilihan Anda.')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="{{ route('landing') }}">Beranda</a>
            <span class="breadcrumb-sep">/</span>
            <a href="{{ route('insurance') }}">Produk Asuransi</a>
            <span class="breadcrumb-sep">/</span>
            <span>Keranjang</span>
        </div>
        <h1>Tinjau Pilihan Anda</h1>
        <p>Pastikan detail paket sesuai sebelum melanjutkan ke pembayaran.</p>
    </div>
</div>

<section class="section--sm" style="background: var(--off-white);">
    <div class="container">

        <!-- Steps indicator -->
        <div class="checkout-steps">
            <div class="checkout-step checkout-step--active">
                <div class="checkout-step__num">1</div>
                <span>Tinjau Paket</span>
            </div>
            <div class="checkout-step__line"></div>
            <div class="checkout-step checkout-step--next">
                <div class="checkout-step__num">2</div>
                <span>Pembayaran</span>
            </div>
            <div class="checkout-step__line"></div>
            <div class="checkout-step checkout-step--next">
                <div class="checkout-step__num">3</div>
                <span>Konfirmasi</span>
            </div>
        </div>

        <div class="cart-layout">

            <!-- Main content -->
            <div class="cart-main">

                <!-- Selected Plan -->
                <div class="cart-section">
                    <div class="cart-section__head">
                        <h2>Paket yang Dipilih</h2>
                        <a href="{{ route('insurance') }}" class="cart-change-link">Ganti Paket</a>
                    </div>

                    <div class="cart-plan-card">
                        <div class="cart-plan-card__badge">
                            <span class="badge badge-blue">Pilihan Anda</span>
                        </div>
                        <div class="cart-plan-card__inner">
                            <div class="cart-plan-card__left">
                                <div class="cart-plan-card__icon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 3C8 3 5 6 5 9c0 5 7 12 7 12s7-7 7-12c0-3-2.7-6-7-6z" stroke="#1B4FD8" stroke-width="1.5"/><path d="M12 11a2 2 0 100-4 2 2 0 000 4z" stroke="#1B4FD8" stroke-width="1.5"/></svg>
                                </div>
                                <div>
                                    <p class="cart-plan-card__category">Asuransi Kesehatan Individu</p>
                                    <h3 class="cart-plan-card__name">MediShield Premium</h3>
                                    <p class="cart-plan-card__desc">Perlindungan komprehensif rawat inap, rawat jalan, gigi, dan mata untuk individu aktif.</p>
                                </div>
                            </div>
                            <div class="cart-plan-card__right">
                                <p class="cart-plan-card__price-label">Premi per bulan</p>
                                <p class="cart-plan-card__price">Rp 350.000</p>
                                <p class="cart-plan-card__price-annual">Rp 4.200.000 / tahun</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Coverage Details -->
                <div class="cart-section">
                    <div class="cart-section__head">
                        <h2>Manfaat Perlindungan</h2>
                    </div>
                    <div class="cart-benefits-grid">
                        <div class="cart-benefit-item">
                            <div class="cart-benefit-item__icon">
                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none"><rect x="3" y="3" width="12" height="12" rx="2" stroke="#1B4FD8" stroke-width="1.4"/><path d="M9 6v6M6 9h6" stroke="#1B4FD8" stroke-width="1.4" stroke-linecap="round"/></svg>
                            </div>
                            <div>
                                <p class="cart-benefit-item__name">Rawat Inap</p>
                                <p class="cart-benefit-item__val">Maks. Rp 500.000/hari</p>
                            </div>
                        </div>
                        <div class="cart-benefit-item">
                            <div class="cart-benefit-item__icon">
                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none"><circle cx="9" cy="9" r="6" stroke="#1B4FD8" stroke-width="1.4"/><path d="M9 6v4l2.5 1.5" stroke="#1B4FD8" stroke-width="1.4" stroke-linecap="round"/></svg>
                            </div>
                            <div>
                                <p class="cart-benefit-item__name">Rawat Jalan</p>
                                <p class="cart-benefit-item__val">Maks. Rp 200.000/kunjungan</p>
                            </div>
                        </div>
                        <div class="cart-benefit-item">
                            <div class="cart-benefit-item__icon">
                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none"><path d="M5 9a4 4 0 108 0 4 4 0 00-8 0zM9 5V3M9 15v-2" stroke="#1B4FD8" stroke-width="1.4" stroke-linecap="round"/></svg>
                            </div>
                            <div>
                                <p class="cart-benefit-item__name">Perawatan Gigi</p>
                                <p class="cart-benefit-item__val">Maks. Rp 1.500.000/tahun</p>
                            </div>
                        </div>
                        <div class="cart-benefit-item">
                            <div class="cart-benefit-item__icon">
                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none"><ellipse cx="9" cy="9" rx="3" ry="5" stroke="#1B4FD8" stroke-width="1.4"/><path d="M2 9a7 7 0 0014 0M2 9a7 7 0 0114 0" stroke="#1B4FD8" stroke-width="1.4"/></svg>
                            </div>
                            <div>
                                <p class="cart-benefit-item__name">Kesehatan Mata</p>
                                <p class="cart-benefit-item__val">Maks. Rp 800.000/tahun</p>
                            </div>
                        </div>
                        <div class="cart-benefit-item">
                            <div class="cart-benefit-item__icon">
                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none"><path d="M9 3v4l3 2-3 2v4" stroke="#1B4FD8" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/><circle cx="9" cy="9" r="6" stroke="#1B4FD8" stroke-width="1.4"/></svg>
                            </div>
                            <div>
                                <p class="cart-benefit-item__name">Operasi &amp; Tindakan</p>
                                <p class="cart-benefit-item__val">Maks. Rp 50.000.000/kasus</p>
                            </div>
                        </div>
                        <div class="cart-benefit-item">
                            <div class="cart-benefit-item__icon">
                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none"><path d="M5 5l8 8M13 5l-8 8" stroke="#1B4FD8" stroke-width="1.4" stroke-linecap="round"/></svg>
                            </div>
                            <div>
                                <p class="cart-benefit-item__name">Limit Tahunan</p>
                                <p class="cart-benefit-item__val">Rp 500.000.000</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Peserta -->
                <div class="cart-section">
                    <div class="cart-section__head">
                        <h2>Data Tertanggung</h2>
                        <button class="cart-change-link">Edit</button>
                    </div>
                    <div class="cart-person-card">
                        <div class="cart-person-card__avatar">AW</div>
                        <div>
                            <p class="cart-person-card__name">Andi Wirawan</p>
                            <p class="cart-person-card__meta">32 tahun &middot; Laki-laki &middot; NIK: 3578••••••••••••</p>
                        </div>
                        <span class="badge badge-green" style="margin-left: auto;">Tertanggung Utama</span>
                    </div>
                    <p class="cart-add-link">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M7 2v10M2 7h10" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                        Tambah Anggota Keluarga
                    </p>
                </div>

                <!-- Periode & Pilihan Pembayaran -->
                <div class="cart-section">
                    <div class="cart-section__head">
                        <h2>Periode &amp; Siklus Premi</h2>
                    </div>
                    <div class="cart-period-options">
                        <label class="cart-period-opt cart-period-opt--selected">
                            <input type="radio" name="period" checked>
                            <div class="cart-period-opt__info">
                                <p class="cart-period-opt__name">Bulanan</p>
                                <p class="cart-period-opt__desc">Bayar setiap bulan, lebih fleksibel</p>
                            </div>
                            <p class="cart-period-opt__price">Rp 350.000<span>/bln</span></p>
                        </label>
                        <label class="cart-period-opt">
                            <input type="radio" name="period">
                            <div class="cart-period-opt__info">
                                <p class="cart-period-opt__name">Tahunan</p>
                                <p class="cart-period-opt__desc">Hemat Rp 420.000 dibanding bulanan</p>
                            </div>
                            <div style="text-align:right;">
                                <p class="cart-period-opt__price">Rp 3.780.000<span>/thn</span></p>
                                <span class="badge badge-green" style="font-size:0.65rem; padding: 2px 6px;">Hemat 10%</span>
                            </div>
                        </label>
                    </div>
                </div>

            </div>

            <!-- Sidebar summary -->
            <div class="cart-sidebar">
                <div class="sidebar-card">
                    <div class="sidebar-card__header">
                        <h3>Ringkasan Pesanan</h3>
                        <p>MediShield Premium &mdash; Individu</p>
                    </div>
                    <div class="sidebar-card__body">
                        <div class="sidebar-rows">
                            <div class="sidebar-row">
                                <span>Premi dasar</span>
                                <span>Rp 350.000</span>
                            </div>
                            <div class="sidebar-row">
                                <span>Biaya administrasi</span>
                                <span>Rp 15.000</span>
                            </div>
                            <div class="sidebar-row">
                                <span>Diskon promo</span>
                                <span style="color: var(--success);">- Rp 0</span>
                            </div>
                            <div class="sidebar-row">
                                <span>Pajak (10%)</span>
                                <span>Rp 35.000</span>
                            </div>
                        </div>
                        <div class="cart-total-row">
                            <span>Total Bayar</span>
                            <span>Rp 400.000</span>
                        </div>

                        <div class="promo-input-wrap">
                            <input type="text" class="promo-input" placeholder="Kode promo (opsional)">
                            <button class="btn btn-ghost btn-sm">Pakai</button>
                        </div>

                        <div class="sidebar-cta">
                            <a href="{{ route('payment') }}" class="btn btn-primary btn-lg">
                                Lanjut ke Pembayaran
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                            </a>
                        </div>

                        <p class="sidebar-note">Dengan melanjutkan, Anda menyetujui Syarat &amp; Ketentuan dan Kebijakan Privasi Medicova.</p>
                    </div>
                </div>

                <div class="info-box">
                    <h4>Polis aktif dalam 1x24 jam</h4>
                    <p>Setelah pembayaran dikonfirmasi, polis Anda akan aktif dan kartu asuransi digital dapat diunduh langsung.</p>
                </div>

                <div class="info-box" style="background: #ECFDF5; border-color: rgba(16,185,129,0.15);">
                    <h4 style="color: #065F46;">Garansi Uang Kembali 30 Hari</h4>
                    <p>Tidak puas dalam 30 hari pertama? Kami kembalikan 100% premi Anda tanpa pertanyaan.</p>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection