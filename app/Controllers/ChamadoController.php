<?php 
public function editar(string $id = '0'): void
{
    $idInt = (int) $id;
    $chamado = $this->chamadoModel->buscarPorId($idInt);

    if (!$chamado) {
        $_SESSION['flash_mensagem'] = 'Chamado técnico não encontrado.';
        $this->redirecionar('?url=chamado/index');
    }

    $erros = $_SESSION['flash_erros'] ?? [];
    unset($_SESSION['flash_erros']);

    View::render('chamados/editar', [
        'tituloPagina' => "Editar Chamado #{$idInt}",
        'chamado' => $chamado,
        'erros' => $erros
    ]);
}

public function atualizar(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Método HTTP não permitido.');
    }

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $titulo = trim((string) ($_POST['titulo'] ?? ''));
    $descricao = trim((string) ($_POST['descricao'] ?? ''));
    $prioridade = trim((string) ($_POST['prioridade'] ?? 'Media'));
    $status = trim((string) ($_POST['status'] ?? 'Aberto'));

    if (!$id || $id <= 0) {
        $_SESSION['flash_mensagem'] = 'ID inválido para atualização.';
        $this->redirecionar('?url=chamado/index');
    }

    $erros = $this->validarDadosChamado($titulo, $descricao, $prioridade);
    $statusPermitidos = ['Aberto', 'Em Andamento', 'Concluido'];

    if (!in_array($status, $statusPermitidos, true)) {
        $erros[] = 'Status informado é inválido.';
    }

    if (!empty($erros)) {
        $_SESSION['flash_erros'] = $erros;
        $this->redirecionar("?url=chamado/editar/{$id}");
    }

    $this->chamadoModel->atualizar($id, $titulo, $descricao, $prioridade, $status);
    $_SESSION['flash_mensagem'] = "Chamado #{$id} atualizado com sucesso!";
    $this->redirecionar('?url=chamado/index');
}

// Dentro de excluir():
$chamadoAtual = $this->chamadoModel->buscarPorId($id);

if (!$chamadoAtual) {
    $_SESSION['flash_mensagem'] = 'Chamado não encontrado.';
    $this->redirecionar('?url=chamado/index');
}

if ($chamadoAtual['status'] === 'Concluido') {
    $_SESSION['flash_mensagem'] = 'Operação bloqueada: Chamados concluídos não podem ser excluídos.';
    $this->redirecionar('?url=chamado/index');
}

// Dentro de atualizar() (antes de executar o UPDATE):
$chamadoAtual = $this->chamadoModel->buscarPorId($id);

if ($chamadoAtual && $chamadoAtual['status'] === 'Concluido' && $chamadoAtual['prioridade'] !== $prioridade) {
    $_SESSION['flash_erros'] = ['Não é permitido alterar a prioridade de um chamado já concluído.'];
    $this->redirecionar("?url=chamado/editar/{$id}");
}

public function apiListar(): void
{
    $chamados = $this->chamadoModel->listarTodos();
    $this->jsonResponse([
        'sucesso' => true,
        'total' => count($chamados),
        'dados' => $chamados
    ], 200);
}
?>