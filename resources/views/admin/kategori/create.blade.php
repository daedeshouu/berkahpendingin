@extends('layouts.app')

@section('content')
    <div class="container">
        <section class="page-head">
            <div class="shop-crumb">Admin / Kategori / Tambah</div>
            <h1 class="page-title">Tambah Kategori</h1>
        </section>

        <form action="{{ route('admin.kategori.store') }}" method="POST" class="panel form-panel">
            @csrf
            @include('admin.kategori._form')
        </form>
    </div>
@endsection