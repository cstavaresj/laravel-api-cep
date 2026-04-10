<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ViaCepService
{
    /**
     * Busca endereço pelo CEP na API ViaCEP.
     * Utiliza cache em arquivo para evitar requisições repetidas.
     *
     * @param string $cep CEP no formato XXXXX-XXX ou XXXXXXXXX
     * @return array|null Dados do endereço ou null se não encontrado
     */
    public function buscarPorCep(string $cep): ?array
    {
        $cep = preg_replace('/\D/', '', $cep);

        if (strlen($cep) !== 8) {
            return null;
        }

        $cacheKey = 'cep_' . $cep;

        return Cache::remember($cacheKey, 86400, function () use ($cep) {
            try {
                $response = Http::withoutVerifying()->timeout(10)
                    ->get("https://viacep.com.br/ws/{$cep}/json/");

                if ($response->successful()) {
                    $data = $response->json();

                    // ViaCEP retorna {"erro": true} quando CEP não existe
                    if (isset($data['erro']) && $data['erro'] === true) {
                        return null;
                    }

                    return $data;
                }
            } catch (\Exception $e) {
                report($e);
            }

            return null;
        });
    }

    /**
     * Busca CEP(s) pelo endereço na API ViaCEP (busca reversa).
     *
     * @param string $uf Sigla do estado (2 caracteres)
     * @param string $cidade Nome da cidade
     * @param string $logradouro Nome da rua/avenida (mínimo 3 caracteres)
     * @return array|null Lista de endereços encontrados ou null
     */
    public function buscarPorEndereco(string $uf, string $cidade, string $logradouro): ?array
    {
        $uf = Str::upper(trim($uf));
        $cidade = trim($cidade);
        $logradouro = trim($logradouro);

        if (strlen($uf) !== 2 || strlen($cidade) < 3 || strlen($logradouro) < 3) {
            return null;
        }

        $cacheKey = 'endereco_' . Str::slug("{$uf}_{$cidade}_{$logradouro}", '_');

        return Cache::remember($cacheKey, 86400, function () use ($uf, $cidade, $logradouro) {
            try {
                $cidadeEncoded = rawurlencode($cidade);
                $logradouroEncoded = rawurlencode($logradouro);

                $response = Http::withoutVerifying()->timeout(10)
                    ->get("https://viacep.com.br/ws/{$uf}/{$cidadeEncoded}/{$logradouroEncoded}/json/");

                if ($response->successful()) {
                    $data = $response->json();

                    if (empty($data)) {
                        return null;
                    }

                    return $data;
                }
            } catch (\Exception $e) {
                report($e);
            }

            return null;
        });
    }
}
