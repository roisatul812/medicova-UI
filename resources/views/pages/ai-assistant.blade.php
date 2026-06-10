@extends('layouts.app')

@section('title', 'AI Assistant')
@section('meta_description', 'Tanyakan apa saja tentang asuransi kesehatan kepada asisten AI kami.')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="{{ route('landing') }}">Beranda</a>
            <span class="breadcrumb-sep">/</span>
            <span>AI Assistant</span>
        </div>
        <h1>AI Health Assistant</h1>
        <p>Tanyakan apa saja tentang perlindungan kesehatan, klaim, atau produk asuransi kami.</p>
    </div>
</div>

<section class="section--sm" style="background: var(--off-white); min-height: calc(100vh - 200px);">
    <div class="container">
        <div class="ai-assistant-layout">

            <!-- Sidebar: Suggested + History -->
            <aside class="ai-sidebar">
                <div class="ai-sidebar__block">
                    <p class="ai-sidebar__label">Pertanyaan Populer</p>
                    <div class="ai-suggested-list">
                        <button class="ai-suggested-btn" onclick="insertQuestion(this)">
                            Apa perbedaan plan Basic dan Premium?
                        </button>
                        <button class="ai-suggested-btn" onclick="insertQuestion(this)">
                            Bagaimana cara mengajukan klaim rawat inap?
                        </button>
                        <button class="ai-suggested-btn" onclick="insertQuestion(this)">
                            Apakah penyakit bawaan ditanggung?
                        </button>
                        <button class="ai-suggested-btn" onclick="insertQuestion(this)">
                            Berapa lama proses persetujuan klaim?
                        </button>
                        <button class="ai-suggested-btn" onclick="insertQuestion(this)">
                            Apakah ada jaringan rumah sakit rekanan?
                        </button>
                        <button class="ai-suggested-btn" onclick="insertQuestion(this)">
                            Cara menambah anggota keluarga ke polis saya?
                        </button>
                    </div>
                </div>

                <div class="ai-sidebar__block">
                    <p class="ai-sidebar__label">Riwayat Percakapan</p>
                    <div class="ai-history-list">
                        <a href="{{ route('ai-assistant') }}" class="ai-history-item">
                            <span class="ai-history-item__title">Pertanyaan soal klaim gigi</span>
                            <span class="ai-history-item__time">2 hari lalu</span>
                        </a>
                        <a href="{{ route('ai-assistant') }}" class="ai-history-item">
                            <span class="ai-history-item__title">Perbandingan plan keluarga</span>
                            <span class="ai-history-item__time">5 hari lalu</span>
                        </a>
                        <a href="{{ route('ai-assistant') }}" class="ai-history-item">
                            <span class="ai-history-item__title">Cara upgrade plan asuransi</span>
                            <span class="ai-history-item__time">1 minggu lalu</span>
                        </a>
                    </div>
                </div>
            </aside>

            <!-- Main Chat -->
            <div class="ai-chat-container">
                <div class="ai-chat-header">
                    <div class="ai-chat-header__info">
                        <div class="ai-chat-header__avatar">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M8 2a2 2 0 100 4 2 2 0 000-4zM4 9a4 4 0 018 0v1H4V9z" fill="currentColor"/></svg>
                        </div>
                        <div>
                            <p class="ai-chat-header__name">Medico AI</p>
                            <p class="ai-chat-header__status">
                                <span class="status-dot"></span>
                                Aktif sekarang
                            </p>
                        </div>
                    </div>
                    <div class="ai-chat-header__actions">
                        <button class="btn btn-ghost btn-sm" onclick="clearChat()">
                            <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M3 3l10 10M13 3L3 13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                            Hapus Percakapan
                        </button>
                    </div>
                </div>

                <div class="ai-chat-body" id="chatBody">
                    <!-- System message -->
                    <div class="ai-chat-date-sep">
                        <span>Hari ini</span>
                    </div>

                    <!-- Bot greeting -->
                    <div class="ai-chat-msg ai-chat-msg--bot">
                        <div class="ai-chat-msg__avatar ai-chat-msg__avatar--bot">M</div>
                        <div class="ai-chat-msg__content">
                            <div class="ai-chat-msg__bubble">
                                <p>Halo! Saya <strong>Medico AI</strong>, asisten kesehatan virtual Medicova. Saya siap membantu Anda memahami produk asuransi, proses klaim, hingga rekomendasi perlindungan yang sesuai kebutuhan.</p>
                                <p style="margin-top: 8px;">Ada yang bisa saya bantu hari ini?</p>
                            </div>
                            <span class="ai-chat-msg__time">09.00</span>
                        </div>
                    </div>

                    <!-- User message -->
                    <div class="ai-chat-msg ai-chat-msg--user">
                        <div class="ai-chat-msg__avatar ai-chat-msg__avatar--user">A</div>
                        <div class="ai-chat-msg__content">
                            <div class="ai-chat-msg__bubble">
                                Apa perbedaan plan Basic dan Premium?
                            </div>
                            <span class="ai-chat-msg__time">09.01</span>
                        </div>
                    </div>

                    <!-- Bot reply -->
                    <div class="ai-chat-msg ai-chat-msg--bot">
                        <div class="ai-chat-msg__avatar ai-chat-msg__avatar--bot">M</div>
                        <div class="ai-chat-msg__content">
                            <div class="ai-chat-msg__bubble">
                                <p>Berikut perbandingan singkat antara kedua plan:</p>
                                <div class="ai-compare-table">
                                    <div class="ai-compare-row ai-compare-row--head">
                                        <span>Fitur</span>
                                        <span>Basic</span>
                                        <span>Premium</span>
                                    </div>
                                    <div class="ai-compare-row">
                                        <span>Rawat Inap</span>
                                        <span>Rp 200 rb/hari</span>
                                        <span>Rp 500 rb/hari</span>
                                    </div>
                                    <div class="ai-compare-row">
                                        <span>Rawat Jalan</span>
                                        <span>Tidak</span>
                                        <span>Ya</span>
                                    </div>
                                    <div class="ai-compare-row">
                                        <span>Gigi &amp; Mata</span>
                                        <span>Tidak</span>
                                        <span>Ya</span>
                                    </div>
                                    <div class="ai-compare-row">
                                        <span>Premi/bulan</span>
                                        <span>Rp 150 rb</span>
                                        <span>Rp 350 rb</span>
                                    </div>
                                </div>
                                <p style="margin-top: 10px;">Jika Anda membutuhkan perlindungan menyeluruh termasuk rawat jalan dan gigi, <strong>Plan Premium</strong> adalah pilihan yang lebih tepat.</p>
                            </div>
                            <span class="ai-chat-msg__time">09.01</span>
                        </div>
                    </div>

                    <!-- User -->
                    <div class="ai-chat-msg ai-chat-msg--user">
                        <div class="ai-chat-msg__avatar ai-chat-msg__avatar--user">A</div>
                        <div class="ai-chat-msg__content">
                            <div class="ai-chat-msg__bubble">
                                Apakah ada limit maksimal klaim per tahun?
                            </div>
                            <span class="ai-chat-msg__time">09.03</span>
                        </div>
                    </div>

                    <!-- Bot -->
                    <div class="ai-chat-msg ai-chat-msg--bot">
                        <div class="ai-chat-msg__avatar ai-chat-msg__avatar--bot">M</div>
                        <div class="ai-chat-msg__content">
                            <div class="ai-chat-msg__bubble">
                                <p>Ya, setiap plan memiliki batas manfaat tahunan:</p>
                                <ul class="ai-list">
                                    <li><strong>Basic:</strong> Maks. Rp 50 juta/tahun</li>
                                    <li><strong>Standard:</strong> Maks. Rp 150 juta/tahun</li>
                                    <li><strong>Premium:</strong> Maks. Rp 500 juta/tahun</li>
                                    <li><strong>Elite:</strong> Tanpa batas (unlimited)</li>
                                </ul>
                                <p style="margin-top: 8px;">Apakah Anda ingin tahu lebih lanjut tentang salah satu plan tersebut?</p>
                            </div>
                            <span class="ai-chat-msg__time">09.03</span>
                        </div>
                    </div>

                    <!-- Typing indicator (hidden by default) -->
                    <div class="ai-typing" id="typingIndicator" style="display:none;">
                        <div class="ai-chat-msg__avatar ai-chat-msg__avatar--bot">M</div>
                        <div class="ai-typing__dots">
                            <span></span><span></span><span></span>
                        </div>
                    </div>
                </div>

                <!-- Suggested quick replies -->
                <div class="ai-quick-replies" id="quickReplies">
                    <button class="ai-quick-btn" onclick="sendQuick(this)">Lihat produk asuransi</button>
                    <button class="ai-quick-btn" onclick="sendQuick(this)">Cara klaim online</button>
                    <button class="ai-quick-btn" onclick="sendQuick(this)">Hubungi agen</button>
                </div>

                <!-- Input -->
                <div class="ai-chat-input-bar">
                    <div class="ai-chat-input-wrap">
                        <input
                            type="text"
                            id="chatInput"
                            class="ai-chat-input"
                            placeholder="Ketik pertanyaan Anda..."
                            autocomplete="off"
                            onkeydown="if(event.key==='Enter') sendMessage()"
                        >
                        <button class="ai-chat-send" id="sendBtn" onclick="sendMessage()">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M14 2L2 7l5 2 2 5 5-12z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
                        </button>
                    </div>
                    <p class="ai-chat-disclaimer">Medico AI hanya memberikan informasi umum. Untuk keperluan medis darurat, segera hubungi tenaga kesehatan profesional.</p>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
