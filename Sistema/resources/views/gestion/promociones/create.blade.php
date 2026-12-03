@extends('template.administrador')

@section('title', 'Promociones')
@section('name_section', 'Promociones')
@section('description', 'Nuevo registro')
@section('item_section', 'Nuevo registro')
@section('section', 'Promociones')
@section('module', 'Gestión')

@section('content')
<div class="panel-card">
  <div class="ph"><div><h2>Nuevo · Promociones</h2></div></div>
  <form action="{{ route('promociones.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      @include('gestion.promociones.form')
  </form>
</div>
@endsection
