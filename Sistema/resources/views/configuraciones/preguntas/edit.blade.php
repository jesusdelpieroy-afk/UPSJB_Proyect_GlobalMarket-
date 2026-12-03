@extends('template.administrador')

@section('title', 'Preguntas frecuentes')
@section('name_section', 'Preguntas frecuentes')
@section('description', 'Actualizar registro')
@section('item_section', 'Actualizar registro')
@section('section', 'Preguntas frecuentes')
@section('module', 'Configuraciones')

@section('content')
<div class="panel-card">
  <div class="ph"><div><h2>Editar · Preguntas frecuentes</h2></div></div>
  <form action="{{ route('preguntas.update', $pregunta->id) }}" method="POST">
      @csrf
      @method('PUT')
      @include('configuraciones.preguntas.form')
  </form>
</div>
@endsection
