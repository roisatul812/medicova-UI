@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('meta_description', 'Lihat riwayat transaksi dan status klaim asuransi Anda.')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="{{ route('landing') }}">Beranda</a>
            <span class="breadcrumb-sep">/</span>
            <span>Riwayat Transaksi</span>
        </div>
        <h1>Riwayat Transaksi</h1>
        <p>Pantau status pembayaran premi dan pengajuan klaim Anda.</p>
    </div>
</div>

<section class="section--sm" style="background: var(--off-white);">
    <div class="container">

        <!-- Summary Cards -->
        <div class="txn-summary">
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon" style="background: var(--blue-light);">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><rect x="2" y="5" width="16" height="12" rx="2" stroke="#1B4FD8" stroke-width="1.5"/><path d="M2 9h16" stroke="#1B4FD8" stroke-width="1.5"/><path d="M6 13h2M10 13h4" stroke="#1B4FD8" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">Rp 2.100.000</p>
                    <p class="txn-summary-card__lbl">Total Premi Dibayar</p>
                </div>
            </div>
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon" style="background: #ECFDF5;">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M10 3v14M3 10h14" stroke="#10B981" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">Rp 4.750.000</p>
                    <p class="txn-summary-card__lbl">Total Klaim Disetujui</p>
                </div>
            </div>
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon" style="background: #FFF7ED;">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><circle cx="10" cy="10" r="7" stroke="#F59E0B" stroke-width="1.5"/><path d="M10 7v4M10 13v.5" stroke="#F59E0B" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">2 Klaim</p>
                    <p class="txn-summary-card__lbl">Sedang Diproses</p>
                </div>
            </div>
            <div class="txn-summary-card">
                <div class="txn-summary-card__icon" style="background: var(--off-white); border: 1px solid var(--border);">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><rect x="4" y="3" width="12" height="14" rx="2" stroke="#64748B" stroke-width="1.5"/><path d="M7 8h6M7 11h4" stroke="#64748B" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <p class="txn-summary-card__val">14 Transaksi</p>
                    <p class="txn-summary-card__lbl">Total Semua Waktu</p>
                </div>
            </div>
        </div>

        <!-- Filter & Search -->
        <div class="txn-controls">
            <div class="search-bar" style="max-width: 320px;">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="7" cy="7" r="4.5" stroke="currentColor" stroke-width="1.4"/><path d="M10.5 10.5l2.5 2.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                <input type="text" placeholder="Cari nomor klaim atau plan..." id="txnSearch" oninput="filterTable()">
            </div>
            <div class="filter-tabs" id="txnFilter">
                <button class="filter-tab active" onclick="setFilter('semua', this)">Semua</button>
                <button class="filter-tab" onclick="setFilter('premi', this)">Premi</button>
                <button class="filter-tab" onclick="setFilter('klaim', this)">Klaim</button>
            </div>
            <div style="margin-left: auto;">
                <button class="btn btn-ghost btn-sm">
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M2 4h12M4 8h8M6 12h4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                    Export
                </button>
            </div>
        </div>

        <!-- Table -->
        <div class="txn-table-wrap">
            <table class="txn-table" id="txnTable">
                <thead>
                    <tr>
                        <th>No. Referensi</th>
                        <th>Jenis</th>
                        <th>Produk / Keterangan</th>
                        <th>Tanggal</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <tr data-type="premi">
                        <td class="txn-ref">#TXN-2024-0614</td>
                        <td><span class="badge badge-blue">Premi</span></td>
                        <td>
                            <p class="txn-plan">MediShield Premium Family</p>
                            <p class="txn-plan-sub">Pembayaran premi bulan Juni 2024</p>
                        </td>
                        <td class="txn-date">14 Jun 2024</td>
                        <td class="txn-amount">Rp 350.000</td>
                        <td><span class="badge badge-green">Berhasil</span></td>
                        <td><a href="{{ route('transaction-history') }}" class="txn-view-btn">Lihat Detail</a></td>
                    </tr>
                    <tr data-type="klaim">
                        <td class="txn-ref">#KLM-2024-0589</td>
                        <td><span class="badge badge-navy">Klaim</span></td>
                        <td>
                            <p class="txn-plan">Rawat Inap — RS Hermina Surabaya</p>
                            <p class="txn-plan-sub">Appendicitis, 3 hari rawat inap</p>
                        </td>
                        <td class="txn-date">02 Jun 2024</td>
                        <td class="txn-amount">Rp 2.750.000</td>
                        <td><span class="txn-badge-pending">Diproses</span></td>
                        <td><a href="{{ route('transaction-history') }}" class="txn-view-btn">Lihat Detail</a></td>
                    </tr>
                    <tr data-type="premi">
                        <td class="txn-ref">#TXN-2024-0521</td>
                        <td><span class="badge badge-blue">Premi</span></td>
                        <td>
                            <p class="txn-plan">MediShield Premium Family</p>
                            <p class="txn-plan-sub">Pembayaran premi bulan Mei 2024</p>
                        </td>
                        <td class="txn-date">14 Mei 2024</td>
                        <td class="txn-amount">Rp 350.000</td>
                        <td><span class="badge badge-green">Berhasil</span></td>
                        <td><a href="{{ route('transaction-history') }}" class="txn-view-btn">Lihat Detail</a></td>
                    </tr>
                    <tr data-type="klaim">
                        <td class="txn-ref">#KLM-2024-0412</td>
                        <td><span class="badge badge-navy">Klaim</span></td>
                        <td>
                            <p class="txn-plan">Rawat Jalan — Klinik Sehat Bersama</p>
                            <p class="txn-plan-sub">Konsultasi umum + resep</p>
                        </td>
                        <td class="txn-date">18 Apr 2024</td>
                        <td class="txn-amount">Rp 450.000</td>
                        <td><span class="badge badge-green">Disetujui</span></td>
                        <td><a href="{{ route('transaction-history') }}" class="txn-view-btn">Lihat Detail</a></td>
                    </tr>
                    <tr data-type="klaim">
                        <td class="txn-ref">#KLM-2024-0388</td>
                        <td><span class="badge badge-navy">Klaim</span></td>
                        <td>
                            <p class="txn-plan">Perawatan Gigi — RS Gigi Sehat</p>
                            <p class="txn-plan-sub">Scaling dan tambal gigi</p>
                        </td>
                        <td class="txn-date">05 Apr 2024</td>
                        <td class="txn-amount">Rp 1.200.000</td>
                        <td><span class="txn-badge-pending">Diproses</span></td>
                        <td><a href="{{ route('transaction-history') }}" class="txn-view-btn">Lihat Detail</a></td>
                    </tr>
                    <tr data-type="premi">
                        <td class="txn-ref">#TXN-2024-0414</td>
                        <td><span class="badge badge-blue">Premi</span></td>
                        <td>
                            <p class="txn-plan">MediShield Premium Family</p>
                            <p class="txn-plan-sub">Pembayaran premi bulan April 2024</p>
                        </td>
                        <td class="txn-date">14 Apr 2024</td>
                        <td class="txn-amount">Rp 350.000</td>
                        <td><span class="badge badge-green">Berhasil</span></td>
                        <td><a href="{{ route('transaction-history') }}" class="txn-view-btn">Lihat Detail</a></td>
                    </tr>
                    <tr data-type="klaim">
                        <td class="txn-ref">#KLM-2024-0201</td>
                        <td><span class="badge badge-navy">Klaim</span></td>
                        <td>
                            <p class="txn-plan">Rawat Inap — RS Siloam Surabaya</p>
                            <p class="txn-plan-sub">Thypoid, 2 hari rawat inap</p>
                        </td>
                        <td class="txn-date">11 Feb 2024</td>
                        <td class="txn-amount">Rp 1.800.000</td>
                        <td><span class="txn-badge-rejected">Ditolak</span></td>
                        <td><a href="{{ route('transaction-history') }}" class="txn-view-btn">Lihat Detail</a></td>
                    </tr>
                    <tr data-type="premi">
                        <td class="txn-ref">#TXN-2024-0115</td>
                        <td><span class="badge badge-blue">Premi</span></td>
                        <td>
                            <p class="txn-plan">MediShield Premium Family</p>
                            <p class="txn-plan-sub">Pembayaran premi bulan Januari 2024</p>
                        </td>
                        <td class="txn-date">14 Jan 2024</td>
                        <td class="txn-amount">Rp 350.000</td>
                        <td><span class="badge badge-green">Berhasil</span></td>
                        <td><a href="{{ route('transaction-history') }}" class="txn-view-btn">Lihat Detail</a></td>
                    </tr>
                </tbody>
            </table>

            <!-- Empty state -->
            <div class="txn-empty" id="txnEmpty" style="display:none;">
                <svg width="40" height="40" viewBox="0 0 40 40" fill="none"><rect x="6" y="8" width="28" height="24" rx="3" stroke="#CBD5E1" stroke-width="1.5"/><path d="M13 16h14M13 21h8" stroke="#CBD5E1" stroke-width="1.5" stroke-linecap="round"/></svg>
                <p>Tidak ada transaksi ditemukan.</p>
            </div>
        </div>

        <!-- Pagination -->
        <div class="txn-pagination">
            <span class="txn-pagination__info">Menampilkan 8 dari 14 transaksi</span>
            <div class="txn-pagination__pages">
                <button class="txn-page-btn txn-page-btn--active">1</button>
                <button class="txn-page-btn">2</button>
                <button class="txn-page-btn">
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M5 3l4 4-4 4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                </button>
            </div>
        </div>

    </div>
</section>

@endsection

@push('scripts')
<script>
function setFilter(type, btn) {
    document.querySelectorAll('#txnFilter .filter-tab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    filterTable();
}

function filterTable() {
    const search = document.getElementById('txnSearch').value.toLowerCase();
    const activeFilter = document.querySelector('#txnFilter .filter-tab.active').textContent.toLowerCase();
    const rows = document.querySelectorAll('#txnTable tbody tr');
    let visible = 0;

    rows.forEach(function(row) {
        const type = row.dataset.type;
        const text = row.textContent.toLowerCase();
        const matchesFilter = activeFilter === 'semua' || type === activeFilter;
        const matchesSearch = !search || text.includes(search);
        if (matchesFilter && matchesSearch) {
            row.style.display = '';
            visible++;
        } else {
            row.style.display = 'none';
        }
    });

    document.getElementById('txnEmpty').style.display = visible === 0 ? 'flex' : 'none';
}
</script>
@endpush