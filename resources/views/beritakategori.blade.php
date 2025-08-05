@extends('layout')
@section('content')
<div class="container-fluid page-header mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container">
        <h1 class="display-3 mb-4 text-warning animated slideInDown">
            {{ $title }}
            @if (isset($kategoridetail) && $kategoridetail)
                : {{ $kategoridetail->kategori }}
            @endif
        </h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ url('home') }}" class="">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">
                    {{ $title }}
                    @if (isset($kategoridetail) && $kategoridetail)
                        : {{ $kategoridetail->kategori }}
                    @endif
                </li>
            </ol>
        </nav>
    </div>
</div>
<div class="container-fluid callback my-5 pt-5">
    <div class="container pt-5">
        <div class="row justify-content-center">
            {{-- Menambahkan kondisi untuk menampilkan pesan jika tidak ada berita --}}
            @if ($berita->isEmpty())
                <div class="col-12 text-center">
                    <h4 class="text-muted">Maaf, berita untuk kategori ini belum tersedia.</h4>
                    <p class="text-muted">Silakan cek kembali nanti atau jelajahi kategori lainnya.</p>
                </div>
            @else
                @foreach ($berita as $row)
                <div class="col-md-6 col-12 mb-5">
                    <a href="{{ url('beritadetail/' . $row->idberita) }}">
                        <div class="bg-white border rounded p-4 p-sm-5 wow fadeInUp" style="height: 550px"
                            data-wow-delay="0.5s">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <img src="{{ asset('foto/' . $row->foto) }}" width="100%"
                                        style="height: 300px;object-fit:cover" style="border-radius:10px">
                                    <h5 class="mt-3">{{ potong($row->judul, 35) }}...</h5>
                                    <span>
                                        <i class="fa fa-tag"></i> {{ tanggal($row->tanggal) }}
                                    </span>
                                    <p style="text-align: justify" class="mt-2 text-dark">
                                        {{ potong(strip_tags($row->deskripsi), 100) }}...</p>
                                </div>
                                <div class="btn btn-primary">
                                    Lihat Detail Berita
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            @endif
        </div>
        <div class="row justify-content-center">
            <div class="col-md-4">
                {{-- Ensure your Berita model uses pagination for this to work --}}
                {{-- Example: $berita = Berita::where('idkategori', $id)->paginate(10); --}}
                {{-- If not using paginate(), remove this line --}}
                {{ $berita->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
<div class="container-fluid copyright py-4">
    <div class="container">
        <div class="row">
            <div class="col-md-4 text-center">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title text-dark">
                            <i class="fas fa-phone-alt me-2"></i>Kontak Kami
                        </h5>
                        <div class="contact-info text-start text-dark">
                            <p><i class="fas fa-phone"></i>(021) 1234-5678</p>
                            <p><i class="fas fa-mobile-alt"></i>+62 812-3456-7890</p>
                            <p><i class="fas fa-envelope"></i>berita@portalnews.com</p>
                            <p><i class="fas fa-envelope"></i>berita@portalnews.com</p>
                            <p><i class="fas fa-fax"></i>(021) 1234-5679</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title text-dark">
                            <i class="fas fa-map-marker-alt me-2"></i>Alamat
                        </h5>
                        <div class="contact-info text-dark">
                            <p><i class="fas fa-building"></i>Energi palembang</p>
                            <p><i class="fas fa-road"></i>Jl. Sudirman No. 123</p>
                            <p><i class="fas fa-city"></i>Palembang 10220</p>
                            <p><i class="fas fa-clock"></i>Senin - Jumat: 08:00 - 17:00</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title text-dark">
                            <i class="fas fa-share-alt me-2"></i>Follow Us
                        </h5>
                        <div class="social-links mb-3">
                            <a href="#" class="text-decoration-none text-dark" title="Facebook">
                                <i class="fab fa-facebook"></i>
                            </a>
                            <a href="#" class="text-decoration-none text-dark" title="Twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="text-decoration-none text-dark" title="Instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="text-decoration-none text-dark" title="YouTube">
                                <i class="fab fa-youtube"></i>
                            </a>
                        </div>
                        <div class="social-links">
                            <a href="#" class="text-decoration-none text-dark" title="LinkedIn">
                                <i class="fab fa-linkedin"></i>
                            </a>
                            <a href="#" class="text-decoration-none text-dark" title="WhatsApp">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                            <a href="#" class="text-decoration-none text-dark" title="Telegram">
                                <i class="fab fa-telegram"></i>
                            </a>
                            <a href="#" class="text-decoration-none text-dark" title="TikTok">
                                <i class="fab fa-tiktok"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
