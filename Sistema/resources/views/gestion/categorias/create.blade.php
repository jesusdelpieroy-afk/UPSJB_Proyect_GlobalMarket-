@extends('template.administrador')

@section('title', 'Categorías')
@section('name_section', 'Categorías')
@section('description', 'Nuevo registro')
@section('item_section', 'Nuevo registro')
@section('section', 'Categorías')
@section('module', 'Gestión')

@section('content')
<div class="panel-card">
  <div class="ph"><div><h2>Nuevo · Categorías</h2></div></div>
  <form action="{{ route('categorias.store') }}" method="POST">
      @csrf
      @include('gestion.categorias.form')
  </form>
</div>
@endsection
