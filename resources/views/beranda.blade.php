@extends('layout')
@section('content')
    <div class="container-fluid p-0 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div id="header-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="w-100" src="{{ asset('foto/hero.jpg') }}" alt="Image">
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-start">
                                <div class="col-lg-8">
                                    <p
                                        class="d-inline-block border border-white rounded text-white fw-semi-bold py-1 px-3 animated slideInDown text-dark">
                                        Selamat datang di</p>
                                    <h1 class="display-1 mb-4 animated slideInDown" style="color: white !important;">Energi Palembang
                                    </h1>
                                    <a href="{{ url('beritadaftar') }}"
                                        class="btn btn-warning py-3 px-5 animated slideInDown">Baca
                                        Berita</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="w-100" src="{{ asset('foto/hero1.jpg') }}" alt="Image">
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-start">
                                <div class="col-lg-7">
                                    <p
                                        class="d-inline-block border border-white rounded text-white fw-semi-bold py-1 px-3 animated slideInDown">
                                        Website beritaku.com</p>
                                    <h1 class="display-1 mb-4 animated slideInDown" style="color: white !important;">Portal berita terbaru dan terpecaya</h1>
                                    <a href="{{ url('kontak') }}"
                                        class="btn btn-warning py-3 px-5 animated slideInDown">Kontak
                                        Kami</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#header-carousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
      <div class="container-fluid copyright py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4 text-center">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-phone-alt me-2"></i>Kontak Kami
                            </h5>
                            <div class="contact-info text-start">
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
                            <h5 class="card-title">
                                <i class="fas fa-map-marker-alt me-2"></i>Alamat
                            </h5>
                            <div class="contact-info">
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
                            <h5 class="card-title">
                                <i class="fas fa-share-alt me-2"></i>Follow Us
                            </h5>
                            <div class="social-links mb-3">
                                <a href="#" class="text-decoration-none" title="Facebook">
                                    <i class="fab fa-facebook"></i>
                                </a>
                                <a href="#" class="text-decoration-none" title="Twitter">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#" class="text-decoration-none" title="Instagram">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="#" class="text-decoration-none" title="YouTube">
                                    <i class="fab fa-youtube"></i>
                                </a>
                            </div>
                            <div class="social-links">
                                <a href="#" class="text-decoration-none" title="LinkedIn">
                                    <i class="fab fa-linkedin"></i>
                                </a>
                                <a href="#" class="text-decoration-none" title="WhatsApp">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                                <a href="#" class="text-decoration-none" title="Telegram">
                                    <i class="fab fa-telegram"></i>
                                </a>
                                <a href="#" class="text-decoration-none" title="TikTok">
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
