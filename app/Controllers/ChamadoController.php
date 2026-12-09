<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Chamado;

class ChamadoController
{
    public function index(): void
    {
        $chamadoModel = new Chamado();
        $lista = $chamadoModel->listarTodos();

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}
