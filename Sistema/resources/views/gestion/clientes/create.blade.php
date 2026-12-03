@extends('template.administrador')

@section('title', 'Clientes')
@section('name_section', 'Clientes')
@section('description', 'Nuevo registro')
@section('item_section', 'Nuevo registro')
@section('section', 'Clientes')
@section('module', 'Gestión')

@section('content')
<div class="panel-card">
  <div class="ph"><div><h2>Nuevo · Clientes</h2></div></div>
  <form action="{{ route('clientes.store') }}" method="POST">
      @csrf
      @include('gestion.clientes.form')
  </form>
</div>
@endsection
