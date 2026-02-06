@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Gagal!</strong> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="form-group mb-2">
                <a href="{{url('kategori-items')}}" class="btn btn-secondary">Kembali ke Daftar Kategori</a>
            </div>
            
            <div class="card">
                <div class="card-header">Detail Kategori</div>

                <div class="card-body">
                    <table class="table">
                        <tr>
                            <th width="30%">Nama Kategori</th>
                            <td>: {{$data->nama}}</td>
                        </tr>
                        <tr>
                            <th>Kode Kategori</th>
                            <td>: {{$data->kode}}</td>
                        </tr>
                    </table>
                    
                    <hr>
                    <h6>Daftar Item Terkait:</h6>
                    <ul>
                        @foreach($data->items as $item)
                            <li>{{ $item->nama }} ({{ $item->kode }})</li>
                        @endforeach
                    </ul>

                    <div class="mt-3">
                        <a class="btn btn-info" href="{{url('kategori-items/form/edit')}}/{{$data->id}}">Edit</a>
                        <a class="btn btn-danger" href="{{url('kategori-items/delete')}}/{{$data->id}}" 
                           onclick="return confirm('Yakin ingin menghapus kategori ini?');">
                           Delete
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection