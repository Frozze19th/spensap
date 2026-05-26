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
<div class="row mb-3">
    <div class="col-lg-4">
        <div class="card mb-3">
            <form class="custom-form" method="POST" action="{{route('simpanstaff')}}" enctype="multipart/form-data">
            @csrf
                <div class="card-body shadow">
                <div class="mb-3 text-center"><label class="form-label" for="foto"><h5><strong>Foto</strong></h5></label></div>
                <div class="mb-3 text-center"><img class="rounded-circle mb-3" src="https://cdn.bootstrapstudio.io/placeholders/1400x800.png" width="160" height="160"></div>
                    <div class="mb-3 input-column"><input class="form-control" type="file" name="gambar"></div>
                </div>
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
                        <div class="row">
                            <div class="col">
                                <div class="mb-3"><label class="form-label" for="nama"><strong>Nama</strong></label><input class="form-control" type="text" id="nama" name="nama" value="" placeholder="Nama Lengkap"></div>
                            </div>
                            <div class="col">
                                <div class="mb-3"><label class="form-label" for="kelamin"><strong>Kelamin</strong></label>
                                    <select class="form-control" id="kelamin" name="kelamin">
                                        <option value="NULL" selected>Pilih Laki-laki/Perempuan</option>
                                        <option value="laki-laki">Laki-Laki</option>
                                        <option value="perempuan">Perempuan</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="mb-3"><label class="form-label" for="nip"><strong>NIP</strong></label><input class="form-control" type="text" id="nip" name="nip" value="" placeholder="NIP staff"></div>
                            </div>
                            <div class="col">
                                <div class="mb-3"><label class="form-label" for="nuptk"><strong>NUPTK</strong></label><input class="form-control" type="text" id="nuptk" name="nuptk" value="" placeholder="NUPTK staff"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="mb-3"><label class="form-label" for="Tempat"><strong>Tempat</strong></label><input class="form-control" type="text" id="tempat" name="tempat" value="" placeholder="Tempat lahir"></div>
                            </div>
                            <div class="col">
                                <div class="mb-3"><label class="form-label" for="Tanggal Lahir"><strong>Tanggal Lahir</strong></label><input class="form-control" type="date" id="ttl" name="ttl" value=""></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="mb-3"><label class="form-label" for="jabatan"><strong>Jabatan</strong></label><input class="form-control" type="text" id="jabatan" name="jabatan" value="" placeholder="Pelajaran yang diampu/jabatan"></div>
                            </div>
                            <div class="col">
                                <div class="mb-3"><label class="form-label" for="status"><strong>Status</strong></label><input class="form-control" type="text" id="status" name="status" value="" placeholder="Kepala/wakil/wali/administrasi"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="mb-3"><label class="form-label" for="alamat"><strong>Alamat</strong></label><input class="form-control" type="text" id="alamat" name="alamat" value="" placeholder="Alamat tempat tinggal saat ini" style="height: 75px;"></div>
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
</div>
@endsection