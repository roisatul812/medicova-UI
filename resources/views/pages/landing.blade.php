@extends('layouts.app')

@section('title', 'Beranda')
@section('meta_description', 'Medicova — Temukan asuransi kesehatan terbaik dengan rekomendasi berbasis AI. Cepat, transparan, dan terpercaya.')

@section('content')

{{-- ============================================================
     HERO
     ============================================================ --}}
<section class="hero">
    <div class="container">
        <div class="hero__inner">

            <!-- Content -->
            <div class="hero__content">
                <div class="hero__label">
                    <span class="hero__label-dot"></span>
                    AI-Powered Healthcare Platform
                </div>

                <h1>Proteksi Kesehatan yang <span>Lebih Cerdas</span> untuk Anda</h1>

                <p>Medicova menggunakan kecerdasan buatan untuk mencocokkan kebutuhan kesehatan Anda dengan plan asuransi yang paling sesuai — dalam hitungan menit, bukan minggu.</p>

                <div class="hero__actions">
                    <a href="{{ route('insurance') }}" class="btn btn-primary btn-lg">Temukan Plan Saya</a>
                    <a href="#ai-section" class="btn btn-ghost btn-lg">Tanya AI Medicova</a>
                </div>

                <div class="hero__stats">
                    <div>
                        <div class="hero__stat-value">48K+</div>
                        <div class="hero__stat-label">Pengguna Aktif</div>
                    </div>
                    <div>
                        <div class="hero__stat-value">120+</div>
                        <div class="hero__stat-label">Produk Asuransi</div>
                    </div>
                    <div>
                        <div class="hero__stat-value">98%</div>
                        <div class="hero__stat-label">Klaim Disetujui</div>
                    </div>
                </div>
            </div>

            <!-- Visual Card -->
            <div class="hero__visual">
                <div class="hero-card">
                    <div class="hero-card__header">
                        <span class="hero-card__title">Rekomendasi AI Anda</span>
                        <span class="hero-card__status">Aktif</span>
                    </div>

                    <div class="hero-card__plan">
                        <div>
                            <div class="hero-card__plan-name">Medicova Shield Pro</div>
                            <div class="hero-card__plan-type">Asuransi Kesehatan Komprehensif</div>
                        </div>
                        <div>
                            <div class="hero-card__plan-price">Rp 285K</div>
                            <div class="hero-card__plan-period">/bulan</div>
                        </div>
                    </div>

                    <div style="font-size:0.75rem;color:rgba(255,255,255,0.4);margin:12px 0 4px;">Kecocokan berdasarkan profil Anda</div>
                    <div style="height:6px;background:rgba(255,255,255,0.08);border-radius:3px;overflow:hidden;">
                        <div style="height:100%;width:92%;background:linear-gradient(to right,#1B4FD8,#3B82F6);border-radius:3px;"></div>
                    </div>
                    <div style="font-size:0.7rem;color:rgba(59,130,246,0.85);margin-top:5px;font-weight:600;">92% Cocok</div>

                    <div class="hero-card__metrics">
                        <div class="hero-card__metric">
                            <div class="hero-card__metric-val">Rp 300jt</div>
                            <div class="hero-card__metric-lbl">Maks. Manfaat</div>
                        </div>
                        <div class="hero-card__metric">
                            <div class="hero-card__metric-val">1.247</div>
                            <div class="hero-card__metric-lbl">RS Rekanan</div>
                        </div>
                        <div class="hero-card__metric">
                            <div class="hero-card__metric-val">0%</div>
                            <div class="hero-card__metric-lbl">Biaya Klaim</div>
                        </div>
                        <div class="hero-card__metric">
                            <div class="hero-card__metric-val">24/7</div>
                            <div class="hero-card__metric-lbl">Dukungan</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ============================================================
     FEATURED INSURANCE PLANS
     ============================================================ --}}
