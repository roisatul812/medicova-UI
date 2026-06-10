@extends('layouts.app')

@section('title', 'Medicova Shield Pro — Detail Produk')
@section('meta_description', 'Medicova Shield Pro — Asuransi kesehatan komprehensif dengan cakupan rawat inap, rawat jalan, penyakit kritis, dan lebih banyak lagi.')

@section('content')

{{-- ============================================================
     PAGE HEADER
     ============================================================ --}}
<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="{{ route('landing') }}">Beranda</a>
            <span class="breadcrumb-sep">/</span>
            <a href="{{ route('insurance') }}">Produk Asuransi</a>
            <span class="breadcrumb-sep">/</span>
            <span>Medicova Shield Pro</span>
        </div>
        <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:16px;">
            <div>
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
                    <span class="badge badge-blue">Rekomendasi AI</span>
                    <span class="badge" style="background:rgba(16,185,129,0.15);color:#6EE7B7;border:1px solid rgba(16,185,129,0.25);font-size:0.65rem;font-weight:600;padding:3px 10px;">OJK Terdaftar</span>
                </div>
                <h1>Medicova Shield Pro</h1>
                <p>Asuransi Kesehatan Komprehensif</p>
            </div>
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <span style="font-size:0.8rem;color:rgba(255,255,255,0.45);">Bagikan:</span>
                <a href="#" class="btn btn-ghost btn-sm" style="color:rgba(255,255,255,0.5);border-color:rgba(255,255,255,0.15);">Salin Tautan</a>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================
     DETAIL CONTENT
     ============================================================ --}}
