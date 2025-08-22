<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 7 - Sistema de Biblioteca</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            max-width: 800px; 
            margin: 0 auto; 
            padding: 20px; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .container { 
            background: rgba(255,255,255,0.95); 
            padding: 30px; 
            border-radius: 15px; 
            margin-top: 20px; 
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
        }
        .back-link { 
            display: inline-block; 
            margin-top: 20px; 
            color: #667eea; 
            text-decoration: none; 
            font-weight: bold;
            padding: 10px 20px;
            border: 2px solid #667eea;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .back-link:hover { 
            background: #667eea;
            color: white;
        }
        h1 {
            color: white;
            text-align: center;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        input[type="text"], select {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background: #667eea;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        input[type="submit"]:hover {
            background: #5a67d8;
        }
        .recibo {
            background: #f8f9fa;
            border: 2px solid #667eea;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
            font-family: 'Courier New', monospace;
        }
        .recibo-header {
            text-align: center;
            font-size: 1.5em;
            font-weight: bold;
            color: #667eea;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .recibo-item {
            margin: 10px 0;
            display: flex;
            justify-content: space-between;
        }
        .recibo-label {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h1>Exercício 7: Sistema de Biblioteca</h1>
    <div class="container">
        <p><strong>Objetivo:</strong> Algoritmo que leia o nome do livro e tipo de usuário (professor ou aluno) e imprima um recibo. Professor tem 10 dias, aluno tem 3 dias para devolução.</p>
        
        <form method="POST">
            <div class="form-group">
                <label for="livro">Nome do livro:</label>
                <input type="text" id="livro" name="livro" required>
            </div>
            <div class="form-group">
                <label for="usuario">Tipo de usuário:</label>
                <select id="usuario" name="usuario" required>
                    <option value="">Selecione...</option>
                    <option value="professor">Professor</option>
                    <option value="aluno">Aluno</option>
                </select>
            </div>
            <input type="submit" value="Gerar Recibo">
        </form>

        <?php
        if ($_POST) {
            $livro = htmlspecialchars($_POST['livro']);
            $usuario = $_POST['usuario'];
            $dias_emprestimo = ($usuario == "professor") ? 10 : 3;
            $data_emprestimo = date('d/m/Y');
            $data_devolucao = date('d/m/Y', strtotime("+$dias_emprestimo days"));

            echo "<div class='recibo'>";
            echo "<div class='recibo-header'>RECIBO DE EMPRÉSTIMO</div>";
            echo "<div class='recibo-item'>";
            echo "<span class='recibo-label'>Livro:</span>";
            echo "<span>$livro</span>";
            echo "</div>";
            echo "<div class='recibo-item'>";
            echo "<span class='recibo-label'>Tipo de usuário:</span>";
            echo "<span>" . ucfirst($usuario) . "</span>";
            echo "</div>";
            echo "<div class='recibo-item'>";
            echo "<span class='recibo-label'>Data do empréstimo:</span>";
            echo "<span>$data_emprestimo</span>";
            echo "</div>";
            echo "<div class='recibo-item'>";
            echo "<span class='recibo-label'>Prazo de devolução:</span>";
            echo "<span>$dias_emprestimo dias</span>";
            echo "</div>";
            echo "<div class='recibo-item'>";
            echo "<span class='recibo-label'>Data limite:</span>";
            echo "<span>$data_devolucao</span>";
            echo "</div>";
            echo "</div>";
        }
        ?>
        
        <a href="funcoes.php" class="back-link">← Voltar para a lista</a>
    </div>
</body>
</html>