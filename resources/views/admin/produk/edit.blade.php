@extends('layouts.app')

@section('content')
    <div class="container">
        <section class="page-head">
            <div class="shop-crumb">Admin / Produk / Edit</div>
            <h1 class="page-title">Edit Produk</h1>
        </section>

        <form action="{{ route('admin.produk.update', $produk) }}" method="POST" enctype="multipart/form-data"
            class="panel form-panel">
            @csrf
            @method('PUT')
            @include('admin.produk._form')
        </form>
    </div>
@endsection