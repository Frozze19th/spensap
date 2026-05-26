@extends('template')
@section('main')    
    <div class="container">
        <div class="row mb-5">
            <div class="col-md-8 col-xl-6 text-center mx-auto">
                <h2>Guru dan Staff</h2>
                <p>Daftar guru dan staff SMP Negeri 1 Pecalungan</p>
                @if(Auth::check())
                        <a href="{{route('tambahstaff')}}"class="btn btn-primary">Tambah Guru/Staff Baru</a>
                @else
                @endif
            </div>
        </div>
        <div class="row mb-5">
            <div class="col-md-8 col-xl-6 text-center mx-auto">
                <h2>Kepala Sekolah</h2>
                <p>Kepala Sekolah SMP Negeri 1 Pecalungan</p>
            </div>
        </div>
        @foreach ($kepala as $k)
        <div class="row gy-4 row-cols-1 row-cols-md-2 row-cols-xl-3">
            <div class="col">
                <p hidden>{{$k->id_staff}}</p>
            </div>
            <div class="col">
                <div class="card"><a class="link-underline link-underline-opacity-0" href="{{route('detailstaff',$k->id_staff)}}">
                    @isset($k->gambar)
                        <img class="object-fit-cover card-img-top w-100 d-block" style="height: 300px;" src="{{asset('staff/'.$k->gambar)}}">
                    @endisset
                    @empty($k->gambar)
                        <img class="object-fit-cover card-img-top w-100 d-block" style="height: 300px;" src="https://cdn.bootstrapstudio.io/placeholders/1400x800.png">
                    @endempty
                    <div class="card-body p-4">
                        <p class="text-primary mb-0 card-text">{{$k->status}}</p>
                        <h4 class="card-title text-dark">{{$k->nama}}</h4>
                        <div>&nbsp;</div>
                        <div class="row text-black">
                            <div class="col-4">NIP</div>
                            <div class="col-1">:</div>
                            <div class="col-7 text-left">{{$k->nip}}</div>
                        </div>
                        <div class="row text-black">
                            <div class="col-4">NUPTK</div>
                            <div class="col-1">:</div>
                            <div class="col-7 text-left">{{$k->nuptk}}</div>
                        </div>
                        <div class="row text-black">
                            <div class="col-4">Pelajaran</div>
                            <div class="col-1">:</div>
                            <div class="col-7 text-left">{{$k->jabatan}}</div>
                        </div>
                        <div class="row text-black">
                            <div class="col-4">Alamat</div>
                            <div class="col-1">:</div>
                            <div class="col-7 text-left">{{$k->alamat}}</div>
                        </div>
                    </div>
                </a></div>
            </div>
            <div class="col">
            </div>
        </div>
        @endforeach
        <div class="row mb-5">
            <div class="col-md-8 col-xl-6 text-center mx-auto">
                <h2>Wakil Kepala Sekolah</h2>
                <p>Wakil Kepala Sekolah SMP Negeri 1 Pecalungan</p>
            </div>
        </div>
        <div class="row gy-4 row-cols-1 row-cols-md-2 row-cols-xl-3 justify-content-center">
            @foreach ($wakil as $w)
            <div class="col">
                <div class="card"><a class="link-underline link-underline-opacity-0" href="{{route('detailstaff',$w->id_staff)}}">
                    @isset($w->gambar)
                        <img class="object-fit-cover card-img-top w-100 d-block" style="height: 300px;" src="{{asset('staff/'.$w->gambar)}}">
                    @endisset
                    @empty($w->gambar)
                        <img class="object-fit-cover card-img-top w-100 d-block" style="height: 300px;" src="https://cdn.bootstrapstudio.io/placeholders/1400x800.png">
                    @endempty
                    <p hidden>{{$w->id_staff}}</p>
                    <div class="card-body p-4">
                        <p class="text-primary mb-0 card-text">{{$w->status}}</p>
                        <h4 class="card-title text-dark">{{$w->nama}}</h4>
                        <div>&nbsp;</div>
                        <div class="row text-black">
                            <div class="col-4">NIP</div>
                            <div class="col-1">:</div>
                            <div class="col-7 text-left">{{$w->nip}}</div>
                        </div>
                        <div class="row text-black">
                            <div class="col-4">NUPTK</div>
                            <div class="col-1">:</div>
                            <div class="col-7 text-left">{{$w->nuptk}}</div>
                        </div>
                        <div class="row text-black">
                            <div class="col-4">Pelajaran</div>
                            <div class="col-1">:</div>
                            <div class="col-7 text-left">{{$w->jabatan}}</div>
                        </div>
                        <div class="row text-black">
                            <div class="col-4">Alamat</div>
                            <div class="col-1">:</div>
                            <div class="col-7 text-left">{{$w->alamat}}</div>
                        </div>
                    </div>
                </a></div>
            </div>
            @endforeach
        </div>
        <div class="row mb-5">
            <div class="col-md-8 col-xl-6 text-center mx-auto">
                <h2>Guru</h2>
                <p>Guru SMP Negeri 1 Pecalungan</p>
            </div>
        </div>
        <div class="row gy-4 row-cols-1 row-cols-md-2 row-cols-xl-3">
            @foreach ($guru as $g)
            <div class="col">
                <div class="card"><a class="link-underline link-underline-opacity-0" href="{{route('detailstaff',$g->id_staff)}}">
                    @isset($g->gambar)
                        <img class="object-fit-cover card-img-top w-100 d-block" style="height: 300px;" src="{{asset('staff/'.$g->gambar)}}">
                    @endisset
                    @empty($g->gambar)
                        <img class="object-fit-cover card-img-top w-100 d-block" style="height: 300px;" src="https://cdn.bootstrapstudio.io/placeholders/1400x800.png">
                    @endempty
                    <p hidden>{{$g->id_staff}}</p>
                    <div class="card-body p-4">
                        <p class="text-primary mb-0 card-text">{{$g->status}}</p>
                        <h4 class="card-title text-dark">{{$g->nama}}</h4>
                        <div>&nbsp;</div>
                        <div class="row text-black">
                            <div class="col-4">NIP</div>
                            <div class="col-1">:</div>
                            <div class="col-7 text-left">{{$g->nip}}</div>
                        </div>
                        <div class="row text-black">
                            <div class="col-4">NUPTK</div>
                            <div class="col-1">:</div>
                            <div class="col-7 text-left">{{$g->nuptk}}</div>
                        </div>
                        <div class="row text-black">
                            <div class="col-4">Pelajaran</div>
                            <div class="col-1">:</div>
                            <div class="col-7 text-left">{{$g->jabatan}}</div>
                        </div>
                        <div class="row text-black">
                            <div class="col-4">Alamat</div>
                            <div class="col-1">:</div>
                            <div class="col-7 text-left">{{$g->alamat}}</div>
                        </div>
                    </div>
                </a></div>
            </div>
            @endforeach
        </div>
        <div class="row mb-5">
            <div class="col-md-8 col-xl-6 text-center mx-auto">
                <h2>Staff</h2>
                <p>Staff SMP Negeri 1 Pecalungan</p>
            </div>
        </div>
        <div class="row gy-4 row-cols-1 row-cols-md-2 row-cols-xl-3">
            @foreach ($staff as $s)
            <div class="col">
                <div class="card"><a class="link-underline link-underline-opacity-0" href="{{route('detailstaff',$s->id_staff)}}">
                    @isset($s->gambar)
                        <img class="object-fit-cover card-img-top w-100 d-block" style="height: 300px;" src="{{asset('staff/'.$s->gambar)}}">
                    @endisset
                    @empty($s->gambar)
                        <img class="object-fit-cover card-img-top w-100 d-block" style="height: 300px;" src="https://cdn.bootstrapstudio.io/placeholders/1400x800.png">
                    @endempty
                    <p hidden>{{$s->id_staff}}</p>
                    <div class="card-body p-4">
                        <p class="text-primary mb-0 card-text">{{$s->status}}</p>
                        <h4 class="card-title text-dark">{{$s->nama}}</h4>
                        <div>&nbsp;</div>
                        <div class="row text-black">
                            <div class="col-4">NIP</div>
                            <div class="col-1">:</div>
                            <div class="col-7 text-left">{{$s->nip}}</div>
                        </div>
                        <div class="row text-black">
                            <div class="col-4">NUPTK</div>
                            <div class="col-1">:</div>
                            <div class="col-7 text-left">{{$s->nuptk}}</div>
                        </div>
                        <div class="row text-black">
                            <div class="col-4">Jabatan</div>
                            <div class="col-1">:</div>
                            <div class="col-7 text-left">{{$s->jabatan}}</div>
                        </div>
                        <div class="row text-black">
                            <div class="col-4">Alamat</div>
                            <div class="col-1">:</div>
                            <div class="col-7 text-left">{{$s->alamat}}</div>
                        </div>
                    </div>
                </a></div>
            </div>
            @endforeach
        </div>
    </div>
@endsection