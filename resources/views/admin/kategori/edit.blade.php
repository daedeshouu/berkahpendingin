@extends('layouts.app')

@section('content')
    <div class="container">
        <section class="page-head">
            <div class="shop-crumb">Admin / Kategori / Edit</div>
            <h1 class="page-title">Edit Kategori</h1>
        </section>

        <form action="{{ route('admin.kategori.update', $kategori) }}" method="POST" class="panel form-panel">
            @csrf
            @method('PUT')
            @include('admin.kategori._form')
        </form>
    </div>
@endsection