<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lihat Informasi Donasi - Teksapala</title>
    <link rel="stylesheet" href="{{ asset('css/Navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kartu-jadwal.css') }}">
    @vite([
        'resources/css/donasi.css',
        'resources/js/donasi.js',
        'resources/css/Donasi-bulanan.css',
        'resources/js/Donasi/donasi.js',
        'resources/js/help-model.js',
    ])
</head>

<body class="donasi-layout" style="background-image: url('{{ asset('icons/haldonasi.jpg') }}');">

    <!-- Sidebar dipanggil di luar kontainer utama -->
    @include('components.menubar')

    <!-- Konten Utama -->
    <div class="main-content">
        <div class="content-card">

            <div class="content-header">
                LIHAT INFORMASI DONASI
            </div>

            <div class="tab-container">
            </div>

            <div class="donation-list">

               @forelse ($jadwals as $jadwal)

               

    @php
        $gambar = $jadwal->gambar;

        if (!empty($gambar)) {
            // Jika gambar berupa link dari internet
            if (str_starts_with($gambar, 'http://') || str_starts_with($gambar, 'https://')) {
                $gambar = $gambar;
            }

            // Jika gambar berupa path storage
            else {
                $gambar = asset('storage/' . ltrim($gambar, '/'));
            }
        }
    @endphp

                   <div class="donation-item"
     style="--gambar-kartu: url('{{ $gambar }}');">

                        <div>
                            {{-- Nama kegiatan --}}
                            <h3 class="donation-title">
                                {{ strtoupper($jadwal->judul) }}
                            </h3>

                            {{-- Jumlah peserta --}}
                            <div class="donation-info">
                                <div class="donation-info-left">
                                    <span>Peserta</span>

                                    <strong class="highlight-num">
                                        {{ $jadwal->jumlah_peserta ?? 0 }}
                                    </strong>

                                    <img src="{{ asset('icons/donatur.png') }}"
                                         class="nav-icon-inline"
                                         alt="Peserta">
                                </div>
                            </div>

                            {{-- Total donasi --}}
                            <div class="donation-info">
                                <div class="donation-info-left">
                                    <span>Donasi Terkumpul</span>

                                    <strong class="donation-amount-highlight">
                                        Rp {{ number_format($jadwal->total_donasi_terverifikasi ?? 0, 0, ',', '.') }},00
                                    </strong>

                                    <img src="{{ asset('icons/donasi-terkumpul.png') }}"
                                         class="nav-icon-inline"
                                         alt="Donasi Terkumpul">
                                </div>

                                <a href="{{ route('jadwal.show', $jadwal) }}"
                                   class="btn-detail">
                                    &gt;&gt; Detail
                                </a>
                            </div>
                        </div>

                        {{-- Tanggal dan tombol donasi --}}
                        <div class="donation-footer">

                            <span class="donation-date">
                                Pelaksanaan

                                <strong>
                                    {{ $jadwal->tanggal_pelaksanaan
                                        ? $jadwal->tanggal_pelaksanaan->translatedFormat('d M Y')
                                        : '-' }}
                                </strong>

                                <img src="{{ asset('icons/jadwal-icon.png') }}"
                                     class="nav-icon-inline"
                                     alt="Tanggal">
                            </span>

                            <div class="action-buttons">
                                <a href="{{ route('donasi.bulanan', ['idJadwal' => $jadwal->id_jadwal]) }}"
                                   class="btn-donate">
                                    Donasi Sekarang
                                </a>
                            </div>

                        </div>

                    </div>

                @empty

                    <p>Belum ada jadwal penanaman yang tersedia.</p>

                @endforelse

            </div>

            <div class="content-footer">
                <button type="button"
                        class="btn-sukarela"
                        onclick="window.location.href='{{ route('donasi.sukarela') }}'">
                    Donasi Sukarela
                </button>

                <!-- Membuka pop-up bantuan pembayaran -->
                <button type="button" class="btn-bantu" onclick="openHelpModal()">Bantu?</button>
            </div>

        </div>
    </div>

    @include('donasi.help-modal')
    @if (session('success') || session('error'))
    <div id="popupNotif" style="position:fixed; inset:0; background:rgba(0,0,0,.5);
         display:flex; align-items:center; justify-content:center; z-index:99999;">
        <div style="background:#fff; padding:24px 32px; border-radius:12px;
                    text-align:center; max-width:340px;">
            <div style="width:48px; height:48px; margin:0 auto 12px; border-radius:50%;
                        color:#fff; font-size:24px; display:flex; align-items:center;
                        justify-content:center;
                        background:{{ session('success') ? '#2e9e5b' : '#d9534f' }};">
                {{ session('success') ? '✓' : '!' }}
            </div>
            <p>{{ session('success') ?? session('error') }}</p>
            <button type="button"
                    onclick="document.getElementById('popupNotif').remove()"
                    style="margin-top:12px; padding:8px 24px; border:0; border-radius:8px;
                           background:#5a3d17; color:#fff; cursor:pointer;">
                OK
            </button>
        </div>
    </div>
@endif
</body>
</html>