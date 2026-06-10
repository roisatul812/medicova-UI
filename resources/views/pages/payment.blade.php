@extends('layouts.app')

@section('title', 'Pembayaran')
@section('meta_description', 'Selesaikan pembayaran premi asuransi Medicova Anda.')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="{{ route('landing') }}">Beranda</a>
            <span class="breadcrumb-sep">/</span>
            <a href="{{ route('cart') }}">Keranjang</a>
            <span class="breadcrumb-sep">/</span>
            <span>Pembayaran</span>
        </div>
        <h1>Pembayaran</h1>
        <p>Selesaikan pembayaran untuk mengaktifkan polis asuransi Anda.</p>
    </div>
</div>

<section class="section--sm" style="background: var(--off-white);">
    <div class="container">

        <!-- Steps -->
        <div class="checkout-steps">
            <div class="checkout-step checkout-step--done">
                <div class="checkout-step__num">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none"><path d="M2 6l3 3 5-5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
                <span>Tinjau Paket</span>
            </div>
            <div class="checkout-step__line checkout-step__line--done"></div>
            <div class="checkout-step checkout-step--active">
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

            <!-- Form area -->
            <div class="cart-main">

                <!-- Metode Pembayaran -->
                <div class="cart-section">
                    <div class="cart-section__head">
                        <h2>Metode Pembayaran</h2>
                    </div>

                    <div class="pay-method-grid" id="payMethods">
                        <label class="pay-method pay-method--selected" data-method="card">
                            <input type="radio" name="pay_method" value="card" checked>
                            <div class="pay-method__icon">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><rect x="2" y="5" width="16" height="12" rx="2" stroke="currentColor" stroke-width="1.4"/><path d="M2 9h16" stroke="currentColor" stroke-width="1.4"/><path d="M5 13h3M14 13h1" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                            </div>
                            <span>Kartu Kredit/Debit</span>
                        </label>
                        <label class="pay-method" data-method="transfer">
                            <input type="radio" name="pay_method" value="transfer">
                            <div class="pay-method__icon">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M3 10h14M10 3l7 7-7 7" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </div>
                            <span>Transfer Bank</span>
                        </label>
                        <label class="pay-method" data-method="ewallet">
                            <input type="radio" name="pay_method" value="ewallet">
                            <div class="pay-method__icon">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><rect x="3" y="5" width="14" height="10" rx="2" stroke="currentColor" stroke-width="1.4"/><circle cx="14" cy="10" r="1.5" fill="currentColor"/></svg>
                            </div>
                            <span>E-Wallet</span>
                        </label>
                        <label class="pay-method" data-method="qris">
                            <input type="radio" name="pay_method" value="qris">
                            <div class="pay-method__icon">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><rect x="3" y="3" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.4"/><rect x="11" y="3" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.4"/><rect x="3" y="11" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.4"/><path d="M11 11h2v2h-2zM15 11v2M13 15h4M15 13h2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                            </div>
                            <span>QRIS</span>
                        </label>
                    </div>

                    <!-- Card form -->
                    <div class="pay-form-panel" id="panel-card">
                        <div class="pay-form-grid">
                            <div class="pay-field pay-field--full">
                                <label class="pay-field__label">Nama Pemegang Kartu</label>
                                <input type="text" class="pay-field__input" placeholder="Sesuai nama di kartu" value="Andi Wirawan">
                            </div>
                            <div class="pay-field pay-field--full">
                                <label class="pay-field__label">Nomor Kartu</label>
                                <div class="pay-card-input-wrap">
                                    <input type="text" class="pay-field__input" placeholder="0000 0000 0000 0000" maxlength="19" id="cardNumber" oninput="formatCard(this)">
                                    <div class="pay-card-brands">
                                        <span class="pay-card-brand">Visa</span>
                                        <span class="pay-card-brand">MC</span>
                                    </div>
                                </div>
                            </div>
                            <div class="pay-field">
                                <label class="pay-field__label">Tanggal Kedaluwarsa</label>
                                <input type="text" class="pay-field__input" placeholder="MM / YY" maxlength="7" id="cardExpiry" oninput="formatExpiry(this)">
                            </div>
                            <div class="pay-field">
                                <label class="pay-field__label">CVV / CVC</label>
                                <input type="password" class="pay-field__input" placeholder="3 digit" maxlength="3">
                            </div>
                        </div>
                        <div class="pay-secure-note">
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><rect x="3" y="6" width="8" height="6" rx="1" stroke="#10B981" stroke-width="1.2"/><path d="M5 6V4a2 2 0 014 0v2" stroke="#10B981" stroke-width="1.2"/></svg>
                            Transaksi diproses dengan enkripsi SSL 256-bit. Data kartu Anda aman.
                        </div>
                    </div>

                    <!-- Transfer panel -->
                    <div class="pay-form-panel" id="panel-transfer" style="display:none;">
                        <p class="pay-panel-intro">Pilih bank tujuan transfer:</p>
                        <div class="pay-bank-list">
                            <label class="pay-bank-opt">
                                <input type="radio" name="bank" value="bca" checked>
                                <span class="pay-bank-opt__name">BCA</span>
                                <span class="pay-bank-opt__num">123-456-7890</span>
                                <span class="pay-bank-opt__holder">PT Medicova Indonesia</span>
                            </label>
                            <label class="pay-bank-opt">
                                <input type="radio" name="bank" value="bni">
                                <span class="pay-bank-opt__name">BNI</span>
                                <span class="pay-bank-opt__num">987-654-3210</span>
                                <span class="pay-bank-opt__holder">PT Medicova Indonesia</span>
                            </label>
                            <label class="pay-bank-opt">
                                <input type="radio" name="bank" value="mandiri">
                                <span class="pay-bank-opt__name">Mandiri</span>
                                <span class="pay-bank-opt__num">156-000-4520-889</span>
                                <span class="pay-bank-opt__holder">PT Medicova Indonesia</span>
                            </label>
                        </div>
                        <div class="info-box" style="margin-top:16px;">
                            <h4>Cara bayar via transfer</h4>
                            <p>Transfer sesuai nominal total ke rekening di atas. Konfirmasi pembayaran otomatis dalam 1-2 jam kerja setelah dana diterima.</p>
                        </div>
                    </div>

                    <!-- E-Wallet panel -->
                    <div class="pay-form-panel" id="panel-ewallet" style="display:none;">
                        <p class="pay-panel-intro">Pilih platform e-wallet:</p>
                        <div class="pay-ewallet-grid">
                            <label class="pay-ewallet-opt pay-ewallet-opt--selected">
                                <input type="radio" name="ewallet" value="gopay" checked>
                                <span>GoPay</span>
                            </label>
                            <label class="pay-ewallet-opt">
                                <input type="radio" name="ewallet" value="ovo">
                                <span>OVO</span>
                            </label>
                            <label class="pay-ewallet-opt">
                                <input type="radio" name="ewallet" value="dana">
                                <span>DANA</span>
                            </label>
                            <label class="pay-ewallet-opt">
                                <input type="radio" name="ewallet" value="shopeepay">
                                <span>ShopeePay</span>
                            </label>
                        </div>
                        <div class="pay-field" style="margin-top: 16px;">
                            <label class="pay-field__label">Nomor Telepon Terdaftar</label>
                            <input type="tel" class="pay-field__input" placeholder="08xxxxxxxxxx">
                        </div>
                    </div>

                    <!-- QRIS panel -->
                    <div class="pay-form-panel" id="panel-qris" style="display:none;">
                        <div class="pay-qris-area">
                            <div class="pay-qris-placeholder">
                                <svg width="80" height="80" viewBox="0 0 80 80" fill="none">
                                    <rect x="8" y="8" width="24" height="24" rx="2" stroke="#CBD5E1" stroke-width="2"/>
                                    <rect x="48" y="8" width="24" height="24" rx="2" stroke="#CBD5E1" stroke-width="2"/>
                                    <rect x="8" y="48" width="24" height="24" rx="2" stroke="#CBD5E1" stroke-width="2"/>
                                    <rect x="14" y="14" width="12" height="12" rx="1" fill="#CBD5E1"/>
                                    <rect x="54" y="14" width="12" height="12" rx="1" fill="#CBD5E1"/>
                                    <rect x="14" y="54" width="12" height="12" rx="1" fill="#CBD5E1"/>
                                    <path d="M48 48h8v8h-8zM60 48h12M60 56v12M48 60h8M48 68h16M64 60h8" stroke="#CBD5E1" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                                <p class="pay-qris-label">Kode QR akan muncul di sini</p>
                            </div>
                            <p class="pay-qris-note">Scan menggunakan aplikasi apapun yang mendukung QRIS. Berlaku 15 menit setelah dibuat.</p>
                        </div>
                    </div>
                </div>

                <!-- Data Kontak -->
                <div class="cart-section">
                    <div class="cart-section__head">
                        <h2>Informasi Kontak</h2>
                    </div>
                    <div class="pay-form-grid">
                        <div class="pay-field">
                            <label class="pay-field__label">Nama Lengkap</label>
                            <input type="text" class="pay-field__input" value="Andi Wirawan">
                        </div>
                        <div class="pay-field">
                            <label class="pay-field__label">Nomor Telepon</label>
                            <input type="tel" class="pay-field__input" placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="pay-field pay-field--full">
                            <label class="pay-field__label">Alamat Email</label>
                            <input type="email" class="pay-field__input" placeholder="email@contoh.com">
                            <p class="pay-field__hint">Bukti pembayaran dan polis digital akan dikirim ke email ini.</p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Sidebar -->
            <div class="cart-sidebar">
                <div class="sidebar-card">
                    <div class="sidebar-card__header">
                        <h3>Ringkasan Transaksi</h3>
                        <p>MediShield Premium &mdash; Bulanan</p>
                    </div>
                    <div class="sidebar-card__body">
                        <div class="sidebar-rows">
                            <div class="sidebar-row">
                                <span>MediShield Premium</span>
                                <span>Rp 350.000</span>
                            </div>
                            <div class="sidebar-row">
                                <span>Biaya admin</span>
                                <span>Rp 15.000</span>
                            </div>
                            <div class="sidebar-row">
                                <span>Pajak (10%)</span>
                                <span>Rp 35.000</span>
                            </div>
                        </div>
                        <div class="cart-total-row">
                            <span>Total</span>
                            <span>Rp 400.000</span>
                        </div>

                        <div class="sidebar-cta">
                            <button class="btn btn-primary btn-lg" onclick="confirmPayment()" style="width:100%; justify-content:center;">
                                Konfirmasi Pembayaran
                            </button>
                        </div>

                        <p class="sidebar-note">
                            Dengan klik konfirmasi, Anda menyetujui
                            <a href="{{ route('landing') }}" style="color: var(--royal);">Syarat &amp; Ketentuan</a>
                            dan
                            <a href="{{ route('landing') }}" style="color: var(--royal);">Kebijakan Privasi</a>
                            Medicova.
                        </p>
                    </div>
                </div>

                <div class="pay-trust-badges">
                    <div class="pay-trust-badge">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M8 2l2 4h4l-3 3 1 4-4-2-4 2 1-4L2 6h4z" stroke="#10B981" stroke-width="1.2" stroke-linejoin="round"/></svg>
                        <span>Terdaftar OJK</span>
                    </div>
                    <div class="pay-trust-badge">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><rect x="4" y="7" width="8" height="7" rx="1" stroke="#10B981" stroke-width="1.2"/><path d="M6 7V5a2 2 0 014 0v2" stroke="#10B981" stroke-width="1.2"/></svg>
                        <span>Enkripsi SSL 256-bit</span>
                    </div>
                    <div class="pay-trust-badge">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M8 2C5 2 3 4.5 3 6.5c0 3.5 5 8 5 8s5-4.5 5-8C13 4.5 11 2 8 2z" stroke="#10B981" stroke-width="1.2"/></svg>
                        <span>Data terlindungi</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Confirmation Modal -->
