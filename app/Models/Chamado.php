<?php
declare(strict_types=1);

namespace App\Models;

use Config\Database;
use PDO;

class Chamado
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConexao();
    }

    
    public function listarTodos(): array
    {
        $sql = "SELECT id, titulo, descricao, prioridade, status, criado_em 
                FROM chamados 
                ORDER BY id DESC";
        
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    
    public function buscarPorId(int $id): ?array
    {
        $sql = "SELECT id, titulo, descricao, prioridade, status, criado_em 
                FROM chamados 
                WHERE id = :id";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $resultado = $stmt->fetch();
        return $resultado ?: null;
    }

    
    public function criar(string $titulo, string $descricao, string $prioridade = 'Media'): bool
    {
        $sql = "INSERT INTO chamados (titulo, descricao, prioridade) 
                VALUES (:titulo, :descricao, :prioridade)";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':titulo', $titulo, PDO::PARAM_STR);
        $stmt->bindValue(':descricao', $descricao, PDO::PARAM_STR);
        $stmt->bindValue(':prioridade', $prioridade, PDO::PARAM_STR);

        return $stmt->execute();
    }

   
    public function atualizar(int $id, string $titulo, string $descricao, string $prioridade, string $status): bool
    {
        $sql = "UPDATE chamados 
                SET titulo = :titulo, 
                    descricao = :descricao, 
                    prioridade = :prioridade, 
                    status = :status 
                WHERE id = :id";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':titulo', $titulo, PDO::PARAM_STR);
        $stmt->bindValue(':descricao', $descricao, PDO::PARAM_STR);
        $stmt->bindValue(':prioridade', $prioridade, PDO::PARAM_STR);
        $stmt->bindValue(':status', $status, PDO::PARAM_STR);

        return $stmt->execute();
    }

    
    public function excluir(int $id): bool
    {
        $sql = "DELETE FROM chamados WHERE id = :id";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }
}
