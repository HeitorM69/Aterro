@extends('layout.site')

@section('conteudo')
    <h2>Entrada de Caminhão</h2>
    <form action="{{ route('calc_tonelagem') }}" method="POST" class="form-aterro">
        @csrf
        
        <div class="form-group">
            <label for="pesoBruto">Peso Bruto (Toneladas):</label>
            <input type="number" step="0.01" name="pesoBruto" id="pesoBruto" required>
        </div>

        <div class="form-group">
            <label for="tara">Tara (*) (Toneladas):</label>
            <input type="number" step="0.01" name="tara" id="tara" placeholder="Peso do caminhão vazio" required>
            <small class="dica">(*) A Tara é o peso do caminhão vazio.</small>
        </div>

        <div class="form-group">
            <label for="valorTonelada">Valor por Tonelada (R$):</label>
            <input type="number" step="0.01" name="valorTonelada" id="valorTonelada" required>
        </div>

        <button type="submit" class="btn-submit">Calcular</button>
    </form>
@endsection