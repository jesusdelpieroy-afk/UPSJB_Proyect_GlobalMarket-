@extends('template.administrador')

@section('title', 'Productos y stock')
@section('name_section', 'Productos y stock')
@section('description', 'Nuevo registro')
@section('item_section', 'Nuevo registro')
@section('section', 'Productos y stock')
@section('module', 'Gestión')

@section('content')
<div class="panel-card">
  <div class="ph"><div><h2>Nuevo · Productos y stock</h2></div></div>
  <form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      @include('gestion.productos.form')
  </form>
</div>
@endsection
