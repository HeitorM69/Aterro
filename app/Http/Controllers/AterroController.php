<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AterroController extends Controller
{
    public function calculosCaminhao(Request $request)
    {
        // Recupera os dados do formulário
        $pesoBruto = $request->input('pesoBruto');
        $tara = $request->input('tara');
        $valorTonelada = $request->input('valorTonelada');

        // Lógica de cálculo
        $pesoLiquido = $pesoBruto - $tara;
        $totalLiquido = $pesoLiquido * $valorTonelada;

        // Retorna a view com os resultados
        return view('view_calculos', compact('pesoLiquido', 'totalLiquido'));
    }
}