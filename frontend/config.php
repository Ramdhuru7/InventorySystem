<?php

define('API_BASE_URL', 'http://127.0.0.1:8000/api/v1');

function callApi($endpoint)
{
    $url = API_BASE_URL . $endpoint;

    $ch = curl_init($url);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'X-API-TOKEN: inventory-secret-token'
    ]);

    $response = curl_exec($ch);

    curl_close($ch);

    return json_decode($response, true);
}