<?php
declare(strict_types=1);

namespace Config;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $conexao = null;

    private const HOST = 'localhost';
    private const DB_NAME = 'logitech_db';
    private const USER = 'logitech';
    private const PASS = 'logitech'; 

   
    private function __construct() {}

    public static function getConexao(): PDO
    {
        if (self::$conexao === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=utf8mb4',
                self::HOST,
                self::DB_NAME
            );

            $opcoes = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Lança exceções em erros SQL
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Retorna arrays associativos
                PDO::ATTR_EMULATE_PREPARES   => false,                  // Usa prepared statements reais do MySQL
            ];

            try {
                self::$conexao = new PDO($dsn, self::USER, self::PASS, $opcoes);
            } catch (PDOException $e) {
                // Em produção, grave em log e exiba mensagem genérica
                die("Erro crítico de conexão com o banco de dados: " . $e->getMessage());
            }
        }

        return self::$conexao;
    }
}
