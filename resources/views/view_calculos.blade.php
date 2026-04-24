@extends('layout.site')

@section('conteudo')
    <h2>Resultado do Recebimento</h2>
    
    <div class="resultado-box">
        <p><strong>Peso Líquido:</strong> {{ number_format($pesoLiquido, 2, ',', '.') }} Toneladas</p>
        <p><strong>Total Líquido a Pagar:</strong> R$ {{ number_format($totalLiquido, 2, ',', '.') }}</p>
    </div>
    
    <a href="/tonelagem" class="btn-back">Fazer Novo Cálculo</a>
@endsection