<div class="grid">
  <div><label>Cliente / empresa</label><input name="cliente" value="{{ old('cliente') }}" required></div>
  <div><label>Contacto (nombre o correo)</label><input name="contacto" value="{{ old('contacto') }}"></div>
  <div><label>Servicio recibido</label><input name="servicio" value="{{ old('servicio') }}" placeholder="Calibración de manómetros"></div>
</div>
@foreach(['calidad' => 'Calidad del servicio', 'plazo' => 'Cumplimiento del plazo de entrega', 'atencion' => 'Atención y trato recibido', 'recomendaria' => 'Nos recomendaría a otras empresas'] as $k => $n)
<label>{{ $n }} (1 = muy mala, 5 = excelente)</label>
<div class="nota">@for($i = 1; $i <= 5; $i++)<label><input type="radio" name="{{ $k }}" value="{{ $i }}" @checked(old($k) == $i) required> {{ $i }}</label>@endfor</div>
@endforeach
<label>Comentarios y sugerencias</label><textarea name="comentarios" rows="3">{{ old('comentarios') }}</textarea>
