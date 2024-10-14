<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class LocationService {

    private $url;
    private $api_key;

    public function __construct()
    {
        $this->url = env('IP_2_LOCATION_URL');
        $this->api_key = env('IP_2_LOCATION_KEY');
    }

    public function queryLocation($ip) {
        return Http::get($this->url, ['ip' => $ip, 'key' => $this->api_key]);
    }

}
