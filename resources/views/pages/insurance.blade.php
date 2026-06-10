@extends('layouts.app')

@section('title', 'Katalog Produk Asuransi')
@section('meta_description', 'Temukan semua produk asuransi kesehatan Medicova. Filter berdasarkan kategori, bandingkan manfaat, dan temukan plan terbaik untuk Anda.')

@section('content')

{{-- ============================================================
     PAGE HEADER
     ============================================================ --}}
<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="{{ route('landing') }}">Beranda</a>
            <span class="breadcrumb-sep">/</span>
            <span>Produk Asuransi</span>
        </div>
        <h1>Produk Asuransi</h1>
        <p>Temukan plan perlindungan yang sesuai dengan kebutuhan dan anggaran Anda.</p>
    </div>
</div>

{{-- ============================================================
     CATALOG BODY
     ============================================================ --}}
<div class="container">

    <!-- Controls -->
    <div class="catalog-controls">
        <!-- Search -->
        <div class="search-bar">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="7" cy="7" r="4.5" stroke="currentColor" stroke-width="1.3"/><path d="M10.5 10.5L13 13" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
            <input type="text" placeholder="Cari produk asuransi..." id="searchInput">
        </div>

        <!-- Filter Tabs -->
        <div class="filter-tabs" id="filterTabs">
            <button class="filter-tab active" data-filter="all">Semua</button>
            <button class="filter-tab" data-filter="kesehatan">Kesehatan</button>
            <button class="filter-tab" data-filter="kritis">Penyakit Kritis</button>
            <button class="filter-tab" data-filter="jiwa">Jiwa</button>
            <button class="filter-tab" data-filter="keluarga">Keluarga</button>
            <button class="filter-tab" data-filter="rawat-inap">Rawat Inap</button>
        </div>
    </div>

    <!-- Results Meta -->
    <div class="catalog-meta">
        <span>Menampilkan <strong id="resultCount">8</strong> produk</span>
        <span class="text-sm">Diurutkan berdasarkan: Paling Relevan</span>
    </div>

    <!-- Grid -->
    <div class="catalog-grid" id="catalogGrid">

        <!-- Card 1 -->
        <div class="plan-card" data-category="kesehatan" data-name="medicova basic care">
            <div class="plan-card__top">
                <div class="plan-card__meta">
                    <span class="plan-card__category">Kesehatan Dasar</span>
                    <span class="badge badge-slate">Populer</span>
                </div>
                <div class="plan-card__name">Medicova Basic Care</div>
                <div class="plan-card__desc">Perlindungan esensial untuk rawat inap dan gawat darurat. Ideal untuk individu usia 18–40 tahun.</div>
            </div>
            <div class="plan-card__body">
                <div class="plan-card__benefits">
                    <div class="plan-card__benefit">Rawat inap hingga Rp 100 juta/tahun</div>
                    <div class="plan-card__benefit">Biaya gawat darurat 100% ditanggung</div>
                    <div class="plan-card__benefit">1.200+ rumah sakit rekanan</div>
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

        <!-- Card 2 — Featured -->
        <div class="plan-card plan-card--featured" data-category="kesehatan" data-name="medicova shield pro">
            <div class="plan-card__top">
                <div class="plan-card__meta">
                    <span class="plan-card__category">Komprehensif</span>
                    <span class="badge badge-blue">Rekomendasi AI</span>
                </div>
                <div class="plan-card__name">Medicova Shield Pro</div>
                <div class="plan-card__desc">Cakupan menyeluruh termasuk rawat jalan, penyakit kritis, dan perawatan gigi untuk proteksi maksimal.</div>
            </div>
            <div class="plan-card__body">
                <div class="plan-card__benefits">
                    <div class="plan-card__benefit">Manfaat hingga Rp 300 juta/tahun</div>
                    <div class="plan-card__benefit">Rawat jalan & spesialis termasuk</div>
                    <div class="plan-card__benefit">Perlindungan 36 penyakit kritis</div>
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

        <!-- Card 3 -->
        <div class="plan-card" data-category="kritis" data-name="medicova critical guard">
            <div class="plan-card__top">
                <div class="plan-card__meta">
                    <span class="plan-card__category">Penyakit Kritis</span>
                    <span class="badge badge-green">Baru</span>
                </div>
                <div class="plan-card__name">Medicova Critical Guard</div>
                <div class="plan-card__desc">Perlindungan serius untuk 50+ kondisi penyakit kritis dengan santunan langsung setelah diagnosis.</div>
            </div>
            <div class="plan-card__body">
                <div class="plan-card__benefits">
                    <div class="plan-card__benefit">Manfaat sekaligus hingga Rp 500 juta</div>
                    <div class="plan-card__benefit">Mencakup 50 penyakit kritis</div>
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

        <!-- Card 4 -->
        <div class="plan-card" data-category="keluarga" data-name="medicova family shield">
            <div class="plan-card__top">
                <div class="plan-card__meta">
                    <span class="plan-card__category">Paket Keluarga</span>
                    <span class="badge badge-slate">Hemat 20%</span>
                </div>
                <div class="plan-card__name">Medicova Family Shield</div>
                <div class="plan-card__desc">Satu plan untuk seluruh keluarga. Lindungi pasangan dan anak-anak dengan harga yang lebih efisien.</div>
            </div>
            <div class="plan-card__body">
                <div class="plan-card__benefits">
                    <div class="plan-card__benefit">Mencakup suami, istri, & 3 anak</div>
                    <div class="plan-card__benefit">Manfaat Rp 200 juta/orang/tahun</div>
                    <div class="plan-card__benefit">Imunisasi anak termasuk</div>
                </div>
                <div class="plan-card__price">
                    <div class="plan-card__price-label">Mulai dari</div>
                    <span class="plan-card__price-val">Rp 245.000</span>
                    <span class="plan-card__price-period"> /orang/bulan</span>
                </div>
            </div>
            <div class="plan-card__foot">
                <a href="{{ route('insurance.detail', ['id' => 4]) }}" class="btn btn-outline">Lihat Detail</a>
            </div>
        </div>

        <!-- Card 5 -->
        <div class="plan-card" data-category="jiwa" data-name="medicova life protect">
            <div class="plan-card__top">
                <div class="plan-card__meta">
                    <span class="plan-card__category">Asuransi Jiwa</span>
                    <span class="badge badge-slate">Terjangkau</span>
                </div>
                <div class="plan-card__name">Medicova Life Protect</div>
                <div class="plan-card__desc">Perlindungan jiwa untuk memastikan keluarga terlindungi secara finansial jika terjadi risiko terburuk.</div>
            </div>
            <div class="plan-card__body">
                <div class="plan-card__benefits">
                    <div class="plan-card__benefit">Uang pertanggungan hingga Rp 1 miliar</div>
                    <div class="plan-card__benefit">Premi tetap 10 tahun pertama</div>
                    <div class="plan-card__benefit">Santunan kecelakaan ganda</div>
                </div>
                <div class="plan-card__price">
                    <div class="plan-card__price-label">Mulai dari</div>
                    <span class="plan-card__price-val">Rp 115.000</span>
                    <span class="plan-card__price-period"> /bulan</span>
                </div>
            </div>
            <div class="plan-card__foot">
                <a href="{{ route('insurance.detail', ['id' => 5]) }}" class="btn btn-outline">Lihat Detail</a>
            </div>
        </div>

        <!-- Card 6 -->
        <div class="plan-card" data-category="rawat-inap" data-name="medicova inpatient plus">
            <div class="plan-card__top">
                <div class="plan-card__meta">
                    <span class="plan-card__category">Rawat Inap</span>
                    <span class="badge badge-slate">Nilai Terbaik</span>
                </div>
                <div class="plan-card__name">Medicova Inpatient Plus</div>
                <div class="plan-card__desc">Khusus untuk kebutuhan rawat inap dengan santunan harian dan cakupan biaya kamar yang luas.</div>
            </div>
            <div class="plan-card__body">
                <div class="plan-card__benefits">
                    <div class="plan-card__benefit">Santunan rawat inap Rp 750 ribu/hari</div>
                    <div class="plan-card__benefit">ICU hingga Rp 1,5 juta/hari</div>
                    <div class="plan-card__benefit">Maks. 180 hari rawat inap/tahun</div>
                </div>
                <div class="plan-card__price">
                    <div class="plan-card__price-label">Mulai dari</div>
                    <span class="plan-card__price-val">Rp 95.000</span>
                    <span class="plan-card__price-period"> /bulan</span>
                </div>
            </div>
            <div class="plan-card__foot">
                <a href="{{ route('insurance.detail', ['id' => 6]) }}" class="btn btn-outline">Lihat Detail</a>
            </div>
        </div>

        <!-- Card 7 -->
        <div class="plan-card" data-category="kesehatan" data-name="medicova senior care">
            <div class="plan-card__top">
                <div class="plan-card__meta">
                    <span class="plan-card__category">Lansia</span>
                    <span class="badge badge-slate">Usia 50+</span>
                </div>
                <div class="plan-card__name">Medicova Senior Care</div>
                <div class="plan-card__desc">Dirancang untuk kebutuhan kesehatan usia 50 tahun ke atas dengan cakupan penyakit degeneratif.</div>
            </div>
            <div class="plan-card__body">
                <div class="plan-card__benefits">
                    <div class="plan-card__benefit">Cakupan penyakit degeneratif penuh</div>
                    <div class="plan-card__benefit">Fisioterapi & rehabilitasi termasuk</div>
                    <div class="plan-card__benefit">Home care hingga 30 kunjungan/tahun</div>
                </div>
                <div class="plan-card__price">
                    <div class="plan-card__price-label">Mulai dari</div>
                    <span class="plan-card__price-val">Rp 375.000</span>
                    <span class="plan-card__price-period"> /bulan</span>
                </div>
            </div>
            <div class="plan-card__foot">
                <a href="{{ route('insurance.detail', ['id' => 7]) }}" class="btn btn-outline">Lihat Detail</a>
            </div>
        </div>

        <!-- Card 8 -->
        <div class="plan-card" data-category="kritis" data-name="medicova cancer shield">
            <div class="plan-card__top">
                <div class="plan-card__meta">
                    <span class="plan-card__category">Kanker</span>
                    <span class="badge badge-blue">Spesialis</span>
                </div>
                <div class="plan-card__name">Medicova Cancer Shield</div>
                <div class="plan-card__desc">Perlindungan khusus kanker dengan manfaat diagnosis dini, kemoterapi, dan pendampingan pasca perawatan.</div>
            </div>
            <div class="plan-card__body">
                <div class="plan-card__benefits">
                    <div class="plan-card__benefit">Manfaat kanker hingga Rp 750 juta</div>
                    <div class="plan-card__benefit">Kemoterapi & radiasi termasuk</div>
                    <div class="plan-card__benefit">Santunan diagnosis dini kanker</div>
                </div>
                <div class="plan-card__price">
                    <div class="plan-card__price-label">Mulai dari</div>
                    <span class="plan-card__price-val">Rp 220.000</span>
                    <span class="plan-card__price-period"> /bulan</span>
                </div>
            </div>
            <div class="plan-card__foot">
                <a href="{{ route('insurance.detail', ['id' => 8]) }}" class="btn btn-outline">Lihat Detail</a>
            </div>
        </div>

    </div><!-- /#catalogGrid -->

    <!-- Empty State -->
    <div id="emptyState" style="display:none;text-align:center;padding:80px 0 120px;">
        <svg width="48" height="48" viewBox="0 0 48 48" fill="none" style="margin:0 auto 16px;"><circle cx="24" cy="24" r="18" stroke="#DDE4EF" stroke-width="2"/><path d="M17 24h14M24 17v14" stroke="#DDE4EF" stroke-width="2" stroke-linecap="round"/></svg>
        <h3 style="color:#64748B;font-size:1rem;margin-bottom:8px;">Produk tidak ditemukan</h3>
        <p style="color:#94A3B8;font-size:0.875rem;">Coba ubah kata kunci atau hapus filter yang dipilih.</p>
    </div>

