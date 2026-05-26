<!DOCTYPE html>
<html data-bs-theme="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>SMP N 1 PECALUNGAN</title>
    <meta name="author" content="Irfan Novian !---! www.linkedin.com/in/irfan-novian-fzz19 !---! https://github.com/Frozze19th !---! CV: public/docs/temp/temp.pdf">
    <link rel="icon" type="image/png" href="{{asset('pic/logo.png')}}">
    <link rel="stylesheet" href="{{asset('bootstrap/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Lato:300,400,700,300italic,400italic,700italic&amp;display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.12.0/css/all.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="stylesheet" href="{{asset('fonts/fontawesome5-overrides.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/bss-overrides.css')}}">
    <link rel="stylesheet" href="{{asset('css/Fixed-navbar-starting-with-transparency-styles.css')}}">
    <link rel="stylesheet" href="{{asset('css/Fixed-navbar-starting-with-transparency-colors.css')}}">
    <link rel="stylesheet" href="{{asset('css/2-columns-media-image-video-carousel-map-2-columns-media1.css')}}">
    <link rel="stylesheet" href="{{asset('css/Navbar-Right-Links-icons.css')}}">
    <link rel="stylesheet" href="{{asset('css/Pretty-Registration-Form-.css')}}">
    <link rel="stylesheet" href="{{asset('css/Standard-Picture-Header.css')}}">
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-md sticky-top bg-light navbar-light align-items-center">
        <div class="container bg-light"  >
            <div>
                <a class="navbar-brand" href="{{route('home')}}">
                    <img style="font-size: 25px;" src="{{asset('pic/logo.png')}}">
                    &nbsp; SMP N 1 Pecalungan
                </a>
                <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navcol-1">
                            <span class="visually-hidden">Toggle navigation</span>
                            <span class="navbar-toggler-icon"></span>
                </button>
            </div>
            <div class="collapse navbar-collapse bg-light" id="navcol-1">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{route('home')}}">Beranda</a></li>
                    <li class="nav-item dropdown"><a class="dropdown-toggle nav-link" data-bs-toggle="dropdown" aria-expanded="false" href="#">Profile</a>
                        <div class="dropdown-menu bg-light">
                            <a class="dropdown-item" href="{{route('sekolah')}}">Profile Sekolah</a>
                            <a class="dropdown-item" href="{{route('vismis')}}">Visi dan Misi</a>
                            <a class="dropdown-item" href="{{route('mars')}}">Mars SPENSAP</a>
                            <a class="dropdown-item" href="{{route('staff')}}">Guru dan Staff</a>
                            <a class="dropdown-item" href="{{route('strukturs')}}">Struktur Organisasi</a>
                        </div>
                    </li>
                    <li class="nav-item dropdown"><a class="dropdown-toggle nav-link" data-bs-toggle="dropdown" aria-expanded="false" href="#">Siswa</a>
                        <div class="dropdown-menu bg-light">
                            <a class="dropdown-item" href="{{route('tatib')}}">Tata Tertib</a>
                            <a class="dropdown-item" href="{{route('daftarsiswa')}}">Daftar Siswa</a>
                            <a class="dropdown-item disabled" href="{{route('home')}}">Nilai</a> 
                            <a class="dropdown-item disabled" href="{{route('home')}}">SPMB</a>                               
                            <a class="dropdown-item" href="{{route('osis')}}">Kepengurusan OSIS</a>
                        </div>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="{{route('beritadaft')}}">Berita</a></li>
                    <!--//  
                    <li class="nav-item dropdown d-none invisible"><a class="dropdown-toggle nav-link" data-bs-toggle="dropdown" aria-expanded="false" href="#">SPMB</a>
                        <div class="dropdown-menu bg-light">
                            <a class="dropdown-item" href="{{route('home')}}">First Item</a>
                            <a class="dropdown-item" href="{{route('home')}}">Second Item</a>
                            <a class="dropdown-item" href="{{route('home')}}">Third Item</a>
                        </div>
                    </li>
                    //-->
                    <li class="nav-item"><a class="nav-link disabled" href="#">Perpus</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{route('galeri')}}">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{route('tentang')}}">Tentang</a></li>
                    @if(Auth::check())
                    <li class="nav-item"><a class="nav-link" href="{{route('docs')}}">Dokumen</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{route('logoutproses')}}"><button type="button" class="btn btn-primary">Logout</button></a></li>
                    @else
                    @endif
                </ul>
            </div>
        </div>
    </nav>
    <!-- Toast -->
    @if (session('message'))
    <div class="alert alert-success text-center">
        {{ session('message') }}
    </div>
    @endif
    <!-- Content -->
    @yield('main')
    <!-- Fotter -->
    <footer class="bg-light footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 text-center text-lg-start h-100 my-auto">
                    <ul class="list-inline mb-2">
                        <li class="list-inline-item"><a href="{{route('tentang')}}">About</a></li>
                        <li class="list-inline-item"><span>⋅</span></li>
                        <li class="list-inline-item"><a href="#">Contact</a></li>
                        <li class="list-inline-item"><span>⋅</span></li>
                        <li class="list-inline-item"><a href="#">Terms of Use</a></li>
                        <li class="list-inline-item"><span>⋅</span></li>
                        <li class="list-inline-item"><a href="#">Privacy Policy</a></li>
                    </ul>
                    <p class="text-muted mb-4 mb-lg-0 small"><a class="text-muted mb-4 mb-lg-0 small link-underline link-underline-opacity-0" href="{{route('login')}}">©</a> Brand 2026. All Rights Reserved.</p>
                </div>
                <div class="col-lg-6 text-center text-lg-end h-100 my-auto">
                    <ul class="list-inline mb-0">
                        <li class="list-inline-item"><a href="#"><i class="fa fa-facebook fa-2x fa-fw"></i></a></li>
                        <li class="list-inline-item"><a href="#"><i class="fa fa-instagram fa-2x fa-fw"></i></a></li>
                        <li class="list-inline-item"><a href="#"><i class="fa fa-whatsapp fa-2x fa-fw"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="{{asset('js/bs-init.js')}}"></script>
    <script src="{{asset('js/2-columns-media-image-video-carousel-map-2-columns-media.js')}}"></script>
    <script src="{{asset('js/Fixed-navbar-starting-with-transparency-script.js')}}"></script>
</body>
</html>