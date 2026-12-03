@extends('template.administrador')

@section('title', 'Categorías')
@section('name_section', 'Categorías')
@section('description', 'Actualizar registro')
@section('item_section', 'Actualizar registro')
@section('section', 'Categorías')
@section('module', 'Gestión')

@section('content')
<div class="panel-card">
  <div class="ph"><div><h2>Editar · Categorías</h2></div></div>
  <form action="{{ route('categorias.update', $categoria->id) }}" method="POST">
      @csrf
      @method('PUT')
      @include('gestion.categorias.form')
  </form>
</div>
@endsection