</div>

@endsection

@push('scripts')
<script>
(function() {
    var searchInput  = document.getElementById('searchInput');
    var filterTabs   = document.querySelectorAll('.filter-tab');
    var cards        = document.querySelectorAll('#catalogGrid .plan-card');
    var resultCount  = document.getElementById('resultCount');
    var emptyState   = document.getElementById('emptyState');
    var activeFilter = 'all';

    function filterCards() {
        var keyword = searchInput.value.toLowerCase().trim();
        var visible = 0;
        cards.forEach(function(card) {
            var name     = (card.dataset.name     || '').toLowerCase();
            var category = (card.dataset.category || '').toLowerCase();
            var matchSearch  = !keyword || name.includes(keyword);
            var matchFilter  = activeFilter === 'all' || category === activeFilter;
            if (matchSearch && matchFilter) {
                card.style.display = '';
                visible++;
            } else {
                card.style.display = 'none';
            }
        });
        resultCount.textContent = visible;
        emptyState.style.display = visible === 0 ? 'block' : 'none';
    }

    searchInput.addEventListener('input', filterCards);

    filterTabs.forEach(function(tab) {
        tab.addEventListener('click', function() {
            filterTabs.forEach(function(t) { t.classList.remove('active'); });
            tab.classList.add('active');
            activeFilter = tab.dataset.filter;
            filterCards();
        });
    });
})();
</script>
@endpush