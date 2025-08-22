<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 2 - Verificação de Divisibilidade</title>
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
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
            transition: border-color 0.3s ease;
        }
        input[type="number"]:focus {
            border-color: #667eea;
            outline: none;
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
            margin: 20px auto;
            display: block;
        }
        input[type="submit"]:hover {
            background: #5a67d8;
        }
        .result {
            background: #e8f5e8;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
            border-left: 4px solid #4caf50;
        }
        .divisibility-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin: 20px 0;
        }
        .divisibility-card {
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            font-weight: bold;
            color: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .divisible {
            background: linear-gradient(135deg, #4caf50, #45a049);
        }
        .not-divisible {
            background: linear-gradient(135deg, #f44336, #d32f2f);
        }
        .number-display {
            font-size: 2em;
            font-weight: bold;
            text-align: center;
            color: #667eea;
            margin: 20px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            border: 2px solid #667eea;
        }
        .explanation {
            background: #fff3e0;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
            border-left: 4px solid #ff9800;
        }
        @media (max-width: 600px) {
            .divisibility-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <h1>Exercício 2: Verificação de Divisibilidade</h1>
    <div class="container">
        <p><strong>Objetivo:</strong> Entre com um número e informe se ele é divisível por 10, por 5, por 2 ou se não é divisível por nenhum destes.</p>
        
        <form method="POST">
            <div class="form-group">
                <label for="numero">Digite um número:</label>
                <input type="number" id="numero" name="numero" 
                       value="<?php echo isset($_POST['numero']) ? $_POST['numero'] : ''; ?>" 
                       placeholder="Ex: 25" required>
            </div>
            
            
            <input type="submit" value="Verificar Divisibilidade">
        </form>

        <?php
        if ($_POST && isset($_POST['numero'])) {
            $numero = (int)$_POST['numero'];
            
            echo "<div class='result'>";
            echo "<div class='number-display'>Número: $numero</div>";
            
            $divisivel_por_10 = ($numero % 10 == 0);
            $divisivel_por_5 = ($numero % 5 == 0);
            $divisivel_por_2 = ($numero % 2 == 0);
            
            echo "<div class='divisibility-grid'>";
            
            // Divisível por 10
            $classe10 = $divisivel_por_10 ? 'divisible' : 'not-divisible';
            $texto10 = $divisivel_por_10 ? '✓ Divisível por 10' : '✗ Não divisível por 10';
            echo "<div class='divisibility-card $classe10'>";
            echo "<h4>÷ 10</h4>";
            echo "<p>$texto10</p>";
            if ($divisivel_por_10) {
                echo "<small>$numero ÷ 10 = " . ($numero / 10) . "</small>";
            }
            echo "</div>";
            
            // Divisível por 5
            $classe5 = $divisivel_por_5 ? 'divisible' : 'not-divisible';
            $texto5 = $divisivel_por_5 ? '✓ Divisível por 5' : '✗ Não divisível por 5';
            echo "<div class='divisibility-card $classe5'>";
            echo "<h4>÷ 5</h4>";
            echo "<p>$texto5</p>";
            if ($divisivel_por_5) {
                echo "<small>$numero ÷ 5 = " . ($numero / 5) . "</small>";
            }
            echo "</div>";
            
            // Divisível por 2
            $classe2 = $divisivel_por_2 ? 'divisible' : 'not-divisible';
            $texto2 = $divisivel_por_2 ? '✓ Divisível por 2' : '✗ Não divisível por 2';
            echo "<div class='divisibility-card $classe2'>";
            echo "<h4>÷ 2</h4>";
            echo "<p>$texto2</p>";
            if ($divisivel_por_2) {
                echo "<small>$numero ÷ 2 = " . ($numero / 2) . "</small>";
            }
            echo "</div>";
            
            echo "</div>";
            
            // Resumo
            $divisibilidades = [];
            if ($divisivel_por_10) $divisibilidades[] = "10";
            if ($divisivel_por_5) $divisibilidades[] = "5";
            if ($divisivel_por_2) $divisibilidades[] = "2";
            
            if (!empty($divisibilidades)) {
                echo "<p><strong>Resumo:</strong> O número $numero é divisível por: " . implode(", ", $divisibilidades) . "</p>";
            } else {
                echo "<p><strong>Resumo:</strong> O número $numero não é divisível por 10, 5 ou 2</p>";
            }
            
            // Explicação educativa
            echo "<div class='explanation'>";
            echo "<h4>💡 Dica educativa:</h4>";
            echo "<p><strong>Regras de divisibilidade:</strong></p>";
            echo "<ul>";
            echo "<li><strong>Por 10:</strong> Números terminados em 0</li>";
            echo "<li><strong>Por 5:</strong> Números terminados em 0 ou 5</li>";
            echo "<li><strong>Por 2:</strong> Números pares (terminados em 0, 2, 4, 6, 8)</li>";
            echo "</ul>";
            
            $ultimo_digito = $numero % 10;
            echo "<p>O número $numero termina em $ultimo_digito, por isso:</p>";
            echo "<ul>";
            if ($ultimo_digito == 0) {
                echo "<li>É divisível por 10, 5 e 2 (termina em 0)</li>";
            } elseif ($ultimo_digito == 5) {
                echo "<li>É divisível por 5 (termina em 5)</li>";
                echo "<li>Não é divisível por 2 (número ímpar)</li>";
            } elseif ($ultimo_digito % 2 == 0) {
                echo "<li>É divisível por 2 (número par)</li>";
                echo "<li>Não é divisível por 5 ou 10 (não termina em 0 ou 5)</li>";
            } else {
                echo "<li>Não é divisível por 2, 5 ou 10 (número ímpar que não termina em 5)</li>";
            }
            echo "</ul>";
            echo "</div>";
            
            echo "</div>";
        }
        ?>
        
        <a href="funcoes.php" class="back-link">← Voltar para a lista</a>
    </div>
</body>
</html>