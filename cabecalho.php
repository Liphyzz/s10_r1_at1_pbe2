<?php
// Garante que este arquivo saiba qual o tema atual definido no conexao.php
global $tema_atual;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestão de Usuário</title>
    <style>
        /* Estilização dinâmica baseada na preferência do Cookie */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 40px;
            transition: background 0.3s, color 0.3s;
            background-color: <?php echo $tema_atual === 'escuro' ? '#1e1e24' : '#f4f7f6'; ?>;
            color: <?php echo $tema_atual === 'escuro' ? '#f4f7f6' : '#1e1e24'; ?>;
        }
        .card {
            background: <?php echo $tema_atual === 'escuro' ? '#2a2a32' : '#ffffff'; ?>;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            max-width: 500px;
            margin: 0 auto;
        }
        input, select, button {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }
        button {
            background-color: #007BFF;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover { background-color: #0056b3; }
        .btn-sair { background-color: #dc3545; text-align: center; text-decoration: none; display: block; color: white; padding: 10px; border-radius: 4px; font-weight: bold;}
        .btn-sair:hover { background-color: #c82333; }
    </style>
</head>
