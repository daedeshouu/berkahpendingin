@extends('layouts.app')

@section('content')
    <div class="container">
        <section class="page-head">
            <div class="shop-crumb">Admin / Produk / Tambah</div>
            <h1 class="page-title">Tambah Produk</h1>
        </section>

        <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data"
            class="panel form-panel">
            @csrf
            @include('admin.produk._form')
        </form>
    </div>
@endsection