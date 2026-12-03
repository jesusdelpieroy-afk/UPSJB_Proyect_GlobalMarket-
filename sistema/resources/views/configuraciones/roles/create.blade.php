@extends('template.administrador')

@section('title', 'Roles')
@section('name_section', 'Roles')
@section('description', 'Nuevo registro')
@section('item_section', 'Nuevo registro')
@section('section', 'Roles')
@section('module', 'Configuraciones')

@section('content')
<div class="panel-card">
  <div class="ph"><div><h2>Nuevo · Roles</h2></div></div>
  <form action="{{ route('roles.store') }}" method="POST">
      @csrf
      @include('configuraciones.roles.form')
  </form>
</div>
@endsection
