<?php
// Ajuste as credenciais conforme o seu ambiente (XAMPP/Laragon: root sem senha)
$host = '127.0.0.1'; $porta = '3307'; $banco = 'mirabilis'; $usuario = 'root'; $senha = '';
try {
    $pdo = new PDO("mysql:host=$host;port=$porta;dbname=$banco;charset=utf8mb4", $usuario, $senha, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    if (isset($catalogoErro)) throw $e;
    die('Falha na conexão com o banco. Verifique config/conexao.php.');
}
