<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class GeocodingService
{
    private const NOMINATIM_BASE = 'https://nominatim.openstreetmap.org';
    private const USER_AGENT = 'ConsultaCEP-Laravel/1.0 (educational project)';

    /**
     * Converte um endereço em coordenadas geográficas (lat/lon).
     * Restrito ao Brasil (countrycodes=br).
     *
     * @param string $endereco Endereço completo para buscar
     * @return array|null ['lat' => float, 'lon' => float, 'display_name' => string] ou null
     */
    public function geocode(string $endereco): ?array
    {
        $endereco = trim($endereco);

        if (empty($endereco)) {
            return null;
        }

        $cacheKey = 'geo_' . Str::slug($endereco, '_');

        return Cache::remember($cacheKey, 86400, function () use ($endereco) {
            try {
                $response = Http::withoutVerifying()->timeout(10)
                    ->withHeaders([
                        'User-Agent' => self::USER_AGENT,
                        'Accept-Language' => 'pt-BR,pt',
                    ])
                    ->get(self::NOMINATIM_BASE . '/search', [
                        'q' => $endereco,
                        'format' => 'jsonv2',
                        'countrycodes' => 'br',
                        'limit' => 1,
                        'addressdetails' => 1,
                    ]);

                if ($response->successful()) {
                    $data = $response->json();

                    if (!empty($data) && isset($data[0])) {
                        return [
                            'lat' => (float) $data[0]['lat'],
                            'lon' => (float) $data[0]['lon'],
                            'display_name' => $data[0]['display_name'] ?? '',
                        ];
                    }
                }
            } catch (\Exception $e) {
                report($e);
            }

            return null;
        });
    }

    /**
     * Converte coordenadas geográficas em endereço (geocodificação reversa).
     * Restrito ao Brasil.
     *
     * @param float $lat Latitude
     * @param float $lon Longitude
     * @return array|null Dados do endereço ou null
     */
    public function reverseGeocode(float $lat, float $lon): ?array
    {
        // Validação básica de coordenadas dentro do Brasil
        if ($lat < -34.0 || $lat > 5.3 || $lon < -74.0 || $lon > -32.0) {
            return null;
        }

        $cacheKey = 'rgeo_' . Str::slug("{$lat}_{$lon}", '_');

        return Cache::remember($cacheKey, 86400, function () use ($lat, $lon) {
            try {
                $response = Http::withoutVerifying()->timeout(10)
                    ->withHeaders([
                        'User-Agent' => self::USER_AGENT,
                        'Accept-Language' => 'pt-BR,pt',
                    ])
                    ->get(self::NOMINATIM_BASE . '/reverse', [
                        'lat' => $lat,
                        'lon' => $lon,
                        'format' => 'jsonv2',
                        'addressdetails' => 1,
                        'zoom' => 18,
                    ]);

                if ($response->successful()) {
                    $data = $response->json();

                    if (!empty($data) && isset($data['address'])) {
                        $address = $data['address'];

                        return [
                            'display_name' => $data['display_name'] ?? '',
                            'lat' => (float) $data['lat'],
                            'lon' => (float) $data['lon'],
                            'logradouro' => $address['road'] ?? $address['pedestrian'] ?? '',
                            'bairro' => $address['suburb'] ?? $address['neighbourhood'] ?? '',
                            'cidade' => $address['city'] ?? $address['town'] ?? $address['village'] ?? '',
                            'uf' => $this->getUfFromState($address['state'] ?? ''),
                            'estado' => $address['state'] ?? '',
                            'postcode' => $address['postcode'] ?? '',
                        ];
                    }
                }
            } catch (\Exception $e) {
                report($e);
            }

            return null;
        });
    }

    /**
     * Converte nome do estado brasileiro em sigla UF.
     */
    private function getUfFromState(string $state): string
    {
        $map = [
            'Acre' => 'AC', 'Alagoas' => 'AL', 'Amapá' => 'AP', 'Amazonas' => 'AM',
            'Bahia' => 'BA', 'Ceará' => 'CE', 'Distrito Federal' => 'DF',
            'Espírito Santo' => 'ES', 'Goiás' => 'GO', 'Maranhão' => 'MA',
            'Mato Grosso' => 'MT', 'Mato Grosso do Sul' => 'MS', 'Minas Gerais' => 'MG',
            'Pará' => 'PA', 'Paraíba' => 'PB', 'Paraná' => 'PR', 'Pernambuco' => 'PE',
            'Piauí' => 'PI', 'Rio de Janeiro' => 'RJ', 'Rio Grande do Norte' => 'RN',
            'Rio Grande do Sul' => 'RS', 'Rondônia' => 'RO', 'Roraima' => 'RR',
            'Santa Catarina' => 'SC', 'São Paulo' => 'SP', 'Sergipe' => 'SE',
            'Tocantins' => 'TO',
        ];

        return $map[$state] ?? '';
    }
}
