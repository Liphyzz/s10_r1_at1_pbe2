<?php
// Inclui o arquivo de lógica e banco simulado
require_once 'conexao.php';

// Inclui o arquivo visual de cabeçalho
require_once 'cabecalho.php';
?>

<body>
    <div class="card">
        <?php if (!isset($_SESSION['usuario'])): ?>
            <h2>Acesso ao Sistema</h2>
            <form action="index.php" method="POST">
                <label for="nome_usuario">Digite seu nome para iniciar a sessão:</label>
                <input type="text" id="nome_usuario" name="nome_usuario" required placeholder="Ex: João Silva">
                
                <label for="tema_preferido">Escolha sua preferência de Tema (Cookie):</label>
                <select id="tema_preferido" name="tema_preferido">
                    <option value="claro" <?php echo $tema_atual === 'claro' ? 'selected' : ''; ?>>Claro ☀️</option>
                    <option value="escuro" <?php echo $tema_atual === 'escuro' ? 'selected' : ''; ?>>Escuro 🌙</option>
                </select>
                
                <button type="submit">Entrar no Sistema</button>
            </form>

        <?php else: ?>
            <h2>Bem-vindo(a), <?php echo $_SESSION['usuario']; ?>! 👋</h2>
            <p>Seus dados estão armazenados com segurança na <strong>Sessão</strong> do servidor.</p>
            <p>O tema atual (<strong><?php echo ucfirst($tema_atual); ?></strong>) foi guardado nos seus <strong>Cookies</strong> e será lembrado mesmo se você fechar o navegador.</p>
            
            <hr>
            
            <form action="index.php" method="POST">
                <label for="tema_preferido">Alterar preferência de tema:</label>
                <select id="tema_preferido" name="tema_preferido" onchange="this.form.submit()">
                    <option value="claro" <?php echo $tema_atual === 'claro' ? 'selected' : ''; ?>>Claro ☀️</option>
                    <option value="escuro" <?php echo $tema_atual === 'escuro' ? 'selected' : ''; ?>>Escuro 🌙</option>
                </select>
            </form>

            <br>
            <a href="index.php?action=sair" class="btn-sair">Encerrar Sessão (Sair)</a>
        <?php endif; ?>
    </div>

</body>
</html>