<section class="section featured-plans">
    <div class="container">
        <div class="section-header">
            <div class="eyebrow">Produk Unggulan</div>
            <h2>Plan Asuransi Terpopuler</h2>
            <p>Dipilih oleh ribuan pengguna Medicova berdasarkan nilai, cakupan, dan kemudahan klaim.</p>
        </div>

        <div class="plans-grid">

            <!-- Plan 1 -->
            <div class="plan-card">
                <div class="plan-card__top">
                    <div class="plan-card__meta">
                        <span class="plan-card__category">Kesehatan Dasar</span>
                        <span class="badge badge-slate">Populer</span>
                    </div>
                    <div class="plan-card__name">Medicova Basic Care</div>
                    <div class="plan-card__desc">Perlindungan esensial untuk rawat inap dan gawat darurat. Cocok untuk individu muda dan aktif.</div>
                </div>
                <div class="plan-card__body">
                    <div class="plan-card__benefits">
                        <div class="plan-card__benefit">Rawat inap hingga Rp 100 juta/tahun</div>
                        <div class="plan-card__benefit">Biaya gawat darurat 100% ditanggung</div>
                        <div class="plan-card__benefit">1.200+ rumah sakit rekanan</div>
                        <div class="plan-card__benefit">Cashless di seluruh Indonesia</div>
                    </div>
                    <div class="plan-card__price">
                        <div class="plan-card__price-label">Mulai dari</div>
                        <span class="plan-card__price-val">Rp 145.000</span>
                        <span class="plan-card__price-period"> /bulan</span>
                    </div>
                </div>
                <div class="plan-card__foot">
                    <a href="{{ route('insurance.detail', ['id' => 1]) }}" class="btn btn-outline">Lihat Detail</a>
                </div>
            </div>

            <!-- Plan 2 — Featured -->
            <div class="plan-card plan-card--featured">
                <div class="plan-card__top">
                    <div class="plan-card__meta">
                        <span class="plan-card__category">Komprehensif</span>
                        <span class="badge badge-blue">Rekomendasi AI</span>
                    </div>
                    <div class="plan-card__name">Medicova Shield Pro</div>
                    <div class="plan-card__desc">Cakupan menyeluruh termasuk penyakit kritis, rawat jalan, dan perawatan gigi. Pilihan terbaik untuk keluarga.</div>
                </div>
                <div class="plan-card__body">
                    <div class="plan-card__benefits">
                        <div class="plan-card__benefit">Manfaat hingga Rp 300 juta/tahun</div>
                        <div class="plan-card__benefit">Rawat jalan & spesialis termasuk</div>
                        <div class="plan-card__benefit">Perlindungan 36 penyakit kritis</div>
                        <div class="plan-card__benefit">Santunan harian rawat inap</div>
                    </div>
                    <div class="plan-card__price">
                        <div class="plan-card__price-label">Mulai dari</div>
                        <span class="plan-card__price-val">Rp 285.000</span>
                        <span class="plan-card__price-period"> /bulan</span>
                    </div>
                </div>
                <div class="plan-card__foot">
                    <a href="{{ route('insurance.detail', ['id' => 2]) }}" class="btn btn-primary">Lihat Detail</a>
                </div>
            </div>

            <!-- Plan 3 -->
            <div class="plan-card">
                <div class="plan-card__top">
                    <div class="plan-card__meta">
                        <span class="plan-card__category">Penyakit Kritis</span>
                        <span class="badge badge-green">Baru</span>
                    </div>
                    <div class="plan-card__name">Medicova Critical Guard</div>
                    <div class="plan-card__desc">Dirancang khusus untuk perlindungan menyeluruh terhadap 50+ kondisi penyakit kritis serius.</div>
                </div>
                <div class="plan-card__body">
                    <div class="plan-card__benefits">
                        <div class="plan-card__benefit">Manfaat sekaligus hingga Rp 500 juta</div>
                        <div class="plan-card__benefit">Cobertura 50 penyakit kritis</div>
                        <div class="plan-card__benefit">Santunan cacat total permanen</div>
                        <div class="plan-card__benefit">Tidak perlu rawat inap untuk klaim</div>
                    </div>
                    <div class="plan-card__price">
                        <div class="plan-card__price-label">Mulai dari</div>
                        <span class="plan-card__price-val">Rp 195.000</span>
                        <span class="plan-card__price-period"> /bulan</span>
                    </div>
                </div>
                <div class="plan-card__foot">
                    <a href="{{ route('insurance.detail', ['id' => 3]) }}" class="btn btn-outline">Lihat Detail</a>
                </div>
            </div>

        </div>

        <div style="text-align:center;margin-top:36px;">
            <a href="{{ route('insurance') }}" class="btn btn-ghost">Lihat Semua Produk Asuransi</a>
        </div>
    </div>
</section>

