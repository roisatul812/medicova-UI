<footer class="footer">
    <div class="container">
        <div class="footer__grid">

            <!-- Brand Column -->
            <div class="footer__brand">
                <a href="{{ route('landing') }}" class="footer__brand-logo">
                    <div class="footer__brand-icon">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M4 8h8M8 4v8" stroke="white" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    Medicova
                </a>
                <p>Platform asuransi kesehatan berbasis AI yang membantu Anda menemukan proteksi terbaik dengan mudah dan transparan.</p>
                <div style="display:flex; gap:10px; margin-top:4px;">
                    <a href="#" style="display:flex;align-items:center;justify-content:center;width:32px;height:32px;background:rgba(255,255,255,0.08);border-radius:4px;color:rgba(255,255,255,0.5);font-size:0.75rem;font-weight:600;transition:0.18s ease;" onmouseover="this.style.background='rgba(255,255,255,0.15)'" onmouseout="this.style.background='rgba(255,255,255,0.08)'">in</a>
                    <a href="#" style="display:flex;align-items:center;justify-content:center;width:32px;height:32px;background:rgba(255,255,255,0.08);border-radius:4px;color:rgba(255,255,255,0.5);font-size:0.75rem;font-weight:600;transition:0.18s ease;" onmouseover="this.style.background='rgba(255,255,255,0.15)'" onmouseout="this.style.background='rgba(255,255,255,0.08)'">tw</a>
                    <a href="#" style="display:flex;align-items:center;justify-content:center;width:32px;height:32px;background:rgba(255,255,255,0.08);border-radius:4px;color:rgba(255,255,255,0.5);font-size:0.75rem;font-weight:600;transition:0.18s ease;" onmouseover="this.style.background='rgba(255,255,255,0.15)'" onmouseout="this.style.background='rgba(255,255,255,0.08)'">ig</a>
                </div>
            </div>

            <!-- Products -->
            <div class="footer__col">
                <h4>Produk</h4>
                <ul>
                    <li><a href="{{ route('insurance') }}">Asuransi Kesehatan</a></li>
                    <li><a href="{{ route('insurance') }}">Asuransi Jiwa</a></li>
                    <li><a href="{{ route('insurance') }}">Asuransi Kritis</a></li>
                    <li><a href="{{ route('insurance') }}">Asuransi Rawat Inap</a></li>
                    <li><a href="{{ route('insurance') }}">Paket Keluarga</a></li>
                </ul>
            </div>

            <!-- Company -->
            <div class="footer__col">
                <h4>Perusahaan</h4>
                <ul>
                    <li><a href="{{ route('landing') }}">Tentang Kami</a></li>
                    <li><a href="#">Karier</a></li>
                    <li><a href="{{ route('articles') }}">Blog</a></li>
                    <li><a href="#">Mitra Rumah Sakit</a></li>
                    <li><a href="#">Kontak</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="footer__col footer__contact">
                <h4>Hubungi Kami</h4>
                <p><strong>Layanan 24/7</strong></p>
                <p>0800-123-4567 (Gratis)</p>
                <p style="margin-top:14px;"><strong>Email</strong></p>
                <p>hello@medicova.id</p>
                <p style="margin-top:14px;"><strong>Kantor</strong></p>
                <p>Jl. Basuki Rahmat No. 88<br>Surabaya, Jawa Timur 60271</p>
            </div>

        </div>

        <div class="footer__bottom">
            <span>&copy; {{ date('Y') }} Medicova. Seluruh hak dilindungi undang-undang.</span>
            <span>
                <a href="#">Kebijakan Privasi</a>
                &nbsp;&middot;&nbsp;
                <a href="#">Syarat Layanan</a>
                &nbsp;&middot;&nbsp;
                <a href="#">OJK Terdaftar</a>
            </span>
        </div>
    </div>
</footer>