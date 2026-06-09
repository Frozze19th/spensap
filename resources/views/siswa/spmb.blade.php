@extends('template')
@section('main') 
<div class="container">
    <div class="card border-0" style="text-align: center;">
    <h1>SPMB SMP N 1 Pecalungan</h1>
        <div class="card-body">
            <h2 style="text-align: left;">Informasi SPMB</h2>
            <div style="position:relative;">
                <iframe src="https://spmb.batangkab.go.id/" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                <a href="https://spmb.batangkab.go.id/" style="position:absolute; top:0; left:0; display:inline-block; width:100%; height:450px; z-index:5;" target="_blank"></a>
            </div>
            <div>
                <h2 style="text-align: left;">Daftar Peserta SPMB SMP N 1 Pecalungan</h2>
                <p style="text-align: left;"><strong>Tahun 2026/2027</strong></p>
                <iframe src="https://docs.google.com/spreadsheets/d/e/2PACX-1vTg9eGF79gWMDL_z9UodS7tfqvPnaOaML0Xhpw5VuCJCyh6WdGJI1xZwXU57COR2khgzSfeJH8dBXEZ/pubhtml?widget=true&amp;headers=false" width="100%" style="border:none;overflow:hidden;height:500px;" loading="lazy"></iframe>
            </div>
        </div>
    </div>
</div>   
@endsection