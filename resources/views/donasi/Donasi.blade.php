@php
    use Illuminate\Support\Str;

    $gambarHeader = Str::startsWith($jadwal->gambar, ['http://', 'https://'])
        ? $jadwal->gambar
        : asset('storage/' . $jadwal->gambar);
@endphp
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
     <div  class="card">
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
        
           <div class="card-input-donasi">
            <div class="card-input-donasi-header"
                style="--gambar-kartu: url('{{ $gambarHeader }}');">
             <div class="header-teks">
              <small>Donasikan Tanaman</small>
                <h3>{{ strtoupper($jadwal->judul) }}</h3>
            </div>
        </div>


           <div class="card-input-donasi-body">
                    <div class="daftar-tanaman">
                        @foreach ($tanaman as $t)
                            <div class="item-tanaman"
                                 data-id="{{ $t->id_jadwal_tanaman }}"
                                 data-harga="{{ $t->harga }}"
                                 data-sisa="{{ $t->kouta - $t->terdonasi }}">

                                <img src="{{ asset($t->gambar) }}" alt="{{ $t->nama_tanaman }}">
                                <p class="nama">{{ $t->nama_tanaman }}</p>

                                <div class="qty">
                                    <button type="button" class="qty-btn qty-min">-</button>
                                    <span class="qty-angka">0</span>
                                    <button type="button" class="qty-btn qty-plus">+</button>
                                </div>

                                <p class="harga">Rp {{ number_format($t->harga, 0, ',', '.') }},-</p>
                            </div>
                        @endforeach
                    </div>
                </div>
        <div class="card-total">
       <div class="total-donasi">
            <span>Total Donasi: </span>
            <span id="total-donasi-amount">Rp 0,-</span>
        </div> 
        
<form action="{{ route('donasi.pembayaran') }}"
      method="POST"
      id="form-donasi">

    @csrf

    <input type="hidden" name="items" id="items">

    <button type="submit" class="btn btn-donasi-bayar">
        Donasikan
    </button>
</form>

        </div>
    </div>

      
</body>
</html>