@extends('template.administrador')

@section('title', 'Preguntas frecuentes')
@section('name_section', 'Preguntas frecuentes')
@section('description', 'Nuevo registro')
@section('item_section', 'Nuevo registro')
@section('section', 'Preguntas frecuentes')
@section('module', 'Configuraciones')

@section('content')
<div class="panel-card">
  <div class="ph"><div><h2>Nuevo · Preguntas frecuentes</h2></div></div>
  <form action="{{ route('preguntas.store') }}" method="POST">
      @csrf
      @include('configuraciones.preguntas.form')
  </form>
</div>
@endsection
