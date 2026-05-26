@extends('template')
@section('main')
<div class="row register-form">
        <div class="col col-md-8 offset-md-2">
            <form class="custom-form" method="POST" action="{{route('simpangal')}}" enctype="multipart/form-data">
                @csrf
                <h1>Penambahan Galeri</h1>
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
                <div class="row form-group">
                    <div class="col col-sm-4 label-column"><label class="col-form-label" for="judul">Judul</label></div>
                    <div class="col col-sm-6 input-column"><input class="form-control" type="text" name="judul"></div>
                </div>
                <div class="row form-group">
                    <div class="col col-sm-4 label-column"><label class="col-form-label" for="link">Masukan id link</label></div>
                    <div class="col col-sm-6 input-column"><input class="form-control" type="text" name="link"></div>
                </div>
                <div class="row form-group">
                    <div class="col col-sm-4 label-column"><label class="col-form-label" for="Petunjuk">Cara Memasukan id link</label></div>
                    <div class="col col-sm-6 input-column"><p class="col-form-label" for="Petunjuk">Copy link dari google drive dan inputkan hanya bagian id. <br>Contohnya inputkan bagian bergaris tebal dari link berikut: <br>https://drive.google.com/drive/folders/<strong>10u29eNTa-aCWfXn99sq2uWbWepau7gNr</strong>?usp=drive_link</p></div>
                </div>
                <button class="btn btn-light submit-button" type="submit" value="Upload">Simpan</button>
            </form>
        </div>
    </div>
@endsection