<?php
require_once 'config.php';

// Buscar todos os usuários cadastrados
$conn = conectarDB();
$usuarios = [];

$sql = "SELECT id, nome, email, data_cadastro FROM usuarios ORDER BY data_cadastro DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $usuarios[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastro de Usuários</title>
<style>
    /* Reset básico */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background: radial-gradient(circle at 20% 20%, #1b1b2f, #16213e 70%, #0f3460);
        color: #fff;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        padding: 40px 20px;
        overflow-x: hidden;
    }

    .stars {
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: url('https://www.transparenttextures.com/patterns/stardust.png');
        opacity: 0.2;
        z-index: -1;
        animation: twinkle 8s infinite alternate;
    }

    @keyframes twinkle {
        from { opacity: 0.1; }
        to { opacity: 0.3; }
    }

    .container {
        width: 100%;
        max-width: 950px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        box-shadow: 0 0 40px rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(15px);
        overflow: hidden;
        animation: fadeIn 1s ease forwards;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 40px;
        text-align: center;
        border-bottom: 1px solid rgba(255,255,255,0.2);
    }

    .header h1 {
        font-size: 2.5em;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .header p {
        font-size: 1em;
        opacity: 0.85;
        margin-top: 8px;
    }

    .content {
        padding: 40px;
    }

    .form-section h2,
    .table-section h2 {
        color: #fff;
        border-left: 5px solid #764ba2;
        padding-left: 10px;
        margin-bottom: 25px;
        font-size: 1.4em;
    }

    .form-group {
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        color: #ddd;
        font-weight: 500;
    }

    input[type="text"],
    input[type="email"] {
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        background: rgba(255,255,255,0.1);
        color: #fff;
        outline: none;
        transition: all 0.3s;
    }

    input[type="text"]:focus,
    input[type="email"]:focus {
        background: rgba(255,255,255,0.2);
        box-shadow: 0 0 10px #764ba2;
    }

    button {
        background: linear-gradient(135deg, #6d5dfc, #764ba2);
        color: white;
        padding: 14px 35px;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    button:hover {
        transform: translateY(-2px) scale(1.02);
        box-shadow: 0 8px 20px rgba(118,75,162,0.4);
    }

    .alert {
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 25px;
        font-weight: 500;
    }

    .alert-success {
        background: rgba(72, 187, 120, 0.2);
        border: 1px solid rgba(72, 187, 120, 0.4);
        color: #a3f7bf;
    }

    .alert-error {
        background: rgba(255, 99, 132, 0.15);
        border: 1px solid rgba(255, 99, 132, 0.4);
        color: #ffb3b3;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        color: #fff;
        font-size: 0.95em;
    }

    th, td {
        padding: 14px 10px;
        text-align: left;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    th {
        background: rgba(118,75,162,0.3);
        text-transform: uppercase;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    tr:hover {
        background: rgba(255,255,255,0.05);
        transition: background 0.3s;
    }

    .empty-state {
        text-align: center;
        padding: 50px;
        color: #bbb;
        font-style: italic;
    }

    @media (max-width: 700px) {
        .content { padding: 25px; }
        .header h1 { font-size: 2em; }
        th, td { font-size: 0.9em; }
    }
</style>
</head>
<body>
<div class="stars"></div>
<div class="container">
    <div class="header">
        <h1>Cadastro de Usuários </h1>
        <p>Gerencie seus usuários</p>
    </div>

    <div class="content">
        <?php
        if (isset($_GET['sucesso'])) {
            echo '<div class="alert alert-success">✨ Usuário cadastrado com sucesso!</div>';
        }
        if (isset($_GET['erro'])) {
            $erro = $_GET['erro'];
            echo '<div class="alert alert-error">⚠️ Erro: ' . htmlspecialchars($erro) . '</div>';
        }
        ?>

        <div class="form-section">
            <h2>👤 Novo Usuário</h2>
            <form action="process.php" method="POST">
                <div class="form-group">
                    <label for="nome">Nome:</label>
                    <input type="text" id="nome" name="nome" required placeholder="Digite o nome completo">
                </div>

                <div class="form-group">
                    <label for="email">E-mail:</label>
                    <input type="email" id="email" name="email" required placeholder="Digite o e-mail">
                </div>

                <button type="submit">Cadastrar Usuário</button>
            </form>
        </div>

        <div class="table-section">
            <h2>📋 Usuários Cadastrados</h2>
            <?php if (empty($usuarios)): ?>
                <div class="empty-state">
                    <p>Nenhum usuário cadastrado ainda.</p>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>Data de Cadastro</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $usuario): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($usuario['id']); ?></td>
                                <td><?php echo htmlspecialchars($usuario['nome']); ?></td>
                                <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($usuario['data_cadastro'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
