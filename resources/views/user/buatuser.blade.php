@extends('template')
@section('main')
    <div class="row register-form">
        <div class="col col-md-8 offset-md-2">
            <form class="custom-form" method="POST" action="{{route('tambahuserproc')}}" enctype="multipart/form-data">
                @csrf
                <h1>Form Registrasi User</h1>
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
                    <div class="col col-sm-4 label-column"><label class="col-form-label" for="name-input-field">Nama</label></div>
                    <div class="col col-sm-6 input-column"><input class="form-control" type="text" name="nama"></div>
                </div>
                <div class="row form-group">
                    <div class="col col-sm-4 label-column"><label class="col-form-label" for="email-input-field">Username</label></div>
                    <div class="col col-sm-6 input-column"><input class="form-control" type="text" name="username"></div>
                </div>
                <div class="row form-group">
                    <div class="col col-sm-4 label-column"><label class="col-form-label" for="pawssword-input-field">Password</label></div>
                    <div class="col col-sm-7 input-column">
                        <div class="row">
                            <div class="col-10">
                                <input class="form-control" type="password" name="password" id="password">
                            </div>
                            <div class="col">
                                <div class="input-column-addon">
                                    <i id="eye" class="bi bi-eye-slash" onclick="showPass()"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col col-sm-4 label-column"><label class="col-form-label" for="repeat-pawssword-input-field">Ulangi Password</label></div>
                    <div class="col col-sm-7 input-column"><div class="row">
                            <div class="col-10">
                                <input class="form-control" type="password" name="password1" id="password1">
                            </div>
                            <div class="col">
                                <div class="input-column-addon">
                                    <i id="eye1" class="bi bi-eye-slash" onclick="showPass1()"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="btn btn-primary submit-button" type="submit" value="Upload">Simpan</button>
            </form>
        </div>
    </div>
    <script>
        function showPass() {
            var x = document.getElementById("password");
            var y = document.getElementById("eye");
            if (x.type === "password") {
                x.type = "text";
                y.className ="bi bi-eye";
            } else {
                x.type = "password";
                y.className ="bi bi-eye-slash";
            }
        }
        function showPass1() {
            var x = document.getElementById("password1");
            var y = document.getElementById("eye1");
            if (x.type === "password") {
                x.type = "text";
                y.className ="bi bi-eye";
            } else {
                x.type = "password";
                y.className ="bi bi-eye-slash";
            }
        }
    </script>
@endsection