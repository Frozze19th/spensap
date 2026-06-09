@extends('template')
@section('main') 
<div class="container">
    <div class="card border-0" style="text-align: center;">
    <h1>SMP N 1 Pecalungan</h1>
        <div class="card-body">
            <h4 class="text-muted mb-2 card-subtitle">Tentang</h4>
            <p class="card-text">Alamat: Desa Pecalungan, Kecamatan Pecalungan</p>
            <p class="card-text">Batang – Jawa Tengah – Indonesia</p>
            <p class="card-text">Kode Pos : 51262</p>
            <p class="card-text">Telepon : (0285) 4488838</p>
            <p class="card-text">Posmail : smpn1pecalugan@yahoo.co.id</p>
            <p class="card-text">Website : blank</p>
            <p class="card-text">Administrator : blank</p>
        </div>
    </div>
    <h1>Lokasi G-map</h1><iframe allowfullscreen="" frameborder="0" sandbox="allow-scripts" loading="lazy" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d23057.871725858313!2d109.84166690634916!3d-7.00271980586776!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e70126a68a2243f%3A0x804432ddc481a0ad!2sSMP%20Negeri%201%20Pecalungan!5e0!3m2!1sid!2sid!4v1775011818520!5m2!1sid!2sid" width="100%" height="750" loading="lazy"></iframe>
    <h1>Denah SMP N 1 Pecalungan</h1>
    @foreach ($docs as $d)
        <object data="{{asset('docs/'.$d->link)}}" width="100%" height="800px"> 
            <p>Sepertinya dokumen ini tidak dapat dibuka oleh perangkat anda <a href="{{asset('docs/'.$d->link)}}">klik link ini untuk mengunduh file</a></p>  
        </object>
    @endforeach
</div>   
@endsection