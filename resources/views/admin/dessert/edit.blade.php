@extends('layouts.admin')
@section('title', 'Edit Dessert')
@section('content')
<div class="panel">
    <form method="POST" action="{{ route('admin.dessert.update', $dessert) }}" enctype="multipart/form-data" novalidate>
        @csrf @method('PUT')
        @include('admin.dessert._form')
    </form>
</div>
@endsection
