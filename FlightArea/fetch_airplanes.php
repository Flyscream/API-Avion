<?php
header('Content-Type: application/json');

$username = "PoloOhYeah";
$password = "W7q9n6ucU5@rTi!";

$url = "https://opensky-network.org/api/states/all";

$options = [
    "http" => [
        "header" => "Authorization: Basic " . base64_encode("$username:$password")
    ]
];

$context = stream_context_create($options);

$response = file_get_contents($url, false, $context);

if ($response === FALSE) {
    echo json_encode(["error" => "Impossible de récupérer les données"]);
    exit;
}

echo $response;
?>
