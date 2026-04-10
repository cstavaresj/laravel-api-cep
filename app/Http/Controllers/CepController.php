<?php

namespace App\Http\Controllers;

use App\Services\GeocodingService;
use App\Services\ViaCepService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CepController extends Controller
{
    public function __construct(
        private readonly ViaCepService $viaCep,
        private readonly GeocodingService $geocoding,
    ) {}

    /**
     * Exibe a página principal.
     */
    public function index()
    {
        return view('cep.index');
    }

    /**
     * Busca endereço pelo CEP via ViaCEP (AJAX).
     */
    public function buscarPorCep(Request $request): JsonResponse
    {
        $request->validate([
            'cep' => ['required', 'string', 'regex:/^\d{5}-?\d{3}$/'],
        ], [
            'cep.required' => 'O CEP é obrigatório.',
            'cep.regex' => 'Formato de CEP inválido. Use XXXXX-XXX.',
        ]);

        $cep = preg_replace('/\D/', '', $request->input('cep'));
        $cacheKey = 'cep_' . $cep;
        $fromCache = Cache::has($cacheKey);

        $resultado = $this->viaCep->buscarPorCep($cep);

        if ($resultado === null) {
            return response()->json([
                'success' => false,
                'message' => 'CEP não encontrado.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $resultado,
            'from_cache' => $fromCache,
        ]);
    }

    /**
     * Busca CEP(s) pelo endereço via ViaCEP (AJAX).
     */
    public function buscarPorEndereco(Request $request): JsonResponse
    {
        $request->validate([
            'uf' => ['required', 'string', 'size:2'],
            'cidade' => ['required', 'string', 'min:3'],
            'logradouro' => ['required', 'string', 'min:3'],
        ], [
            'uf.required' => 'A UF é obrigatória.',
            'uf.size' => 'A UF deve ter 2 caracteres.',
            'cidade.required' => 'A cidade é obrigatória.',
            'cidade.min' => 'A cidade deve ter pelo menos 3 caracteres.',
            'logradouro.required' => 'O logradouro é obrigatório.',
            'logradouro.min' => 'O logradouro deve ter pelo menos 3 caracteres.',
        ]);

        $uf = strtoupper(trim($request->input('uf')));
        $cidade = trim($request->input('cidade'));
        $logradouro = trim($request->input('logradouro'));

        $cacheKey = 'endereco_' . \Illuminate\Support\Str::slug("{$uf}_{$cidade}_{$logradouro}", '_');
        $fromCache = Cache::has($cacheKey);

        $resultado = $this->viaCep->buscarPorEndereco($uf, $cidade, $logradouro);

        if ($resultado === null) {
            return response()->json([
                'success' => false,
                'message' => 'Nenhum endereço encontrado para os dados informados.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $resultado,
            'from_cache' => $fromCache,
        ]);
    }

    /**
     * Geocodificação: endereço → coordenadas (AJAX).
     */
    public function geocode(Request $request): JsonResponse
    {
        $request->validate([
            'endereco' => ['required', 'string', 'min:5'],
        ]);

        $resultado = $this->geocoding->geocode($request->input('endereco'));

        if ($resultado === null) {
            return response()->json([
                'success' => false,
                'message' => 'Não foi possível obter as coordenadas para este endereço.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $resultado,
        ]);
    }

    /**
     * Geocodificação reversa: coordenadas → endereço (AJAX).
     */
    public function reverseGeocode(Request $request): JsonResponse
    {
        $request->validate([
            'lat' => ['required', 'numeric', 'between:-34,5.3'],
            'lon' => ['required', 'numeric', 'between:-74,-32'],
        ], [
            'lat.between' => 'Latitude fora dos limites do Brasil.',
            'lon.between' => 'Longitude fora dos limites do Brasil.',
        ]);

        $resultado = $this->geocoding->reverseGeocode(
            (float) $request->input('lat'),
            (float) $request->input('lon'),
        );

        if ($resultado === null) {
            return response()->json([
                'success' => false,
                'message' => 'Não foi possível obter o endereço para estas coordenadas.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $resultado,
        ]);
    }
}
