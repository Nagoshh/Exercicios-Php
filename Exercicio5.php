<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 5 - Classificação de Triângulo</title>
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
        input[type="number"] {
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
        .triangle-visual {
            text-align: center;
            margin: 20px 0;
            font-size: 3em;
        }
        .equilatero { color: #4caf50; }
        .isosceles { color: #ff9800; }
        .escaleno { color: #2196f3; }
        .invalido { color: #f44336; }
    </style>
</head>
<body>
    <h1>Exercício 5: Classificação de Triângulo</h1>
    <div class="container">
        <p><strong>Objetivo:</strong> Ler 3 números (possíveis lados de um triângulo) e imprimir a classificação de acordo com o tamanho dos lados.</p>
        
        <form method="POST">
            <div class="form-group">
                <label for="lado_a">Lado A:</label>
                <input type="number" id="lado_a" name="lado_a" step="0.1" min="0.1" required>
            </div>
            <div class="form-group">
                <label for="lado_b">Lado B:</label>
                <input type="number" id="lado_b" name="lado_b" step="0.1" min="0.1" required>
            </div>
            <div class="form-group">
                <label for="lado_c">Lado C:</label>
                <input type="number" id="lado_c" name="lado_c" step="0.1" min="0.1" required>
            </div>
            <input type="submit" value="Classificar Triângulo">
        </form>

        <?php
        if ($_POST) {
            $a = (float)$_POST['lado_a'];
            $b = (float)$_POST['lado_b'];
            $c = (float)$_POST['lado_c'];

            echo "<div class='result'>";
            echo "<p>Lados do triângulo: $a, $b, $c</p>";

            // Verifica se é um triângulo válido
            if ($a < $b + $c && $b < $a + $c && $c < $a + $b) {
                if ($a == $b && $b == $c) {
                    echo "<div class='triangle-visual equilatero'>▲</div>";
                    echo "<p class='equilatero'><strong>Triângulo Equilátero</strong> - Todos os lados são iguais</p>";
                } elseif ($a == $b || $a == $c || $b == $c) {
                    echo "<div class='triangle-visual isosceles'>▲</div>";
                    echo "<p class='isosceles'><strong>Triângulo Isósceles</strong> - Dois lados são iguais</p>";
                } else {
                    echo "<div class='triangle-visual escaleno'>▲</div>";
                    echo "<p class='escaleno'><strong>Triângulo Escaleno</strong> - Todos os lados são diferentes</p>";
                }
            } else {
                echo "<div class='triangle-visual invalido'>✗</div>";
                echo "<p class='invalido'><strong>Não é um triângulo válido!</strong><br>";
                echo "A soma de dois lados deve ser sempre maior que o terceiro lado.</p>";
            }
            echo "</div>";
        }
        ?>
        
        <a href="funcoes.php" class="back-link">← Voltar para a lista</a>
    </div>
</body>
</html>