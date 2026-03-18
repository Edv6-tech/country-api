<?php

use GuzzleHttp\Client;

class CountryService {

    private $client;

    public function __construct() {
        $this->client = new Client();
    }

    public function fetchCountry($name) {

        try {

          
            $response = $this->client->get("https://restcountries.com/v3.1/name/" . $name);

           
            $data = json_decode($response->getBody(), true);

        
            if (!$data || !isset($data[0])) {
                return null;
            }

            $country = $data[0];

           
            return [
                "name" => $country['name']['common'] ?? "N/A",
                "capital" => $country['capital'][0] ?? "N/A",
                "population" => $country['population'] ?? 0,
                "region" => $country['region'] ?? "N/A",
                "flag" => $country['flags']['png'] ?? ""
            ];

        } catch (Exception $e) {

          
            return null;
        }
    }
}