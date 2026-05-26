@extends('template')
@section('main')    
<div class="container">
    @foreach ($staff as $s)
    <div class="portfolio-card card">
        <p hidden readonly>{{$s->id_staff}}</p>
        @isset($s->gambar)
            <img class="img-fluid card-img-top" style="height: 500px;" src="{{asset('staff/'.$s->gambar)}}">
        @endisset
        @empty($s->gambar)
            <img class="img-fluid card-img-top" style="height: 500px;" src="https://cdn.bootstrapstudio.io/placeholders/1400x800.png">
        @endempty
        <div class="card-body text-center">
            <h2 class="card-title"><strong>{{$s->nama}}</strong></h2>
            <p class="card-text text-muted">
                <div class="row card-text text-muted">
                    <div class="col-4">NIP</div>
                    <div class="col-1">:</div>
                    <div class="col-7 text-left">{{$s->nip}}</div>
                </div>
            </p>
            <p class="card-text text-muted">
                <div class="row card-text text-muted">
                    <div class="col-4">NUPTK</div>
                    <div class="col-1">:</div>
                    <div class="col-7 text-left">{{$s->nuptk}}</div>
                </div>
            </p>
            <ul class="list-group list-group-flush mb-3">
                <li class="list-group-item">
                    <div class="row">
                        <div class="col-4">Status</div>
                        <div class="col-1">:</div>
                        <div class="col-7 text-left">{{$s->status}}</div>
                    </div>
                </li>
                <li class="list-group-item">
                    <div class="row">
                        <div class="col-4">Pelajaran/Jabatan</div>
                        <div class="col-1">:</div>
                        <div class="col-7 text-left">{{$s->jabatan}}</div>
                    </div>
                </li>
                <li class="list-group-item">
                    <div class="row">
                        <div class="col-4">Kelamin</div>
                        <div class="col-1">:</div>
                        <div class="col-7 text-left">{{$s->kelamin}}</div>
                    </div>
                </li>
                <li class="list-group-item">
                    <div class="row">
                        <div class="col-4">Tempat, Tanggal Lahir</div>
                        <div class="col-1">:</div>
                        <div class="col-7 text-left">{{$s->tempat}}, {{date('j F Y', strtotime($s->ttl))}}</div>
                    </div>
                </li>
                <li class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-4">Alamat</div>
                        <div class="col-1">:</div>
                        <div class="col-7 text-left">{{$s->alamat}}</div>
                    </div>
                </li>
            </ul>
            @if(Auth::check())
            <a href="{{route('editstaff',$s->id_staff)}}" class="btn btn-primary">Ubah</a>
            <a href="{{route('hapusstaff',$s->id_staff)}}" class="btn btn-primary">Hapus</a>
            @else
            @endif
        </div>
    </div>
    @endforeach
</div>
@endsection