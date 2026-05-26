@extends('template')
@section('main')    
    <div class="row register-form">
        <div class="col col-md-8 offset-md-2">
            <form class="custom-form" method="POST" action="{{route('tambahberita')}}" enctype="multipart/form-data">
                @csrf
                <h1>Pengisian Berita</h1>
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
                    <div class="col col-sm-4 label-column"><label class="col-form-label" for="kategori">Kategori</label></div>
                    <div class="col col-sm-6 input-column"><input class="form-control" type="text" name="kategori" placeholder="Berita/Pengumuman"></div>
                </div>
                <div class="row form-group">
                    <div class="col col-sm-4 label-column"><label class="col-form-label" for="gambar">Gambar</label></div>
                    <div class="col col-sm-6 input-column"><input class="form-control-file" type="file" name="gambar"></div>
                    <div class="col col-sm-7 label-column"><small class="form-text text-muted">Bagian input gambar tidak harus di isi</small></div>
                </div>
                <div class="row form-group">
                    <div class="col col-sm-4 label-column"><label class="col-form-label" for="repeat-pawssword-input-field">Isi berita</label></div>
                    <div class="col col-sm-6 input-column"><input type="hidden" name="isi"><div class="text-dark" style="height:500px" id="editor"></div></div>
                </div>
                <div class="row form-group">
                    <div class="col col-sm-4 label-column"><label class="col-form-label" for="gambar">File 1</label></div>
                    <div class="col col-sm-6 input-column"><input class="form-control-file" type="file" name="file1"></div>
                    <div class="col col-sm-10 label-column"><small class="form-text text-muted">Bagian input file 1 jika ada, tolong hanya diisi dengan foto, video, atau file berbentuk pdf</small></div>
                </div>
                <div class="row form-group">
                    <div class="col col-sm-4 label-column"><label class="col-form-label" for="gambar">File 2</label></div>
                    <div class="col col-sm-6 input-column"><input class="form-control-file" type="file" name="file2"></div>
                    <div class="col col-sm-10 label-column"><small class="form-text text-muted">Bagian input file 2 jika ada, tolong hanya diisi dengan foto, video, atau file berbentuk pdf</small></div>
                </div>
                <div class="row form-group">
                    <div class="col col-sm-4 label-column"><label class="col-form-label" for="gambar">File 3</label></div>
                    <div class="col col-sm-6 input-column"><input class="form-control-file" type="file" name="file3"></div>
                    <div class="col col-sm-10 label-column"><small class="form-text text-muted">Bagian input file 3 jika ada, tolong hanya diisi dengan foto, video, atau file berbentuk pdf</small></div>
                </div>
                <button class="btn btn-light submit-button" type="submit" value="Upload">Simpan</button>
            </form>
            <script>
                const quill = new Quill('#editor', {
                theme: 'snow'
                });
                quill.on('text-change', function(delta, oldDelta, source) {
                document.querySelector("input[name='isi']").value = quill.root.innerHTML;
                });
            </script>
        </div>
    </div>
@endsection