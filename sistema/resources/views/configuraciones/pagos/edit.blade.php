@extends('template.administrador')

@section('title', 'Métodos de pago')
@section('name_section', 'Métodos de pago')
@section('description', 'Editar método')
@section('item_section', 'Editar método')
@section('section', 'Métodos de pago')
@section('module', 'Configuraciones')

@section('content')
<div class="panel-card">
  <div class="ph"><div><h2>Editar método de pago</h2></div></div>
  <form action="{{ route('pagos.update', $pago->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      @include('configuraciones.pagos.form')
  </form>
</div>
@endsection
