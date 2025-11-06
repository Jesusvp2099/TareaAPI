<?php 

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');


if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$requestUri = $_SERVER['REQUEST_URI'];
$scriptName = dirname($_SERVER['SCRIPT_NAME']);

if ($scriptName === '/') {
    $path = parse_url($requestUri, PHP_URL_PATH);
} else {
    $path = str_replace($scriptName, '', parse_url($requestUri, PHP_URL_PATH));
}

$uri = explode('/', trim($path, '/'));

$endpoint = isset($uri[0]) ? $uri[0] : null;
$id = isset($uri[1]) ? $uri[1] : null;

switch ($endpoint) {
    case 'tareas':
        $_GET['id'] = $id;
        require __DIR__ . '/endpoints/tareas.php';
        break; 
    
   
 
}
?>