<?php

require_once __DIR__.'/UsdaSnapshot.php';

class FoodExternalService
{
    private string $apiKey;
    private string $baseUrl;

    public function __construct()
    {
        $config = require __DIR__ . '/../config/config.php';

        $this->apiKey = trim($config['external_api']['usda_api_key'] ?? '');
        $this->baseUrl = rtrim(
            $config['external_api']['usda_base_url'] ?? '',
            '/'
        );

    }

    public function searchFoods(string $query, int $pageSize = 10, string $mode = "auto"): array
    {
        $query = trim($query);

        if ($query === '') {
            throw new InvalidArgumentException('Search query is required.');
        }

        if ($pageSize < 1 || $pageSize > 25) {
            throw new InvalidArgumentException(
                'Page size must be between 1 and 25.'
            );
        }

        if (strlen($query) > 150 || !in_array($mode,['auto','snapshot','live'],true)) {
            throw new InvalidArgumentException('Use a shorter food name and a valid search mode.');
        }
        if ($mode === 'snapshot') return UsdaSnapshot::search($query,$pageSize);
        if ($mode === 'live') return $this->liveSearch($query,$pageSize);
        try {
            $rows = $this->liveSearch($query,$pageSize);
            if ($rows) return $rows;
        } catch (ApiException $error) {
            // A failed USDA request must not block product search.
        }
        try {
            $products = $this->productSearch($query,$pageSize);
        } catch (ApiException $error) {
            $products = [];
        }
        // Keep plain ingredients easy to find alongside packaged products.
        $saved = UsdaSnapshot::search($query, $products ? min(3,$pageSize) : $pageSize);
        if (!$products) return $saved;
        $first = array_shift($products);
        return array_slice(array_merge([$first],$saved,$products),0,$pageSize);
    }

    private function productSearch(string $query, int $limit): array
    {
        // This separate URL contains no USDA key, JWT or account data.
        $url = 'https://search.openfoodfacts.org/search?q='.rawurlencode($query)
            .'&page_size='.$limit.'&fields=code,product_name,nutriments';
        $data = $this->sendRequest($url);
        $rows = [];
        foreach (($data['hits'] ?? []) as $hit) {
            $name = $hit['product_name'] ?? null;
            $n = $hit['nutriments'] ?? [];
            if (!is_string($name) || trim($name) === '' || !is_array($n)) continue;
            $kcal = $n['energy-kcal_100g'] ?? null;
            if ($kcal === null && is_numeric($n['energy-kj_100g'] ?? null)) {
                $kcal = $n['energy-kj_100g'] / 4.184;
            }
            $row = ['source'=>'off_live','name'=>trim($name),'barcode'=>$hit['code'] ?? null,
                    'calories'=>$kcal,'protein'=>$n['proteins_100g'] ?? null,
                    'carbohydrates'=>$n['carbohydrates_100g'] ?? null,'fat'=>$n['fat_100g'] ?? null];
            if ($this->complete($row)) $rows[] = $row;
        }
        return $rows;
    }

    private function complete(array $row): bool
    {
        foreach (['calories','protein','carbohydrates','fat'] as $field) {
            $value = $row[$field];
            if (!is_numeric($value) || $value < 0 || $value > ($field==='calories' ? 1000 : 100)) return false;
        }
        return true;
    }

