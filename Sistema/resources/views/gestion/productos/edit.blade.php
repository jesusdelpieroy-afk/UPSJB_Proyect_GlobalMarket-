@extends('template.administrador')

@section('title', 'Productos y stock')
@section('name_section', 'Productos y stock')
@section('description', 'Actualizar registro')
@section('item_section', 'Actualizar registro')
@section('section', 'Productos y stock')
@section('module', 'Gestión')

@section('content')
<div class="panel-card">
  <div class="ph"><div><h2>Editar · Productos y stock</h2></div></div>
  <form action="{{ route('productos.update', $producto->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      @include('gestion.productos.form')
  </form>
</div>
@endsection
