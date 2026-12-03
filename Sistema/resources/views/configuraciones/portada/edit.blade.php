@extends('template.administrador')

@section('title', 'Portada')
@section('name_section', 'Portada')
@section('description', 'Título, texto y fotos que verán tus clientes al entrar')
@section('item_section', 'Inicio')
@section('section', 'Portada')
@section('module', 'Configuraciones')

@section('content')
<div class="panel-card">
  <div class="ph"><div><h2>Portada de la tienda</h2><p class="sub">Los cambios se ven al instante en la tienda.</p></div></div>
  <form method="POST" action="{{ route('portada.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row g-3">
      <div class="col-12">
        <label class="form-label" for="portada_titulo">Título principal</label>
        <input id="portada_titulo" name="portada_titulo" class="form-control @error('portada_titulo') is-invalid @enderror" maxlength="80" value="{{ old('portada_titulo', $ajuste->portada_titulo) }}">
        @error('portada_titulo')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
      </div>
      <div class="col-12">
        <label class="form-label" for="portada_texto">Texto</label>
        <textarea id="portada_texto" name="portada_texto" class="form-control @error('portada_texto') is-invalid @enderror" rows="3" maxlength="260">{{ old('portada_texto', $ajuste->portada_texto) }}</textarea>
        @error('portada_texto')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
      </div>
      @foreach ([1 => 'Foto principal', 2 => 'Foto secundaria'] as $n => $etq)
      <div class="col-md-6">
        <label class="form-label" for="imagen{{ $n }}">{{ $etq }}</label>
        <div class="img-drop">
          <img id="prev{{ $n }}" src="{{ $ajuste->portadaUrl($n) }}" alt="">
          <div>
            <input id="imagen{{ $n }}" name="imagen{{ $n }}" type="file" accept="image/*" class="form-control form-control-sm"
                   onchange="if(this.files[0])document.getElementById('prev{{ $n }}').src=URL.createObjectURL(this.files[0])">
            @error('imagen'.$n)<div class="text-primary small">{{ $message }}</div>@enderror
            <div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="original{{ $n }}" value="1" id="original{{ $n }}"><label class="form-check-label small" for="original{{ $n }}">Usar foto original del local</label></div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
    <button class="btn btn-primary mt-3" type="submit">Guardar portada</button>
  </form>
</div>
@endsection