{{-- ============================================================
     FEATURED ARTICLES
     ============================================================ --}}
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="eyebrow">Edukasi Kesehatan</div>
            <h2>Artikel Pilihan</h2>
            <p>Tingkatkan literasi kesehatan dan asuransi Anda dengan konten yang ditulis bersama tenaga medis profesional.</p>
        </div>

        <div class="articles-grid">

            <div class="article-card">
                <div class="article-card__img">
                    <div class="article-card__img-inner" style="background:linear-gradient(135deg,#EEF4FF,#DBEAFE);">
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
                    <div class="article-card__excerpt">Memasuki dekade ketiga, kebutuhan proteksi kesehatan Anda berubah signifikan. Inilah panduan memilih plan yang sesuai.</div>
                    <a href="{{ route('article.detail', ['slug' => 'cara-memilih-asuransi-kesehatan-usia-30-an']) }}" class="article-card__link">Baca Selengkapnya &rarr;</a>
                </div>
            </div>

            <div class="article-card">
                <div class="article-card__img">
                    <div class="article-card__img-inner" style="background:linear-gradient(135deg,#ECFDF5,#D1FAE5);">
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
                    <div class="article-card__excerpt">Medical check-up bukan hanya untuk yang merasa sakit. Deteksi dini adalah investasi terbaik untuk masa depan Anda.</div>
                    <a href="{{ route('article.detail', ['slug' => 'pemeriksaan-kesehatan-rutin-tahunan']) }}" class="article-card__link">Baca Selengkapnya &rarr;</a>
                </div>
            </div>

            <div class="article-card">
                <div class="article-card__img">
                    <div class="article-card__img-inner" style="background:linear-gradient(135deg,#FFF7ED,#FED7AA);">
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
                    <div class="article-card__excerpt">Banyak orang gagal klaim karena dokumen tidak lengkap. Pelajari langkah-langkah yang benar dan dokumen apa saja yang diperlukan.</div>
                    <a href="{{ route('article.detail', ['slug' => 'panduan-klaim-asuransi-kesehatan']) }}" class="article-card__link">Baca Selengkapnya &rarr;</a>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ============================================================
     AI ASSISTANT PREVIEW
     ============================================================ --}}
<section class="section ai-section" id="ai-section">
    <div class="container">
        <div class="ai-section__inner">

            <!-- Content -->
            <div class="ai-section__content">
                <div class="section-header" style="margin-bottom:28px;">
                    <div class="eyebrow">Asisten AI</div>
                    <h2>Tanya Apa Saja tentang Asuransi Anda</h2>
                    <p>Asisten AI Medicova siap menjawab pertanyaan Anda 24 jam sehari — mulai dari memilih plan hingga panduan proses klaim.</p>
                </div>
                <div class="ai-section__features">
                    <div class="ai-feature">
                        <div class="ai-feature__icon">
                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none"><circle cx="9" cy="9" r="6" stroke="currentColor" stroke-width="1.5"/><path d="M9 6v3l2 1.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        </div>
                        <div>
                            <h4>Respons Instan</h4>
                            <p>Dapatkan jawaban akurat dalam detik, kapan pun Anda membutuhkan informasi.</p>
                        </div>
                    </div>
                    <div class="ai-feature">
                        <div class="ai-feature__icon">
                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none"><path d="M3 9a6 6 0 1112 0" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M9 3v2M9 13v2M3 9H1M17 9h-2" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
                        </div>
                        <div>
                            <h4>Rekomendasi Personal</h4>
                            <p>AI menganalisis profil kesehatan dan keuangan Anda untuk saran yang relevan.</p>
                        </div>
                    </div>
                    <div class="ai-feature">
                        <div class="ai-feature__icon">
                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none"><path d="M4 14V8a5 5 0 0110 0v6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><rect x="2" y="11" width="4" height="5" rx="1" stroke="currentColor" stroke-width="1.3"/><rect x="12" y="11" width="4" height="5" rx="1" stroke="currentColor" stroke-width="1.3"/></svg>
                        </div>
                        <div>
                            <h4>Panduan Klaim</h4>
                            <p>Proses klaim dipermudah dengan panduan langkah demi langkah yang jelas.</p>
                        </div>
                    </div>
                </div>
                <div style="margin-top:24px;">
                    <a href="{{ route('ai-assistant') }}" class="btn btn-primary">Mulai Chat dengan AI</a>
                </div>
            </div>

            <!-- Chat Preview -->
            <div class="ai-chat-preview">
                <div class="ai-chat-preview__bar">
                    <div style="display:flex;align-items:center;justify-content:center;width:24px;height:24px;background:#1B4FD8;border-radius:4px;">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none"><path d="M2 6h8M6 2v8" stroke="white" stroke-width="1.5" stroke-linecap="round"/></svg>
                    </div>
                    <span class="ai-chat-preview__bar-title">Medicova AI</span>
                    <span class="ai-chat-preview__bar-badge">Online</span>
                </div>

                <div class="ai-chat-messages">
                    <div class="ai-msg ai-msg--bot">
                        <div class="ai-msg__avatar">M</div>
                        <div class="ai-msg__bubble">Halo! Saya asisten AI Medicova. Ada yang bisa saya bantu hari ini?</div>
                    </div>
                    <div class="ai-msg ai-msg--user">
                        <div class="ai-msg__avatar">U</div>
                        <div class="ai-msg__bubble">Saya mencari asuransi untuk keluarga 4 orang dengan budget sekitar 1 juta/bulan.</div>
                    </div>
                    <div class="ai-msg ai-msg--bot">
                        <div class="ai-msg__avatar">M</div>
                        <div class="ai-msg__bubble">Dengan budget Rp 1 juta untuk 4 orang, saya rekomendasikan Medicova Family Shield. Cakupan Rp 200 juta/orang/tahun dengan premi Rp 245 ribu/orang. Mau saya jelaskan detailnya?</div>
                    </div>
                    <div class="ai-msg ai-msg--user">
                        <div class="ai-msg__avatar">U</div>
                        <div class="ai-msg__bubble">Apakah rawat jalan termasuk?</div>
                    </div>
                    <div class="ai-msg ai-msg--bot">
                        <div class="ai-msg__avatar">M</div>
                        <div class="ai-msg__bubble">Ya, rawat jalan termasuk dengan limit Rp 500 ribu/kunjungan, maks 24 kunjungan/tahun. Juga mencakup konsultasi spesialis dan pemeriksaan laboratorium.</div>
                    </div>
                </div>

                <div class="ai-chat-preview__input">
                    <input type="text" placeholder="Ketik pertanyaan Anda..." disabled>
                    <div class="ai-chat-preview__send">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M2 7h10M8 3l4 4-4 4" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ============================================================
     WHY MEDICOVA
     ============================================================ --}}
