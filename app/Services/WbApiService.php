<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WbApiService
{
    public function fetchData(string $endpoint, array $params = [])
    {
        $allData = [];
        $page = 1;
        $limit = 500;

        do {
            $response = Http::get(env('WB_API_HOST') . "/api/{$endpoint}", array_merge($params, [
                'key'   => env('WB_API_KEY'),
                'page'  => $page,
                'limit' => $limit
            ]));

            if ($response->failed()) {
                break;
            }

            $data = $response->json();
            $items = $data['data'] ?? (is_array($data) ? $data : []);

            if (!empty($items)) {
                $allData = array_merge($allData, $items);
                $page++;
            }

        } while (!empty($items) && count($items) >= $limit);

        return $allData;
    }
}