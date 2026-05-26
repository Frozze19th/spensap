@extends('template')
@section('main')
<div class="row register-form">
        <div class="col col-md-8 offset-md-2">
            @foreach ($kelas as $k)
            <form class="custom-form" method="POST" action="{{route('upkelas',$k->id)}}" enctype="multipart/form-data">
                @csrf
                <h1>Penggantian Data Kelas</h1>
                @if ($errors->any())
                    <div class="col">
                        <div class="alert alert-danger">
                            <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                            </ul>
                        </div>
                    </div>
                @endif
                <p hidden>{{$k->id}}</p>
                <div class="row form-group">
                    <div class="col col-sm-4 label-column"><label class="col-form-label" for="kelas">Nama Kelas</label></div>
                    <div class="col col-sm-6 input-column"><input class="form-control" type="text" name="kelas" value="{{$k->kelas}}"></div>
                </div>
                <div class="row form-group">
                    <div class="col col-sm-4 label-column"><label class="col-form-label" for="wali">Wali Kelas</label></div>
                    <div class="col col-sm-6 input-column">
                        <select class="form-select" aria-label="Default select example" name="id_guru">
                            <option value="NULL">Pilih Wali Kelas</option>
                            @foreach ($guru as $g)
                            <option value="{{$g->id_staff}}">{{$g->nama}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col col-sm-4 label-column"><label class="col-form-label" for="jumlah">Jumlah Siswa</label></div>
                    <div class="col col-sm-6 input-column"><input class="form-control" type="number" name="jumlah" value={{$k->jumlah}}></div>
                </div>
                <div class="row form-group">
                    <div class="col col-sm-4 label-column"><label class="col-form-label" for="file">File Daftar Siswa</label></div>
                    <div class="col col-sm-6 input-column"><input class="form-control-file" type="file" name="pdf"></div>
                    <div class="col col-sm-8 label-column"><small class="form-text text-muted">Bagian input file daftar siswa merupakan file berbentuk pdf</small></div>
                </div>
                <button class="btn btn-light submit-button" type="submit" value="Upload">Simpan</button>
            </form>
            @endforeach
        </div>
    </div>
@endsection