<div class="container section">
    <div class="detail-layout">

        {{-- MAIN CONTENT --}}
        <div class="detail-main">

            {{-- Summary Benefits --}}
            <div class="detail-section">
                <h2>Ringkasan Manfaat</h2>
                <div class="benefits-summary">
                    <div class="benefit-item">
                        <div class="benefit-item__val">Rp 300jt</div>
                        <div class="benefit-item__lbl">Maks. Manfaat/Tahun</div>
                    </div>
                    <div class="benefit-item">
                        <div class="benefit-item__val">1.247</div>
                        <div class="benefit-item__lbl">Rumah Sakit Rekanan</div>
                    </div>
                    <div class="benefit-item">
                        <div class="benefit-item__val">98%</div>
                        <div class="benefit-item__lbl">Tingkat Persetujuan Klaim</div>
                    </div>
                </div>
                <p style="font-size:0.875rem;color:var(--text-muted);margin-top:20px;line-height:1.7;">
                    Medicova Shield Pro adalah produk asuransi kesehatan komprehensif yang dirancang untuk memberikan perlindungan menyeluruh mulai dari biaya rawat inap, konsultasi spesialis, penyakit kritis, hingga tindakan operasi. Dengan jaringan rumah sakit rekanan yang luas di seluruh Indonesia, Anda dapat mengakses layanan kesehatan terbaik secara cashless tanpa perlu mengeluarkan biaya di muka.
                </p>
            </div>

            {{-- Coverage Details --}}
            <div class="detail-section">
                <h2>Rincian Cakupan</h2>
                <div class="coverage-list">

                    <div class="coverage-item">
                        <div class="coverage-item__icon">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M8 3v10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        </div>
                        <div>
                            <h4>Rawat Inap</h4>
                            <p>Biaya kamar & makan hingga Rp 1,2 juta/hari (maks. 180 hari/tahun). Termasuk biaya dokter, obat, dan tindakan medis selama rawat inap.</p>
                        </div>
                        <div style="margin-left:auto;text-align:right;flex-shrink:0;">
                            <div style="font-size:1rem;font-weight:700;color:var(--navy);">Rp 1,2jt</div>
                            <div style="font-size:0.72rem;color:var(--slate);">/hari</div>
                        </div>
                    </div>

                    <div class="coverage-item">
                        <div class="coverage-item__icon">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="5" stroke="currentColor" stroke-width="1.4"/><path d="M6 8l1.5 1.5L10 6" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                        <div>
                            <h4>ICU / ICCU</h4>
                            <p>Perawatan di Intensive Care Unit hingga Rp 2,5 juta/hari dengan maks. 30 hari/tahun. Termasuk ventilator dan alat monitoring.</p>
                        </div>
                        <div style="margin-left:auto;text-align:right;flex-shrink:0;">
                            <div style="font-size:1rem;font-weight:700;color:var(--navy);">Rp 2,5jt</div>
                            <div style="font-size:0.72rem;color:var(--slate);">/hari</div>
                        </div>
                    </div>

                    <div class="coverage-item">
                        <div class="coverage-item__icon">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 5h10M3 8h7M3 11h5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
                        </div>
                        <div>
                            <h4>Rawat Jalan</h4>
                            <p>Konsultasi dokter umum dan spesialis hingga Rp 750 ribu/kunjungan, maks. 48 kunjungan/tahun. Termasuk biaya pemeriksaan penunjang dasar.</p>
                        </div>
                        <div style="margin-left:auto;text-align:right;flex-shrink:0;">
                            <div style="font-size:1rem;font-weight:700;color:var(--navy);">Rp 750rb</div>
                            <div style="font-size:0.72rem;color:var(--slate);">/kunjungan</div>
                        </div>
                    </div>

                    <div class="coverage-item">
                        <div class="coverage-item__icon">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M8 2l1.5 4.5H14l-3.5 2.5 1.5 4.5L8 11l-4 2.5 1.5-4.5L2 6.5h4.5z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/></svg>
                        </div>
                        <div>
                            <h4>Penyakit Kritis</h4>
                            <p>Santunan sekaligus untuk 36 penyakit kritis (termasuk kanker, serangan jantung, stroke) sebesar 50% dari uang pertanggungan utama saat diagnosis pertama.</p>
                        </div>
                        <div style="margin-left:auto;text-align:right;flex-shrink:0;">
                            <div style="font-size:1rem;font-weight:700;color:var(--navy);">50% UP</div>
                            <div style="font-size:0.72rem;color:var(--slate);">sekaligus</div>
                        </div>
                    </div>

                    <div class="coverage-item">
                        <div class="coverage-item__icon">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M8 3C5.24 3 3 5.24 3 8s2.24 5 5 5 5-2.24 5-5-2.24-5-5-5z" stroke="currentColor" stroke-width="1.3"/><path d="M6 8h2v2" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
                        </div>
                        <div>
                            <h4>Biaya Operasi</h4>
                            <p>Mencakup seluruh tindakan bedah termasuk biaya ahli anestesi, kamar operasi, dan alat medis. Maks. Rp 80 juta per tindakan.</p>
                        </div>
                        <div style="margin-left:auto;text-align:right;flex-shrink:0;">
                            <div style="font-size:1rem;font-weight:700;color:var(--navy);">Rp 80jt</div>
                            <div style="font-size:0.72rem;color:var(--slate);">/tindakan</div>
                        </div>
                    </div>

                    <div class="coverage-item">
                        <div class="coverage-item__icon">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 13l2-4 3 2 3-6 2 4" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                        <div>
                            <h4>Pemeriksaan Laboratorium</h4>
                            <p>Darah lengkap, urine, radiologi, CT-scan, dan MRI yang direkomendasikan dokter. Limit Rp 5 juta/tahun untuk pemeriksaan penunjang lanjutan.</p>
                        </div>
                        <div style="margin-left:auto;text-align:right;flex-shrink:0;">
                            <div style="font-size:1rem;font-weight:700;color:var(--navy);">Rp 5jt</div>
                            <div style="font-size:0.72rem;color:var(--slate);">/tahun</div>
                        </div>
                    </div>

                    <div class="coverage-item">
                        <div class="coverage-item__icon">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><rect x="2" y="4" width="12" height="9" rx="1" stroke="currentColor" stroke-width="1.3"/><path d="M5 4V3a1 1 0 012 0v1M9 4V3a1 1 0 012 0v1" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
                        </div>
                        <div>
                            <h4>Medical Check-Up Tahunan</h4>
                            <p>Pemeriksaan kesehatan rutin satu kali per tahun di rumah sakit rekanan tanpa biaya tambahan, mencakup paket pemeriksaan dasar standar.</p>
                        </div>
                        <div style="margin-left:auto;text-align:right;flex-shrink:0;">
                            <div style="font-size:1rem;font-weight:700;color:var(--navy);">Gratis</div>
                            <div style="font-size:0.72rem;color:var(--slate);">1x/tahun</div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Premi Estimasi --}}
            <div class="detail-section">
                <h2>Estimasi Premi Bulanan</h2>
                <p style="font-size:0.875rem;color:var(--text-muted);margin-bottom:24px;margin-top:-8px;">Pilih tier perlindungan yang sesuai dengan kebutuhan dan anggaran Anda.</p>
                <div class="premium-tiers">

                    <div class="premium-tier" onclick="selectTier(this, 'Rp 285.000')">
                        <div>
                            <div class="premium-tier__name">Tier Standar</div>
                            <div class="premium-tier__desc">Rawat inap Rp 150jt/tahun &bull; Rawat jalan 24 kunjungan</div>
                        </div>
                        <div>
                            <div class="premium-tier__price">Rp 285.000</div>
                            <div class="premium-tier__period">/bulan</div>
                        </div>
                    </div>

                    <div class="premium-tier selected" onclick="selectTier(this, 'Rp 420.000')">
                        <div>
                            <div class="premium-tier__name">Tier Enhanced <span class="badge badge-blue" style="margin-left:6px;font-size:0.65rem;">Terpopuler</span></div>
                            <div class="premium-tier__desc">Rawat inap Rp 250jt/tahun &bull; Rawat jalan 36 kunjungan</div>
                        </div>
                        <div>
                            <div class="premium-tier__price">Rp 420.000</div>
                            <div class="premium-tier__period">/bulan</div>
                        </div>
                    </div>

                    <div class="premium-tier" onclick="selectTier(this, 'Rp 615.000')">
                        <div>
                            <div class="premium-tier__name">Tier Premium</div>
                            <div class="premium-tier__desc">Rawat inap Rp 300jt/tahun &bull; Rawat jalan 48 kunjungan + gigi</div>
                        </div>
                        <div>
                            <div class="premium-tier__price">Rp 615.000</div>
                            <div class="premium-tier__period">/bulan</div>
                        </div>
                    </div>

                </div>

                <div style="margin-top:16px;padding:14px 18px;background:var(--off-white);border-radius:var(--radius-sm);font-size:0.825rem;color:var(--text-muted);">
                    Estimasi premi di atas berlaku untuk peserta berusia 25–35 tahun tanpa riwayat penyakit sebelumnya. Premi aktual dapat berbeda berdasarkan usia dan kondisi kesehatan.
                </div>
            </div>

        </div>

        {{-- SIDEBAR --}}
        <div class="detail-sidebar">

            <div class="sidebar-card">
                <div class="sidebar-card__header">
                    <h3>Medicova Shield Pro</h3>
                    <p>Enhanced — Paling Populer</p>
                </div>
                <div class="sidebar-card__body">
                    <div>
                        <div style="font-size:0.72rem;color:var(--slate);letter-spacing:0.05em;text-transform:uppercase;margin-bottom:6px;">Premi Bulanan</div>
                        <div class="sidebar-price">
                            <span class="sidebar-price__val" id="selectedPrice">Rp 420.000</span>
                            <span class="sidebar-price__period">/bulan</span>
                        </div>
                        <div style="font-size:0.78rem;color:var(--success);margin-top:4px;font-weight:500;">Hemat Rp 50.400/tahun jika bayar tahunan</div>
                    </div>

                    <hr class="divider">

                    <div class="sidebar-rows">
                        <div class="sidebar-row">
                            <span>Maks. Manfaat</span>
                            <span>Rp 250 juta/tahun</span>
                        </div>
                        <div class="sidebar-row">
                            <span>Rawat Jalan</span>
                            <span>36 kunjungan/tahun</span>
                        </div>
                        <div class="sidebar-row">
                            <span>RS Rekanan</span>
                            <span>1.247 RS</span>
                        </div>
                        <div class="sidebar-row">
                            <span>Masa Tunggu</span>
                            <span>30 hari</span>
                        </div>
                        <div class="sidebar-row">
                            <span>Cashless</span>
                            <span>Ya</span>
                        </div>
                        <div class="sidebar-row">
                            <span>Premi Refund</span>
                            <span>Tidak</span>
                        </div>
                    </div>

                    <div class="sidebar-cta">
                        <a href="#" class="btn btn-primary btn-lg">Pilih Plan Ini</a>
                        <a href="#" class="btn btn-ghost">Konsultasi dengan AI</a>
                    </div>

                    <p class="sidebar-note">Pendaftaran online dalam 5 menit. Polis terbit hari yang sama.</p>
                </div>
            </div>

            <div class="info-box">
                <h4>Butuh Bantuan Memilih?</h4>
                <p>Asisten AI Medicova dapat membantu Anda membandingkan plan dan menemukan yang paling sesuai dengan kondisi kesehatan dan anggaran Anda.</p>
                <a href="#" class="btn btn-outline btn-sm" style="margin-top:12px;">Tanya AI Sekarang</a>
            </div>

            <div class="sidebar-card">
                <div class="sidebar-card__body" style="padding:20px 24px;">
                    <h4 style="font-size:0.875rem;font-weight:600;color:var(--navy);margin-bottom:14px;">Tidak Ditanggung (Eksklusi)</h4>
                    <div style="display:flex;flex-direction:column;gap:8px;">
                        @foreach(['Kondisi bawaan lahir (kongenital)', 'Perawatan gigi (kecuali tier Premium)', 'Prosedur kosmetik & estetika', 'Cedera akibat olahraga ekstrem', 'Kehamilan & persalinan normal'] as $item)
                        <div style="display:flex;align-items:flex-start;gap:8px;font-size:0.82rem;color:var(--text-muted);">
                            <span style="color:#E11D48;font-size:0.9rem;line-height:1.4;flex-shrink:0;">&times;</span>
                            {{ $item }}
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
        {{-- /SIDEBAR --}}

    </div>
</div>

{{-- ============================================================
     CTA STRIP
     ============================================================ --}}
<div style="background:var(--navy);padding:56px 0;">
    <div class="container" style="display:flex;align-items:center;justify-content:space-between;gap:24px;flex-wrap:wrap;">
        <div>
            <h2 style="color:white;font-size:1.5rem;margin-bottom:6px;">Siap Mulai Perlindungan Anda?</h2>
            <p style="color:rgba(255,255,255,0.55);font-size:0.9rem;">Daftar online sekarang dan polis aktif dalam hitungan jam.</p>
        </div>
        <div style="display:flex;gap:12px;flex-wrap:wrap;">
            <a href="#" class="btn btn-primary btn-lg">Pilih Plan Ini</a>
            <a href="{{ route('insurance') }}" class="btn btn-ghost btn-lg" style="color:rgba(255,255,255,0.65);border-color:rgba(255,255,255,0.2);">Bandingkan Produk Lain</a>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function selectTier(el, price) {
    document.querySelectorAll('.premium-tier').forEach(function(t) {
        t.classList.remove('selected');
    });
    el.classList.add('selected');
    var priceEl = document.getElementById('selectedPrice');
    if (priceEl) priceEl.textContent = price;
}
</script>
@endpush