const dummyReplies = [
    "Baik, pertanyaan yang bagus! Berdasarkan informasi yang tersedia, manfaat tersebut sudah termasuk dalam paket yang Anda tanyakan. Apakah ada hal lain yang ingin Anda ketahui?",
    "Tentu! Untuk proses tersebut, Anda perlu menyiapkan dokumen: kartu identitas, kartu polis, dan bukti tagihan rumah sakit. Proses verifikasi memakan waktu 3-5 hari kerja.",
    "Jaringan rumah sakit rekanan Medicova mencakup lebih dari 1.200 fasilitas kesehatan di seluruh Indonesia, termasuk RS swasta dan puskesmas tingkat pertama.",
    "Penyakit bawaan (pre-existing condition) umumnya memiliki masa tunggu 12 bulan sejak tanggal polis aktif sebelum dapat diklaim. Silakan cek detail polis Anda untuk ketentuan lengkap.",
    "Untuk informasi lebih lanjut atau kebutuhan khusus, Anda bisa menghubungi tim agen kami di nomor 021-5000-1234 atau melalui live chat di aplikasi Medicova."
];

let replyIndex = 0;

function scrollToBottom() {
    const body = document.getElementById('chatBody');
    body.scrollTop = body.scrollHeight;
}

function insertQuestion(btn) {
    document.getElementById('chatInput').value = btn.textContent.trim();
    document.getElementById('chatInput').focus();
}

