<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Receta · {{ $consulta->paciente->nombreCompleto() }}</title>
    <style>
        @page { size: letter; margin: 1.5cm; }
        * { box-sizing: border-box; }
        body { font-family: system-ui, sans-serif; color: #15283b; margin: 0; background: #f2f6f8; }
        .hoja { max-width: 21.6cm; margin: 1.5rem auto; background: #fff; padding: 2rem 2.25rem; border: 1px solid #dee7eb; border-radius: .75rem; }
        .encabezado { display: flex; justify-content: space-between; gap: 1rem; border-bottom: 3px solid #126759; padding-bottom: 1rem; margin-bottom: 1.25rem; }
        .encabezado h1 { font-size: 1.35rem; margin: 0 0 .25rem; color: #126759; }
        .encabezado p, .medico p { margin: 0; font-size: .85rem; color: #46586a; }
        .medico { text-align: right; }
        .medico strong { display: block; font-size: 1rem; color: #15283b; }
        .paciente { display: grid; grid-template-columns: 2fr 1fr 1fr; gap: .5rem 1rem; font-size: .9rem; padding: .75rem 1rem; background: #f2f6f8; border-radius: .5rem; margin-bottom: 1.25rem; }
        .paciente span { display: block; font-size: .7rem; text-transform: uppercase; letter-spacing: .04em; color: #536375; }
        h2 { font-size: .8rem; text-transform: uppercase; letter-spacing: .05em; color: #536375; margin: 1.25rem 0 .35rem; }
        .texto { white-space: pre-line; font-size: 1rem; line-height: 1.5; }
        .indicaciones { min-height: 8rem; font-size: 1.05rem; }
        .signos { font-size: .85rem; color: #46586a; }
        .alerta { font-size: .85rem; color: #8a4b00; }
        .firma { margin-top: 3.5rem; display: flex; justify-content: flex-end; }
        .firma div { width: 16rem; border-top: 1px solid #15283b; text-align: center; padding-top: .35rem; font-size: .85rem; }
        .acciones { max-width: 21.6cm; margin: 1rem auto 0; display: flex; gap: .5rem; justify-content: flex-end; }
        .acciones button, .acciones a { font: inherit; font-weight: 600; padding: .5rem 1rem; border-radius: .5rem; border: 1px solid #126759; background: #126759; color: #fff; cursor: pointer; text-decoration: none; }
        .acciones a { background: #fff; color: #126759; }
        @media print {
            body { background: #fff; }
            .hoja { border: 0; margin: 0; padding: 0; max-width: none; }
            .acciones { display: none; }
        }
    </style>
</head>
<body>
<div class="acciones">
    <a href="{{ route('consultas.show', $consulta) }}">Volver</a>
    <button type="button" onclick="window.print()">Imprimir / guardar PDF</button>
</div>
<article class="hoja">
    <header class="encabezado">
        <div>
            <h1>{{ $clinica->nombre }}</h1>
            @if($clinica->direccion)<p>{{ $clinica->direccion }}</p>@endif
            @if($clinica->telefono)<p>Tel. {{ $clinica->telefono }}</p>@endif
        </div>
        <div class="medico">
            <strong>{{ $consulta->medico->nombre }}</strong>
            @if($consulta->medico->especialidad)<p>{{ $consulta->medico->especialidad }}</p>@endif
            @if($consulta->medico->cedula_profesional)<p>Céd. Prof. {{ $consulta->medico->cedula_profesional }}</p>@endif
        </div>
    </header>

    <section class="paciente">
        <div><span>Paciente</span>{{ $consulta->paciente->nombreCompleto() }}</div>
        <div><span>Edad</span>{{ $consulta->paciente->edad() !== null ? $consulta->paciente->edad().' años' : '—' }}</div>
        <div><span>Fecha</span>{{ $consulta->fecha_hora->format('d/m/Y') }}</div>
    </section>

    @if($s = $consulta->signosVitales)
        <p class="signos">
            @if($s->presion_arterial_sistolica) T/A {{ $s->presion_arterial_sistolica }}/{{ $s->presion_arterial_diastolica }} mmHg · @endif
            @if($s->temperatura) Temp. {{ $s->temperatura }} °C · @endif
            @if($s->pulso) FC {{ $s->pulso }} lpm · @endif
            @if($s->peso) Peso {{ $s->peso }} kg · @endif
            @if($s->talla) Talla {{ $s->talla }} m @endif
        </p>
    @endif
    @if($consulta->paciente->antecedentes?->alergias)
        <p class="alerta"><strong>Alergias:</strong> {{ $consulta->paciente->antecedentes->alergias }}</p>
    @endif

    <h2>Diagnóstico</h2>
    <div class="texto">{{ $consulta->diagnostico }}</div>

    <h2>Tratamiento e indicaciones</h2>
    <div class="texto indicaciones">{{ $consulta->tratamiento ?: 'Sin tratamiento farmacológico indicado.' }}</div>

    <div class="firma"><div>Firma del médico</div></div>
</article>
</body>
</html>
