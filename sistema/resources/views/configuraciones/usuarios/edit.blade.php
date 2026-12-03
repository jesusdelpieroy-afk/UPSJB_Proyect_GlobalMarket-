@extends('template.administrador')

@section('title', 'Usuarios')
@section('name_section', 'Usuarios')
@section('description', 'Actualizar registro')
@section('item_section', 'Actualizar registro')
@section('section', 'Usuarios')
@section('module', 'Configuraciones')

@section('content')
<div class="panel-card">
  <div class="ph"><div><h2>Editar · Usuarios</h2></div></div>
  <form action="{{ route('usuarios.update', $usuario->id) }}" method="POST">
      @csrf
      @method('PUT')
      @include('configuraciones.usuarios.form')
  </form>
</div>
@endsection
