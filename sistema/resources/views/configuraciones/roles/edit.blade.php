@extends('template.administrador')

@section('title', 'Roles')
@section('name_section', 'Roles')
@section('description', 'Actualizar registro')
@section('item_section', 'Actualizar registro')
@section('section', 'Roles')
@section('module', 'Configuraciones')

@section('content')
<div class="panel-card">
  <div class="ph"><div><h2>Editar · Roles</h2></div></div>
  <form action="{{ route('roles.update', $rol->id) }}" method="POST">
      @csrf
      @method('PUT')
      @include('configuraciones.roles.form')
  </form>
</div>
@endsection
