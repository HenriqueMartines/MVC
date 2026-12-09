<?php 
declare(strict_types=1);

if(isset($_GET['url'])){
    $url = $_GET['url'];
} else{
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
    $url = trim($uri, '/');
    if($url === ''){
        $url = 'chamado/index';
    }
}

$segmentos = explode('/', trim($url, '/'));
//Encontra o nome do controller

$controllerNome= ucfirst($segmentos[0]) . 'Controller';

//Encontra o nome do método
$metodo = $segmentos[1] ?? 'index';

//Encontra os parâmetros
$paramentros = array_slice($segmentos, 2);

//Encontrar o arquivo

$caminhoArquivo = __DIR__ . "/../app/Controllers/{$controllerNome}.php";

//valida os controllers , metodos e parâmetros
if (file_exists($caminhoArquivo)){
    require_once $caminhoArquivo;
    if (class_exists($controllerNome)){
        $controller = new $controllerNome();
        if (method_exists($controller, $metodo)){
            call_user_func_array([$controller, $metodo], $paramentros);
        }else{
           http_response_code(404);
           echo "<h1> Erro 404 </h1><p> Ação {$metodo} não encontrada no controller </p>";
        }
 
    }else{
        http_response_code(500);
        echo "<h1> Erro 500 </h1><p> Controller {$controllerNome} mal configurado </p>";
    }
} else{
    http_response_code(404);
    echo "<h1> Erro 404 </h1><p> Página ou recurso {$segmentos[0]} não existe </p>";
}