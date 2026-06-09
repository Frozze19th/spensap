@extends('template')
@section('main')
<div class="container">
    <div class="row mb-5">
        <div class="col-md-8 col-xl-6 text-center mx-auto">
            <h2>Heading</h2>
            <p>Curae hendrerit donec commodo hendrerit egestas tempus, turpis facilisis nostra nunc. Vestibulum dui eget ultrices.</p>
        </div>
    </div>
        @if(Auth::check())
            <a href="{{route('buatberita')}}"class="btn btn-primary">Tulis Berita/Pengumuman Baru</a>
            <div>&nbsp;</div>
        @else
        @endif
    <div class="row gy-4 row-cols-1 row-cols-md-2 row-cols-xl-3">
        @foreach ($beritas as $berita)
        <div class="col">
            <a class="link-underline link-underline-opacity-0" href="detailberita/{{$berita->id}}">
            <div class="card">
                @isset($berita->gambar)
                <img class="img-fluid object-fit-cover card-img-top" style="height: 250px;" src="{{asset('berita/gambar/'.$berita->gambar)}}">
                @endisset
                @empty($berita->gambar)
                <img class="img-fluid object-fit-cover card-img-top" style="height: 250px;" src="https://cdn.bootstrapstudio.io/placeholders/1400x800.png">
                @endempty
                <div class="card-body p-4">
                    <h4 class="text-primary">{{$berita->judul}}</h4>
                    <p hidden>{{$berita->id}}</p>
                    <h6 class="text-info mb-0 card-text">{{$berita->kategori}}</h6>
                    &nbsp;
                    <div class="overflow-hidden" width="50" height="50">{!! Str::limit(strip_tags($berita->isi), 50) !!}</div>
                    &nbsp;
                    <div class="d-flex align-items-center">
                        <img class="object-fit-cover rounded-circle flex-shrink-0 me-3" width="75" height="75" src="{{asset('pic/logo.png')}}" style="margin-top: 10px;">
                        <div>
                            <p class="fw-bold mb-0">SPENSAP</p>
                            <p class="text-muted mb-0">{{date('j F Y', strtotime($berita->dibuat))}}</p>
                        </div>
                    </div>
                </div>
            </div>
            </a>
        </div>
        @endforeach
    </div>
    &nbsp;
    {{$beritas->links('vendor.pagination.default')}}
</div>
@endsection