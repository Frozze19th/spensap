@extends('template')
@section('main')
<div class="container mt-4">
    <div class="card" style="text-align: center">
        <div class="card-body">
            @foreach ($berita as $b)
            <p hidden readonly>{{$b->id}}</p>
            <h4 class="card-title">{{$b->judul}}</h4>
            <h5 class="text-muted mb-2 card-subtitle">{{$b->kategori}}</h6>
            <h6 class="text-muted mb-2 card-subtitle">{{date('j F Y', strtotime($b->dibuat))}}</h6>
            @isset($b->gambar)
            <img src="{{asset('berita/gambar/'.$b->gambar)}}" class="card-img-top" alt="Temp_foto">
            @endisset
            @empty($b->gambar) 
            <img src="https://cdn.bootstrapstudio.io/placeholders/1400x800.png" class="card-img-top" alt="Temp_foto">
            @endempty
            <div>{!! $b->isi !!}</div>
            @isset($b->file1)
            <object data="{{asset('berita/file/'.$b->file1)}}" width="85%" height="650px"></object>
            <p><a href="{{asset('berita/file/'.$b->file1)}}" target="_blank"><<-- Download file 1 -->></a></p>
            @endisset
            @isset($b->file2)
            <object data="{{asset('berita/file/'.$b->file2)}}" width="85%" height="650px"></object>
            <p><a href="{{asset('berita/file/'.$b->file2)}}" target="_blank"><<-- Download file 2 -->></a></p>
            @endisset
            @isset($b->file3)
            <object data="{{asset('berita/file/'.$b->file3)}}" width="85%" height="650px"></object>
            <p><a href="{{asset('berita/file/'.$b->file3)}}" target="_blank"><<-- Download file 3 -->></a></p>
            @endisset
            @if(Auth::check())
            <a href="{{route('beritaup',$b->id)}}"class="btn btn-primary">Ubah</a>
            <a href="{{route('hapusberita',$b->id)}}"class="btn btn-primary">Hapus</a>
            @else
            @endif
            @endforeach
        </div>
    </div>
    <br>
</div>
@endsection