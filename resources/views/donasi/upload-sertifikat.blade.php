<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat Donasi {{ $donasi->id_donasi }} - Teksapala</title>
    <link rel="stylesheet" href="{{ asset('css/Navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dokumentasi.css') }}">
    <link rel="stylesheet" href="{{ asset('css/donasi-komunitas.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="dok-layout" style="background-image: url('{{ asset('img/background-riwayat.png') }}');">

<div class="sidebar">
    @include('components.menubar')
</div>

<main class="dok-panel">
    <header class="dok-panel-header">
        <a class="dok-back" href="{{ route('komunitas.donasi.riwayat') }}" aria-label="Kembali">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1>Upload Sertifikat Donasi</h1>
    </header>

    <div class="dok-panel-body">
        @php
            $namaTampil = $donasi->donatur?->display_name
                ?: ($donasi->donatur?->nama_lengkap ?: ($donasi->donatur?->username ?? '-'));
        @endphp

        @if (session('success'))
            <p class="badge-status badge-verified">{{ session('success') }}</p>
        @endif
        @if (session('error'))
            <p class="badge-status badge-rejected">{{ session('error') }}</p>
        @endif
        @if ($errors->any())
            <p class="badge-status badge-rejected">{{ $errors->first() }}</p>
        @endif

        <article class="dok-detail">
            <h2 class="dok-detail-title">{{ $donasi->id_donasi }}</h2>

            <dl class="dok-meta">
                <div><dt>Donatur</dt><dd>{{ $namaTampil }}</dd></div>
                <div>
                    <dt>Nominal</dt>
                    <dd><strong>Rp {{ number_format((float) $donasi->nominal_donasi, 0, ',', '.') }}</strong></dd>
                </div>
                <div>
                    <dt>Waktu</dt>
                    <dd>{{ \Carbon\Carbon::parse($donasi->waktu_donasi)->translatedFormat('d F Y H:i') }}</dd>
                </div>
                <div>
                    <dt>Status</dt>
                    <dd>
                        @if ($donasi->status_verifikasi === 'Terverifikasi')
                            <span class="badge-status badge-verified">Terverifikasi</span>
                        @elseif ($donasi->status_verifikasi === 'Ditolak')
                            <span class="badge-status badge-rejected">Ditolak</span>
                        @else
                            <span class="badge-status badge-pending">Pending</span>
                        @endif
                    </dd>
                </div>
            </dl>

            <h3 class="dok-section-label">Jadwal & Tanaman yang Didonasikan</h3>
            @if ($donasi->detailDonasis->isNotEmpty())
                <ul class="tanaman-list">
                    @foreach ($donasi->detailDonasis as $detail)
                        @php
                            $namaTanaman = $detail->jadwalTanaman?->tanaman?->nama_tanaman ?? 'Tanaman';
                            $jadwalInfo = $detail->jadwalTanaman?->jadwal?->judul
                                ?? $detail->jadwalTanaman?->jadwal?->lokasi_pelaksanaan ?? '-';
                        @endphp
                        <li>
                            <strong>{{ $namaTanaman }}</strong> — {{ $detail->jumlah_tanaman }} pohon
                            <em>(Jadwal: {{ $jadwalInfo }})</em>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="dok-muted donasi-muted-dark">Donasi sukarela (tidak terikat item tanaman tertentu).</p>
            @endif

            <div class="dok-entry">
                <h3 class="dok-entry-title">Sertifikat</h3>

                @if ($donasi->file_sertifikat)
                    @php $ext = strtolower(pathinfo($donasi->file_sertifikat, PATHINFO_EXTENSION)); @endphp
                    <div class="bukti-box">
                        @if ($ext === 'pdf')
                            <a href="{{ asset('storage/' . $donasi->file_sertifikat) }}" target="_blank" rel="noopener">
                                📄 Lihat sertifikat saat ini (PDF)
                            </a>
                        @else
                            <img src="{{ asset('storage/' . $donasi->file_sertifikat) }}"
                                 alt="Sertifikat {{ $donasi->id_donasi }}">
                        @endif
                    </div>

                    <form action="{{ route('komunitas.donasi.sertifikat.hapus', $donasi->id_donasi) }}"
                        method="POST" class="js-form-hapus">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="badge-status badge-rejected">Hapus Sertifikat</button>
                    </form>
                @else
                    <p class="dok-muted donasi-muted-dark">Belum ada sertifikat yang diunggah.</p>
                @endif

                @if ($donasi->status_verifikasi === 'Terverifikasi')
                    <form action="{{ route('komunitas.donasi.sertifikat.upload', $donasi->id_donasi) }}"
                          method="POST" enctype="multipart/form-data" style="margin-top:16px;">
                        @csrf
                        <label for="file_sertifikat">
                            {{ $donasi->file_sertifikat ? 'Ganti file sertifikat' : 'Pilih file sertifikat' }}
                            (PDF/JPG/PNG, maks 10 MB)
                        </label><br>
                        <input type="file" id="file_sertifikat" name="file_sertifikat"
                               accept=".pdf,.jpg,.jpeg,.png" required>
                        <button type="submit" class="badge-status badge-verified">Upload</button>
                    </form>
                @else
                    <p class="dok-muted donasi-muted-dark" style="margin-top:16px;">
                        Upload sertifikat hanya tersedia untuk donasi yang berstatus Terverifikasi.
                    </p>
                @endif
            </div>
        </article>
    </div>
</main>
<script>
document.querySelectorAll('.js-form-hapus').forEach(form => {
    form.addEventListener('submit', e => {
        e.preventDefault();

        Swal.fire({
            title: 'Hapus sertifikat?',
            text: 'File sertifikat donasi {{ $donasi->id_donasi }} akan dihapus dan donatur tidak bisa lagi melihat atau mengunduhnya.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            focusCancel: true,
            customClass: {
                popup: 'swal-teksapala',
                confirmButton: 'swal-btn-danger',
                cancelButton: 'swal-btn-cancel'
            },
            buttonsStyling: false
        }).then(result => {
            if (result.isConfirmed) form.submit();
        });
    });
});
</script>
</body>
</html>