function sendQuick(btn) {
    document.getElementById('chatInput').value = btn.textContent.trim();
    sendMessage();
}

function sendMessage() {
    const input = document.getElementById('chatInput');
    const text = input.value.trim();
    if (!text) return;

    const chatBody = document.getElementById('chatBody');
    const quickReplies = document.getElementById('quickReplies');
    quickReplies.style.display = 'none';

    // Append user message
    const now = new Date();
    const time = now.getHours().toString().padStart(2,'0') + '.' + now.getMinutes().toString().padStart(2,'0');

    const userMsg = document.createElement('div');
    userMsg.className = 'ai-chat-msg ai-chat-msg--user';
    userMsg.innerHTML = `
        <div class="ai-chat-msg__avatar ai-chat-msg__avatar--user">A</div>
        <div class="ai-chat-msg__content">
            <div class="ai-chat-msg__bubble">${text}</div>
            <span class="ai-chat-msg__time">${time}</span>
        </div>
    `;
    chatBody.insertBefore(userMsg, document.getElementById('typingIndicator'));
    input.value = '';
    scrollToBottom();

    // Show typing
    const typing = document.getElementById('typingIndicator');
    typing.style.display = 'flex';
    scrollToBottom();

    // Bot reply after delay
    setTimeout(function() {
        typing.style.display = 'none';
        const reply = dummyReplies[replyIndex % dummyReplies.length];
        replyIndex++;

        const botMsg = document.createElement('div');
        botMsg.className = 'ai-chat-msg ai-chat-msg--bot';
        botMsg.innerHTML = `
            <div class="ai-chat-msg__avatar ai-chat-msg__avatar--bot">M</div>
            <div class="ai-chat-msg__content">
                <div class="ai-chat-msg__bubble"><p>${reply}</p></div>
                <span class="ai-chat-msg__time">${time}</span>
            </div>
        `;
        chatBody.insertBefore(botMsg, typing);
        quickReplies.style.display = 'flex';
        scrollToBottom();
    }, 1400);
}

function clearChat() {
    if (!confirm('Hapus semua percakapan ini?')) return;
    const chatBody = document.getElementById('chatBody');
    // Remove all messages except the date separator, greeting, and typing indicator
    const msgs = chatBody.querySelectorAll('.ai-chat-msg');
    // Keep first 2 (greeting exchange), remove the rest
    Array.from(msgs).slice(2).forEach(el => el.remove());
    document.getElementById('quickReplies').style.display = 'flex';
}

scrollToBottom();
</script>
@endpush