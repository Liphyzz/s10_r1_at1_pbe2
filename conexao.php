<?php
// Inicia a sessão para guardar e compartilhar dados entre as páginas
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. GERENCIAMENTO DE SESSÃO (Dados temporários e de segurança)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nome_usuario'])) {
    // Sanitiza e guarda o nome do usuário na Sessão
    $_SESSION['usuario'] = htmlspecialchars($_POST['nome_usuario']);
}

// Rota para limpar a sessão (Logoff)
if (isset($_GET['action']) && $_GET['action'] === 'sair') {
    session_destroy();
    header("Location: index.php");
    exit;
}

// 2. GERENCIAMENTO DE COOKIES (Preferências de longo prazo)
// Se o usuário mudou o tema via formulário, salvamos por 30 dias
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tema_preferido'])) {
    $tema_escolhido = $_POST['tema_preferido'];
    setcookie('preferencia_tema', $tema_escolhido, time() + (86400 * 30), "/"); // 86400 = 1 dia
    // Atualiza a variável imediata para evitar delay no carregamento
    $_COOKIE['preferencia_tema'] = $tema_escolhido;
}

// Define um tema padrão (claro) caso o cookie ainda não exista
$tema_atual = isset($_COOKIE['preferencia_tema']) ? $_COOKIE['preferencia_tema'] : 'claro';
?>