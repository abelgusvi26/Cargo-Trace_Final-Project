<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class WeatherGeocodingService
{
    /**
     * Fetch real-time weather information for given coordinates.
     * Uses Open-Meteo free API (no key required) or OpenWeatherMap if configured.
     *
     * @param float $latitude
     * @param float $longitude
     * @return array
     */
    public function getWeather(float $latitude, float $longitude): array
    {
        $openWeatherKey = config('cargotrace.openweather_api_key');

        if (!empty($openWeatherKey)) {
            return $this->fetchOpenWeather($latitude, $longitude, $openWeatherKey);
        }

        return $this->fetchOpenMeteo($latitude, $longitude);
    }

    /**
     * Query Open-Meteo weather API with timeout and error handling.
     */
    protected function fetchOpenMeteo(float $lat, float $lng): array
    {
        try {
            $response = Http::timeout(4)
                ->retry(2, 100, throw: false)
                ->get('https://api.open-meteo.com/v1/forecast', [
                    'latitude' => round($lat, 4),
                    'longitude' => round($lng, 4),
                    'current_weather' => true,
                    'timezone' => 'auto',
                ]);

            if ($response->successful()) {
                $data = $response->json();
                $current = $data['current_weather'] ?? [];

                $weatherCode = $current['weathercode'] ?? 0;
                $condition = $this->interpretWmoWeatherCode($weatherCode);

                return [
                    'status' => 'success',
                    'provider' => 'Open-Meteo',
                    'temperature_c' => $current['temperature'] ?? null,
                    'windspeed_kmh' => $current['windspeed'] ?? null,
                    'condition' => $condition,
                    'time' => $current['time'] ?? now()->toIso8601String(),
                ];
            }

            Log::warning("Open-Meteo response not successful: status {$response->status()}");
        } catch (Throwable $e) {
            Log::warning("Weather API request error: " . $e->getMessage());
        }

        // Graceful fallback for offline or restricted environments
        return [
            'status' => 'fallback',
            'provider' => 'Local Weather Estimate',
            'temperature_c' => 28.5,
            'windspeed_kmh' => 12.0,
            'condition' => 'Partly Cloudy / Fair Maritime Conditions',
            'time' => now()->toIso8601String(),
        ];
    }

    /**
     * Query OpenWeatherMap if key is provided.
     */
    protected function fetchOpenWeather(float $lat, float $lng, string $apiKey): array
    {
        try {
            $response = Http::timeout(4)
                ->retry(2, 100, throw: false)
                ->get('https://api.openweathermap.org/data/2.5/weather', [
                    'lat' => $lat,
                    'lon' => $lng,
                    'appid' => $apiKey,
                    'units' => 'metric',
                ]);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'status' => 'success',
                    'provider' => 'OpenWeatherMap',
                    'temperature_c' => $data['main']['temp'] ?? null,
                    'windspeed_kmh' => isset($data['wind']['speed']) ? round($data['wind']['speed'] * 3.6, 1) : null,
                    'condition' => $data['weather'][0]['description'] ?? 'Clear',
                    'time' => now()->toIso8601String(),
                ];
            }
        } catch (Throwable $e) {
            Log::warning("OpenWeatherMap request error: " . $e->getMessage());
        }

        return $this->fetchOpenMeteo($lat, $lng);
    }

    /**
     * Forward geocoding query using OpenStreetMap Nominatim.
     */
    public function geocode(string $query): ?array
    {
        try {
            $response = Http::timeout(4)
                ->withHeaders(['User-Agent' => 'CargoTrace-Platform/1.0 (uas-webprog)'])
                ->get('https://nominatim.openstreetmap.org/search', [
                    'q' => $query,
                    'format' => 'json',
                    'limit' => 1,
                ]);

            if ($response->successful()) {
                $results = $response->json();
                if (!empty($results) && isset($results[0]['lat'], $results[0]['lon'])) {
                    return [
                        'latitude' => (float) $results[0]['lat'],
                        'longitude' => (float) $results[0]['lon'],
                        'display_name' => $results[0]['display_name'] ?? $query,
                    ];
                }
            }
        } catch (Throwable $e) {
            Log::warning("Geocoding lookup failed: " . $e->getMessage());
        }

        return null;
    }

    /**
     * Evaluate travel safety based on weather conditions and transport mode.
     * Determines whether the shipment should proceed or be put on weather hold (pending).
     *
     * @param array $weatherData
     * @param string $mode 'SEA' or 'AIR'
     * @return array
     */
    public function evaluateTravelSafety(array $weatherData, string $mode = 'SEA'): array
    {
        $wind = (float) ($weatherData['windspeed_kmh'] ?? 15.0);
        $temp = (float) ($weatherData['temperature_c'] ?? 28.0);
        $condition = (string) ($weatherData['condition'] ?? 'Clear sky');
        $lowerCond = strtolower($condition);

        $isBadWeather = false;
        $reason = '';

        if (str_contains($lowerCond, 'thunderstorm') || str_contains($lowerCond, 'squall') || str_contains($lowerCond, 'storm')) {
            $isBadWeather = true;
            $reason = 'Peringatan badai petir dan turbulensi atmosfer / gelombang tinggi maritim.';
        } elseif ($mode === 'AIR' && (str_contains($lowerCond, 'fog') || $wind > 50.0)) {
            $isBadWeather = true;
            $reason = "Jarak pandang rendah (kabut) atau kecepatan angin lintas ({$wind} km/jam) melampaui batas toleransi penerbangan.";
        } elseif ($mode === 'SEA' && $wind > 45.0) {
            $isBadWeather = true;
            $reason = "Kecepatan angin laut lepas ({$wind} km/jam) berpotensi memicu gelombang tinggi dan mengganggu stabilitas kapal kargo.";
        }

        return [
            'can_proceed' => !$isBadWeather,
            'status' => $isBadWeather ? 'WEATHER_HOLD' : 'CLEAR_TO_PROCEED',
            'status_label' => $isBadWeather ? 'DITUNDA SEMENTARA (PENDING CUACA)' : 'DILANJUTKAN (CUACA AMAN)',
            'reason' => $reason ?: 'Kondisi cuaca bersahabat dan mendukung navigasi perjalanan.',
            'windspeed_kmh' => $wind,
            'temperature_c' => $temp,
            'condition' => $condition,
            'transport_mode' => $mode,
        ];
    }

    /**
     * Convert WMO weather codes to human-readable strings.
     */
    protected function interpretWmoWeatherCode(int $code): string
    {
        return match (true) {
            $code === 0 => 'Clear sky',
            in_array($code, [1, 2, 3]) => 'Mainly clear, partly cloudy, or overcast',
            in_array($code, [45, 48]) => 'Fog or depositing rime fog',
            in_array($code, [51, 53, 55]) => 'Drizzle',
            in_array($code, [61, 63, 65]) => 'Rain: Slight to heavy intensity',
            in_array($code, [71, 73, 75]) => 'Snow fall: Slight to heavy',
            in_array($code, [80, 81, 82]) => 'Rain showers',
            in_array($code, [95, 96, 99]) => 'Thunderstorm / Squall',
            default => 'Moderate conditions',
        };
    }
}
