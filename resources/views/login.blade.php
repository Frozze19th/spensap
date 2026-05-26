@extends('template')
@section('main')
    <section class="position-relative py-4 py-xl-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-md-8 col-xl-6 text-center mx-auto">
                    <h2>Log in</h2>
                    <div class="text-center">
                        @if(session('error'))
                        <div class="alert alert-danger">
                            <b>Opps!</b> {{session('error')}}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="row d-flex justify-content-center">
                <div class="col-md-6 col-xl-4">
                    <div class="card mb-5">
                        <div class="card-body d-flex flex-column align-items-center">
                            <img class="object-fit-cover rounded-circle flex-shrink-0 me-3" width="150" height="150" src="https://cdn.bootstrapstudio.io/placeholders/1400x800.png">
                            &nbsp;
                            <form class="text-center" method="post" class="user" action="{{route('loginproses')}}">
                                @csrf
                                <div class="mb-3"><input class="form-control" type="text" name="username" placeholder="Username"></div>
                                <div class="input-group mb-3">
                                    <input class="form-control" type="password" name="password" placeholder="Password" id="password">
                                    <div class="input-group-addon">
                                        <i id="eye" class="bi bi-eye-slash" onclick="showPass()"></i>
                                    </div>
                                </div>
                                <div class="mb-3"><button class="btn btn-primary w-100 d-block" type="submit">Masuk</button></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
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
    </script>
@endsection