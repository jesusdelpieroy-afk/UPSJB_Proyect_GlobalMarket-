@extends('template.administrador')

@section('title', 'Promociones')
@section('name_section', 'Promociones')
@section('description', 'Actualizar registro')
@section('item_section', 'Actualizar registro')
@section('section', 'Promociones')
@section('module', 'Gestión')

@section('content')
<div class="panel-card">
  <div class="ph"><div><h2>Editar · Promociones</h2></div></div>
  <form action="{{ route('promociones.update', $promocion->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      @include('gestion.promociones.form')
  </form>
</div>
@endsection
