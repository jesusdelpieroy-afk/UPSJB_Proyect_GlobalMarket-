@extends('template.administrador')

@section('title', 'Métodos de pago')
@section('name_section', 'Métodos de pago')
@section('description', 'Nuevo método')
@section('item_section', 'Nuevo método')
@section('section', 'Métodos de pago')
@section('module', 'Configuraciones')

@section('content')
<div class="panel-card">
  <div class="ph"><div><h2>Nuevo método de pago</h2></div></div>
  <form action="{{ route('pagos.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      @include('configuraciones.pagos.form')
  </form>
</div>
@endsection
