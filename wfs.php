<?php
header('Content-Type: application/json; charset=utf-8');

$url = 'http://localhost:8080/geoserver/pgweb/ows?service=WFS&version=1.0.0&request=GetFeature&typeName=pgweb:view_mata_air&outputFormat=application/json';

$context = stream_context_create([
    'http' => [
        'method'        => 'GET',
        'timeout'       => 10,
        'ignore_errors' => true
    ]
]);

$response = @file_get_contents($url, false,$context);

if ($response === false) {
    http_response_code(502);
    echo json_encode(['error' => 'Gagal mengambil WFS dari GeoServer']);
    exit;
}

echo $response;