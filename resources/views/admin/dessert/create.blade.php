@extends('layouts.admin')
@section('title', 'Tambah Dessert')
@section('content')
<div class="panel">
    <form method="POST" action="{{ route('admin.dessert.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @include('admin.dessert._form')
    </form>
</div>
@endsection
