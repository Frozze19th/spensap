@extends('template')
@section('main')
<div class="container-fluid" style="padding-top: 30px;">
<h3 class="text-dark mb-4">Data Guru/Staff</h3>
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
@foreach ($staff as $s)
<div class="row mb-3">
    <div class="col-lg-4">
        <div class="card mb-3">
            <form class="custom-form" method="POST" action="{{route('ubahstaffgmbr',$s->id_staff)}}" enctype="multipart/form-data">
            @csrf
                <div class="card-body shadow"> 
                    <p hidden readonly>{{$s->id_staff}}</p>
                    <div class="mb-3 text-center"><label class="form-label" for="foto"><h5><strong>Foto</strong></h5></label></div>
                    @isset($s->gambar)
                        <div class="mb-3 text-center"><img class="rounded-circle mb-3" width="160" height="160" src="{{asset('staff/'.$s->gambar)}}"></div>
                    @endisset
                    @empty($s->gambar)
                        <div class="mb-3 text-center"><img class="rounded-circle mb-3" width="160" height="160" src="https://cdn.bootstrapstudio.io/placeholders/1400x800.png"></div>
                    @endempty
                    <div class="mb-3 input-column"><input class="form-control" type="file" name="gambar"></div>
                    <br>
                    <div class="mb-3 text-center"><button class="btn btn-primary btn-sm" type="submit" value="UploadG">Simpan</button></div>
                </div>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="row">
            <div class="col">
                <div class="card shadow mb-3">
                    <div class="card-header py-3">
                        <p class="text-primary m-0 fw-bold">Pengaturan Data Staff</p>
                    </div>
                    <div class="card-body">
                        <form class="custom-form" method="POST" action="{{route('editstaffproc',$s->id_staff)}}" enctype="multipart/form-data">
                         @csrf
                        <div class="row">
                            <div class="col">
                                <p hidden readonly>{{$s->id_staff}}</p>
                                <div class="mb-3"><label class="form-label" for="nama"><strong>Nama</strong></label><input class="form-control" type="text" id="nama" name="nama" value="{{$s->nama}}"></div>
                            </div>
                            <div class="col">
                                <div class="mb-3"><label class="form-label" for="kelamin"><strong>Kelamin</strong></label>
                                    <select class="form-control" id="kelamin" name="kelamin">
                                        <option value="{{$s->kelamin}}" selected>{{$s->kelamin}}</option>
                                        <option value="laki-laki">Laki-Laki</option>
                                        <option value="perempuan">Perempuan</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="mb-3"><label class="form-label" for="nip"><strong>NIP</strong></label><input class="form-control" type="text" id="nip" name="nip" value="{{$s->nip}}"></div>
                            </div>
                            <div class="col">
                                <div class="mb-3"><label class="form-label" for="nuptk"><strong>NUPTK</strong></label><input class="form-control" type="text" id="nuptk" name="nuptk" value="{{$s->nuptk}}"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="mb-3"><label class="form-label" for="Tempat"><strong>Tempat</strong></label><input class="form-control" type="text" id="tempat" name="tempat" value="{{$s->tempat}}"></div>
                            </div>
                            <div class="col">
                                <div class="mb-3"><label class="form-label" for="Tanggal Lahir"><strong>Tanggal Lahir</strong></label><input class="form-control" type="date" id="ttl" name="ttl" value="{{$s->ttl}}" ></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="mb-3"><label class="form-label" for="jabatan"><strong>Jabatan</strong></label><input class="form-control" type="text" id="jabatan" name="jabatan" value="{{$s->jabatan}}"></div>
                            </div>
                            <div class="col">
                                <div class="mb-3"><label class="form-label" for="status"><strong>Status</strong></label><input class="form-control" type="text" id="status" name="status" value="{{$s->status}}"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="mb-3"><label class="form-label" for="alamat"><strong>Alamat</strong></label><input class="form-control" type="text" id="alamat" name="alamat" value="{{$s->alamat}}" style="height: 75px;"></div>
                            </div>
                        </div>
                        <div class="mb-3"><button class="btn btn-primary btn-sm" type="submit" value="Upload">Simpan</button></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach
</div>
@endsection