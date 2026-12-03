@extends('template.administrador')

@section('title', 'Clientes')
@section('name_section', 'Clientes')
@section('description', 'Actualizar registro')
@section('item_section', 'Actualizar registro')
@section('section', 'Clientes')
@section('module', 'Gestión')

@section('content')
<div class="panel-card">
  <div class="ph"><div><h2>Editar · Clientes</h2></div></div>
  <form action="{{ route('clientes.update', $cliente->id) }}" method="POST">
      @csrf
      @method('PUT')
      @include('gestion.clientes.form')
  </form>
</div>
@endsection