<div class="pay-modal-overlay" id="payModal" style="display:none;">
    <div class="pay-modal">
        <div class="pay-modal__icon">
            <svg width="32" height="32" viewBox="0 0 32 32" fill="none"><circle cx="16" cy="16" r="14" stroke="#10B981" stroke-width="1.5"/><path d="M10 16l4 4 8-8" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <h3>Pembayaran Berhasil!</h3>
        <p>Polis Anda sedang diproses dan akan aktif dalam 1x24 jam. Bukti pembayaran telah dikirim ke email Anda.</p>
        <div class="pay-modal__ref">No. Referensi: <strong>#TXN-2024-0701</strong></div>
        <div style="display:flex; gap:10px; margin-top: 20px;">
            <a href="{{ route('landing') }}" class="btn btn-ghost" style="flex:1; justify-content:center;">Kembali ke Beranda</a>
            <button class="btn btn-primary" style="flex:1; justify-content:center;" onclick="closeModal()">Unduh Bukti</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Method switching
document.querySelectorAll('.pay-method input[type="radio"]').forEach(function(radio) {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.pay-method').forEach(m => m.classList.remove('pay-method--selected'));
        this.closest('.pay-method').classList.add('pay-method--selected');

        // Hide all panels
        document.querySelectorAll('.pay-form-panel').forEach(p => p.style.display = 'none');
        document.getElementById('panel-' + this.value).style.display = 'block';
    });
});

function formatCard(el) {
    let val = el.value.replace(/\D/g, '').substring(0, 16);
    el.value = val.replace(/(.{4})/g, '$1 ').trim();
}

function formatExpiry(el) {
    let val = el.value.replace(/\D/g, '').substring(0, 4);
    if (val.length >= 3) val = val.substring(0,2) + ' / ' + val.substring(2);
    el.value = val;
}

function confirmPayment() {
    document.getElementById('payModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('payModal').style.display = 'none';
}
</script>
@endpush