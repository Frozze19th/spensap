@extends('template')
@section('main')    
<div class="card" style="text-align: center">
    <div class="card-body">
        <h4 class="card-title">Struktur Organisasi SMP</h4>
        <h6 class="text-muted mb-2 card-subtitle">Subtitle</h6>
        <img src="https://cdn.bootstrapstudio.io/placeholders/1400x800.png" class="card-img-top" alt="Profile Picture">
        @foreach ($docs as $d)
        <object data="{{asset('docs/'.$d->link)}}" type="application/pdf" width="100%" height="800px"> 
            <p>It appears you don't have a PDF plugin for this browser. o biggie... you can<a href="{{asset('docs/'.$d->link)}}">click here to download the PDF file.</a></p>  
        </object>
        <p class="card-text">Nullam id dolor id nibh ultricies vehicula ut id elit. Cras justo odio, dapibus ac facilisis in, egestas eget quam. Donec id elit non mi porta gravida at eget metus.</p><a class="card-link" href="#">Link</a><a class="card-link" href="#">Link</a>
        @endforeach
    </div>
</div>
@endsection