<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 3 - Verificação de Aceitação</title>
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
        input[type="text"], input[type="number"], select {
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
        .result {
            background: #e8f5e8;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            border-left: 4px solid #4caf50;
        }
        .aceito { 
            color: #4caf50; 
            font-weight: bold; 
            font-size: 1.2em;
        }
        .nao-aceito { 
            color: #f44336; 
            font-weight: bold; 
            font-size: 1.2em;
        }
    </style>
</head>
<body>
    <h1>Exercício 3: Verificação de Aceitação</h1>
    <div class="container">
        <p><strong>Objetivo:</strong> Entre com nome, sexo e idade de uma pessoa. Se for do sexo feminino e tiver menos que 25 anos, imprimir nome e "ACEITA". Caso contrário, imprimir nome e "NÃO ACEITA".</p>
        
        <form method="POST">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required>
            </div>
            <div class="form-group">
                <label for="sexo">Sexo:</label>
                <select id="sexo" name="sexo" required>
                    <option value="">Selecione...</option>
                    <option value="F">Feminino</option>
                    <option value="M">Masculino</option>
                </select>
            </div>
            <div class="form-group">
                <label for="idade">Idade:</label>
                <input type="number" id="idade" name="idade" min="0" max="120" required>
            </div>
            <input type="submit" value="Verificar">
        </form>

        <?php
        if ($_POST) {
            $nome = htmlspecialchars($_POST['nome']);
            $sexo = $_POST['sexo'];
            $idade = (int)$_POST['idade'];

            echo "<div class='result'>";
            echo "<p>Nome: $nome</p>";
            echo "<p>Sexo: " . ($sexo == 'F' ? 'Feminino' : 'Masculino') . "</p>";
            echo "<p>Idade: $idade anos</p>";

            if ($sexo == "F" && $idade < 25) {
                echo "<p>$nome: <span class='aceito'>ACEITA</span></p>";
            } else {
                echo "<p>$nome: <span class='nao-aceito'>NÃO ACEITA</span></p>";
            }
            echo "</div>";
        }
        ?>
        
        <a href="funcoes.php" class="back-link">← Voltar para a lista</a>
    </div>
</body>
</html>