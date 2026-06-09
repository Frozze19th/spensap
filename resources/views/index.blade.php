    @extends('template')
    @section('main')
    <!--Carrousel atau 3 gambar pada halaman utama-->
    <div class="swiper" id="swiper-1" data-bss-swiper="{&quot;direction&quot;:&quot;horizontal&quot;,&quot;effect&quot;:&quot;slide&quot;,&quot;pagination&quot;:{&quot;el&quot;:&quot;.swiper-pagination&quot;,&quot;type&quot;:&quot;bullets&quot;},&quot;navigation&quot;:{&quot;nextEl&quot;:&quot;.swiper-button-next&quot;,&quot;prevEl&quot;:&quot;.swiper-button-prev&quot;}}">
        <div class="swiper-wrapper">
            <!-- File Gambar ini berada pada public/pic/carrousel -->
            <div class="swiper-slide"><img class="img-fluid w-100" src="{{asset('pic/carrousel/carr1.png')}}" alt="Slide Image"></div>
            <div class="swiper-slide"><img class="img-fluid w-100" src="{{asset('pic/carrousel/carr2.png')}}" alt="Slide Image"></div>
            <div class="swiper-slide"><img class="img-fluid w-100" src="{{asset('pic/carrousel/carr3.png')}}" alt="Slide Image"></div>
        </div>
        <div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>
        <div class="swiper-pagination"></div>
    </div>
    <div class="container">
        <div class="row mb-5">
            <div class="col-md-8 col-xl-6 text-center mx-auto">
                <h2>Berita / Pengumuman Terkini</h2>
                <p>Curae hendrerit donec commodo hendrerit egestas tempus, turpis facilisis nostra nunc. Vestibulum dui eget ultrices.</p>
            </div>
        </div>
        <div class="row gy-4 row-cols-1 row-cols-md-2 row-cols-xl-3">
        @foreach ($berita as $b)
        <div class="col">
            <a class="link-underline link-underline-opacity-0" href="detailberita/{{$b->id}}">
            <div class="card">
                @isset($b->gambar)
                <img class="img object-fit-cover card-img-top" style="height: 250px;" src="{{asset('berita/gambar/'.$b->gambar)}}">
                @endisset
                @empty($b->gambar)
                <img class="img object-fit-cover card-img-top" style="height: 250px;" src="https://cdn.bootstrapstudio.io/placeholders/1400x800.png">
                @endempty
                <div class="card-body p-4">
                    <h4 class="text-primary">{{$b->judul}}</h4>
                    <p hidden>{{$b->id}}</p>
                    <h6 class="text-info mb-0 card-text">{{$b->kategori}}</h6>
                    &nbsp;
                    <div class="overflow-hidden" width="50" height="50">{!! Str::limit(strip_tags($b->isi), 50) !!}</div>
                    &nbsp;
                    <div class="d-flex align-items-center">
                        <img class="object-fit-cover rounded-circle flex-shrink-0 me-3" width="50" height="50" src="{{asset('pic/logo.png')}}" style="margin-top: 10px;">
                        <div>
                            <p class="fw-bold mb-0">SPENSAP</p>
                            <p class="text-muted mb-0">{{date('j F Y', strtotime($b->dibuat))}}</p>
                        </div>
                    </div>
                </div>
            </div>
            </a>
        </div>
        @endforeach
        </div>
        <p class="text-end"><a href="{{route('beritadaft')}}">Lihat berita lainya >></a></p>
    </div>
    <!-- Presensi Siswa saat kegiatan pagi -->
    <div class="container">
        <h1>Presensi Pagi Hari Ini</h1>
        <div class="card mb-3">
            <div class="card-body">
            <p><strong>Kelas IX (9)</strong></p>
                <iframe src="https://docs.google.com/spreadsheets/d/e/2PACX-1vTg9eGF79gWMDL_z9UodS7tfqvPnaOaML0Xhpw5VuCJCyh6WdGJI1xZwXU57COR2khgzSfeJH8dBXEZ/pubhtml?widget=true&amp;headers=false" width="100%" style="border:none;overflow:hidden;height:500px;" loading="lazy"></iframe>
            </div>
        </div>
        <div class="card mb-3">
            <div class="card-body">
            <p><strong>Kelas VIII (8)</strong></p>
                <iframe src="https://docs.google.com/spreadsheets/d/e/2PACX-1vTg9eGF79gWMDL_z9UodS7tfqvPnaOaML0Xhpw5VuCJCyh6WdGJI1xZwXU57COR2khgzSfeJH8dBXEZ/pubhtml?widget=true&amp;headers=false" width="100%" style="border:none;overflow:hidden;height:500px;" loading="lazy"></iframe>
            </div>
        </div>
        <div class="card mb-3">
            <div class="card-body">
            <p><strong>kelas VII (7)</strong></p>
                <iframe src="https://docs.google.com/spreadsheets/d/e/2PACX-1vTg9eGF79gWMDL_z9UodS7tfqvPnaOaML0Xhpw5VuCJCyh6WdGJI1xZwXU57COR2khgzSfeJH8dBXEZ/pubhtml?widget=true&amp;headers=false" width="100%" style="border:none;overflow:hidden;height:500px;" loading="lazy"></iframe>
            </div>
        </div>
        <p class="text-end"><a href="{{route('daftarsiswa')}}">Lihat Daftar Siswa >></a></p>
    </div>
    <div class="container">
        <h1>Dokumentasi Galeri Terkini</h1>
        @foreach ($galeri as $g)
        <div class="card">
            <div class="card-body">
                <p hidden readonly>{{$g->id}}</p>
                <h1>{{$g->judul}}</h1>
                <iframe src="https://drive.google.com/embeddedfolderview?id={{$g->link}}#grid" width="100%" style="border:none;overflow:hidden;height:500px;" allow="clipboard-write; encrypted-media; web-share" loading="lazy"></iframe>
            </div>
        </div>
        @endforeach
        <p class="text-end"><a href="{{route('galeri')}}">Lihat galeri lainya >></a></p>
    </div>
@endsection