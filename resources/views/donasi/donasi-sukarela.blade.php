<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DONASI</title>
    <link rel="stylesheet" href="{{ asset('css/Navbar.css') }}">
    @vite(['resources/css/Donasi-bulanan.css', 'resources/js/Donasi/donasi.js']) 
    
</head>
<body>
      <div class="donasi">
          @include('components.menubar')
             <img src="/icons/Donasi-welpapaer.jpeg" alt="donasi" class="donasi-img">
     </div>
      <div class="card" id="main-panel">
       <div class="card-header"><a class="dok-back" href="{{ route('donasi') }}" aria-label="Kembali ke beranda">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round">
                 <line x1="19" y1="12" x2="5" y2="12"></line>
                 <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
         </a>LIHAT INFORMASI DONASI</div>
    <div class="card-body">
             &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;   
 
        {{-- Kotak donasi sukarela --}}
        <div class="card-sukarela">
            <div class="card-pembayaran-header">Donasi Sukarela</div>
            {{-- Ganti action="#" dengan route penyimpanan donasi kamu --}}
            <form action="{{ route('donasi.pembayaran') }}" method="POST">
              @csrf

    Q   <div class="sukarela-isi">
            <div class="sukarela-input">
                <label for="nominal" class="sukarela-label">
                 Masukkan Donasimu:
                </label>
            <div class="input-rupiah">
                <span class="rupiah-simbol">Rp</span>
                <input
                    type="text"
                    id="nominal"
                    name="nominal"
                    value="20.000"
                    inputmode="numeric"
                    autocomplete="off"
                    required
                >
            </div>
        </div>

        <p class="sukarela-catatan">
            <strong>Catatan</strong>: Seluruh donasi sukarela akan
            dialokasikan pada kegiatan penanaman kami yang masih
            kekurangan pendanaan.
        </p>
    </div>

    <button type="submit" class="btn btn-donasi-bayar">
        Donasikan
    </button>
</form>
        </div>
    </div>
</div>
 
<script>
    // Format angka otomatis: 20000 -> 20.000
    document.getElementById('nominal').addEventListener('input', function () {
        const angka = this.value.replace(/\D/g, '');
        this.value = angka ? Number(angka).toLocaleString('id-ID') : '';
    });
</script>    
</body>
</html>