    private function liveSearch(string $query,int $pageSize): array
    {
        if ($this->apiKey === '' || $this->apiKey === 'YOUR_USDA_API_KEY_HERE') {
            throw new ApiException('USDA key missing from the active backend configuration.',503);
        }
        if ($this->baseUrl !== 'https://api.nal.usda.gov/fdc/v1') {
            throw new ApiException('Check the USDA base URL in the active backend configuration.',503);
        }
        $url = $this->baseUrl . '/foods/search?' . http_build_query([
            'api_key' => $this->apiKey,
            'query' => $query,
            'pageSize' => $pageSize
        ], '', '&', PHP_QUERY_RFC3986);

        $response = $this->sendRequest($url);
        if (!isset($response['foods']) || !is_array($response['foods'])) {
            throw new ApiException('USDA returned an unexpected response without a food list.',502);
        }

        $rows = array_map(function ($food) {
            return [
                'source' => 'usda_live',
                'fdc_id' => $food['fdcId'] ?? null,
                'name' => $food['description'] ?? 'Unknown food',
                'data_type' => $food['dataType'] ?? null,
                'calories' => $this->getNutrient($food, 1008) ?? $this->getNutrient($food, 2048) ?? $this->getNutrient($food, 2047),
                'protein' => $this->getNutrient($food, 1003),
                'carbohydrates' => $this->getNutrient($food, 1005),
                'fat' => $this->getNutrient($food, 1004)
            ];
        }, $response['foods'] ?? []);
        return array_values(array_filter($rows,fn($row)=>$this->complete($row)));
    }

    private function getNutrient(array $food, int $nutrientId): ?float
    {
        foreach ($food['foodNutrients'] ?? [] as $nutrient) {
            $id = $nutrient['nutrientId']
                ?? $nutrient['nutrient']['id']
                ?? null;

            if ((int) $id === $nutrientId) {
                $amount = $nutrient['value']
                    ?? $nutrient['amount']
                    ?? null;

                return $amount !== null ? (float) $amount : null;
            }
        }

        return null;
    }

    private function sendRequest(string $url): array
    {
        if (!function_exists('curl_init')) {
            throw new ApiException('Enable the PHP cURL extension in Wamp and restart Apache.',503);
        }
        $curl = curl_init($url);
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => str_contains($url,"search.openfoodfacts.org") ? 9 : 4,
            CURLOPT_USERAGENT => "NutriTrack/1.0 (https://github.com/arijanavdukic-web/WEB-2001)",
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_HTTPHEADER => ['Accept: application/json']
        ]);
        $response = curl_exec($curl);
        $code = curl_errno($curl);
        $bundle = __DIR__.'/../config/certificates/usda-ca.pem';
        if ($response === false && in_array($code,[60,77],true) && is_readable($bundle)) {
            curl_setopt($curl,CURLOPT_CAINFO,$bundle);
            $response = curl_exec($curl);
            $code = curl_errno($curl);
        }
        $status = (int)curl_getinfo($curl,CURLINFO_HTTP_CODE);
        if ($response === false) {
            $detail = match ($code) {
                6 => 'Could not resolve the USDA server name.',
                7 => 'Could not connect to USDA.',
                28 => 'USDA took too long to respond.',
                60,77 => 'Certificate verification failed. Check the Wamp CA settings and system clock.',
                default => 'Connection to USDA failed.'
            };
            throw new ApiException("$detail (cURL $code)",$code === 28 ? 504 : 502);
        }
        return $this->decodeResponse($status,$response);
    }

    private function decodeResponse(int $status,string $response): array
    {
        $data = json_decode($response,true);
        if ($status < 200 || $status >= 300) {
            $reason = $data['error']['code'] ?? '';
            $detail = match (true) {
                $status === 429 || $reason === 'OVER_RATE_LIMIT' => 'USDA request limit reached. Try later.',
                in_array($reason,['API_KEY_INVALID','API_KEY_DISABLED','API_KEY_UNAUTHORIZED','API_KEY_MISSING','API_KEY_UNVERIFIED'],true)
                    => 'USDA rejected the API key. Check the active backend configuration.',
                $status === 400 => 'USDA rejected the search request. Try a simple food name or the local catalogue.',
                $status === 401 || $status === 403 => 'USDA denied access. Check your key and its permissions.',
                default => 'USDA search is unavailable. Try the local catalogue.'
            };
            throw new ApiException("$detail (USDA HTTP $status)",$status === 429 ? 429 : 502);
        }
        if (!is_array($data)) throw new ApiException('USDA returned invalid JSON.',502);
        return $data;
    }
}