<section class="section">
    <div class="container">
        <div class="section-header text-center">
            <div class="eyebrow" style="justify-content:center;">Keunggulan Kami</div>
            <h2>Mengapa Memilih Medicova?</h2>
            <p style="max-width:600px;margin:12px auto 0;">Kami membangun platform yang mengedepankan transparansi, kemudahan, dan kepercayaan — bukan sekadar produk asuransi.</p>
        </div>

        <div class="why-grid">
            <div class="why-item">
                <div class="why-item__icon">
                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none"><path d="M11 3l2 6h6l-5 3.6 2 6L11 15l-5 3.6 2-6L3 9h6z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
                </div>
                <h3>Rekomendasi Berbasis AI</h3>
                <p>Algoritma kami menganalisis ratusan parameter kesehatan dan keuangan untuk menemukan plan paling cocok bagi Anda.</p>
            </div>
            <div class="why-item">
                <div class="why-item__icon">
                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none"><path d="M4 11a7 7 0 1014 0 7 7 0 00-14 0z" stroke="currentColor" stroke-width="1.5"/><path d="M8 11l2.5 2.5L14 8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
                <h3>Proses Klaim Digital</h3>
                <p>Ajukan klaim kapan saja langsung dari aplikasi. Diproses dalam 3x24 jam kerja tanpa antrean panjang.</p>
            </div>
            <div class="why-item">
                <div class="why-item__icon">
                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none"><path d="M11 4v2M11 16v2M4 11H2M20 11h-2M6.34 6.34L4.93 4.93M17.07 17.07l-1.41-1.41M6.34 15.66l-1.41 1.41M17.07 4.93l-1.41 1.41" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><circle cx="11" cy="11" r="4" stroke="currentColor" stroke-width="1.5"/></svg>
                </div>
                <h3>Transparan & Tanpa Biaya Tersembunyi</h3>
                <p>Semua biaya premi dan ketentuan manfaat ditampilkan secara jelas sebelum Anda memutuskan untuk mendaftar.</p>
            </div>
            <div class="why-item">
                <div class="why-item__icon">
                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none"><path d="M11 3C7 3 4 6 4 10c0 5 7 9 7 9s7-4 7-9c0-4-3-7-7-7z" stroke="currentColor" stroke-width="1.5"/><path d="M8.5 10.5l2 2 3-3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
                <h3>OJK Terdaftar & Terawasi</h3>
                <p>Medicova beroperasi di bawah pengawasan Otoritas Jasa Keuangan. Uang dan data Anda terlindungi penuh.</p>
            </div>
        </div>
    </div>
</section>

@endsection