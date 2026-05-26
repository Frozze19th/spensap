@extends('template')
@section('main')    
<div class="container">
    <h1>Daftar Siswa per Kelas</h1>
    @if(Auth::check())
        <a href="{{route('tambahkelas')}}"class="btn btn-primary">Tambah Kelas</a>
    @else
    @endif
    <!-- Tampilan Kelas 9 -->
    <h4 class="card-title"><strong>Daftar Kelas IX (9)</strong></h4>
    <br>
    <div class="row">
    @foreach ($ix as $ixs)
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">{{$ixs->kelas}}</h4>
                    <p hidden readonly>{{$ixs->id}}</p>
                    <object data="{{asset('siswa/'.$ixs->pdf)}}" type="application/pdf" width="100%" height="800px"> 
                        <p>It appears you don't have a PDF plugin for this browser. o biggie... you can<a href="{{asset('siswa/'.$ixs->pdf)}}">click here to download the PDF file.</a></p>  
                    </object>
                    @if(Auth::check())
                        <a href="{{route('kelasup',$ixs->id)}}"class="btn btn-primary">Ubah {{$ixs->kelas}}</a>
                        <a href="{{route('hapuskelas',$ixs->id)}}"class="btn btn-primary">Hapus {{$ixs->kelas}}</a>
                    @else
                    @endif
                </div>
            </div>
            <br>
        </div>
    @endforeach
    </div>
    <br>
    <!-- Tampilan Kelas 8 -->
    <h4 class="card-title"><strong>Daftar Kelas VIII (8)</strong></h4>
    <br>
    <div class="row">
    @foreach ($viii as $viiis)
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">{{$viiis->kelas}}</h4>
                    <p hidden readonly>{{$viiis->id}}</p>
                    <object data="{{asset('siswa/'.$viiis->pdf)}}" type="application/pdf" width="100%" height="800px"> 
                        <p>It appears you don't have a PDF plugin for this browser. o biggie... you can<a href="{{asset('siswa/'.$viiis->pdf)}}">click here to download the PDF file.</a></p>  
                    </object>
                    @if(Auth::check())
                        <a href="{{route('kelasup',$viiis->id)}}"class="btn btn-primary">Ubah {{$viiis->kelas}}</a>
                        <a href="{{route('hapuskelas',$viiis->id)}}"class="btn btn-primary">Hapus {{$viiis->kelas}}</a>
                    @else
                    @endif
                </div>
            </div>
            <br>
        </div>
    @endforeach
    </div>
    <br>
    <!-- Tampilan Kelas 7 -->
    <h4 class="card-title"><strong>Daftar Kelas VII (7)</strong></h4>
    <br>
    <div class="row">
    @foreach ($vii as $viis)
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">{{$viis->kelas}}</h4>
                    <p hidden readonly>{{$viis->id}}</p>
                    <object data="{{asset('siswa/'.$viis->pdf)}}" type="application/pdf" width="100%" height="800px"> 
                        <p>It appears you don't have a PDF plugin for this browser. o biggie... you can<a href="{{asset('siswa/'.$viis->pdf)}}">click here to download the PDF file.</a></p>  
                    </object>
                    @if(Auth::check())
                        <a href="{{route('kelasup',$viis->id)}}"class="btn btn-primary">Ubah {{$viis->kelas}}</a>
                        <a href="{{route('hapuskelas',$viis->id)}}"class="btn btn-primary">Hapus {{$viis->kelas}}</a>
                    @else
                    @endif
                </div>
            </div>
            <br>
        </div>
    @endforeach
    </div>
</div>
@endsection