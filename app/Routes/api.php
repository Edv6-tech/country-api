<?php

require_once __DIR__ . '/../Controllers/CountryController.php';

$uri = strtok($_SERVER['REQUEST_URI'], '?');
$method = $_SERVER['REQUEST_METHOD'];

$controller = new CountryController();



// Import country
if ($uri === "/api/countries/import" && $method === "POST") {
    $controller->import();
}

// Get all countries
elseif ($uri === "/api/countries" && $method === "GET") {
    $controller->index();
}

// Get single country by ID
elseif (preg_match("/^\/api\/countries\/(\d+)$/", $uri, $matches) && $method === "GET") {
    $controller->show($matches[1]);
}


// Generate PDF report
elseif (preg_match("/^\/api\/countries\/(\d+)\/report$/", $uri, $matches) && $method === "GET") {
    $controller->report($matches[1]);
}


else {
    echo json_encode([
        "status" => "error",
        "message" => "Route not found"
    ]);
}