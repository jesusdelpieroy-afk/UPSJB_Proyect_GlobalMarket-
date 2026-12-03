@extends('template.administrador')

@section('title', 'Usuarios')
@section('name_section', 'Usuarios')
@section('description', 'Nuevo registro')
@section('item_section', 'Nuevo registro')
@section('section', 'Usuarios')
@section('module', 'Configuraciones')

@section('content')
<div class="panel-card">
  <div class="ph"><div><h2>Nuevo · Usuarios</h2></div></div>
  <form action="{{ route('usuarios.store') }}" method="POST">
      @csrf
      @include('configuraciones.usuarios.form')
  </form>
</div>
@endsection
