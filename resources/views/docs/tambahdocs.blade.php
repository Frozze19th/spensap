<!-- Halaman yang paling tidak penting dalam web ini,
Halaman ini haya dibuat karena saya malas menambahakan data secara manual ke dalam DataBase
Jika ingin memanggil dokumen yang telah ditambahakan maka harus membuat kode pemanggilan dulu diController (docs) 
ttd Frozze -->
@extends('template')
@section('main')
<div class="container-fluid" style="padding-top: 30px;">
<h3 class="text-dark mb-4">Halaman penambahan dan penggantian dokumen</h3>
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="row mb-3">
    <div class="col-lg-4">
        <div class="card mb-3">
            <form class="custom-form" method="POST" action="{{route('simpandocs')}}" enctype="multipart/form-data">
            @csrf
                <div class="card-body shadow">
                    <div class="mb-3 text-center"><label class="form-label" for="foto"><h5><strong>Bagian Penambahan Dokumen</strong></h5></label></div>
                    <div class="label-column"><label class="col-form-label" for="nama"><strong>Nama dokumen</strong></label></div>
                    <div class="input-column"><input class="form-control" type="text" name="nama"></div>
                    <div class="label-column"><label class="col-form-label" for="link"><strong>Masukan File</strong></label></div>
                    <div class="input-column"><input class="form-control" type="file" name="link"></div>
                    <br>
                    <div class="mb-3 text-center"><button class="btn btn-primary btn-sm" type="submit" value="Simpan">Simpan</button></div>
                </div>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="row">
            <div class="col">
                <div class="card shadow mb-3">
                    <div class="card-header py-3">
                        <p class="text-primary m-0 fw-bold">Penggantian file Dokumen</p>
                    </div>
                    <div class="card-body">
                        @foreach ($docs as $d)
                        <form class="custom-form" method="POST" action="{{route('updocs',$d->id)}}" enctype="multipart/form-data">
                        @csrf
                        <div class="row align-items-center border border-1 rounded" style="padding-top: 7px;padding-bottom: 7px;">
                            <p hidden readonly>{{$d->id}}</p>
                            <div class="col-sm-3">
                                <div class="label-column">
                                    <label class="col-form-label" for="link"><strong>Dokoumen {{$d->nama}}</strong></label>
                                </div>
                            </div>
                            <div class="col-sm-7">
                                <div class="input-column">
                                    <input class="form-control" type="file" id="link" name="link">
                                </div>
                            </div>
                            <div class="col-sm-1">
                                <div class="input-column">
                                    <button class="btn btn-primary btn-sm" type="submit" value="Upload">Simpan</button>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="label-column text-center text-muted">
                                    <label class="col-form-label" for="old_link"><a class="text-info" href="{{asset('docs/'.$d->link)}}" target="_blank"> << Dokoumen {{$d->nama}} yang telah diupload >> </a></label>
                                </div>
                            </div>
                        </div>
                        <br>
                        </form>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection