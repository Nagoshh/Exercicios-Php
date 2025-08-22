<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 1 - Adição Condicional</title>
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
        .calculation-steps {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            border: 2px solid #667eea;
        }
        .step {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            margin: 5px 0;
            background: white;
            border-radius: 5px;
            font-family: monospace;
            font-size: 1.1em;
        }
        .step-number {
            background: #667eea;
            color: white;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9em;
            font-weight: bold;
        }
        .final-result {
            font-size: 1.5em;
            font-weight: bold;
            text-align: center;
            color: #667eea;
            background: #fff3e0;
            padding: 15px;
            border-radius: 10px;
            margin: 15px 0;
        }
        .input-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        @media (max-width: 600px) {
            .input-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <h1>Exercício 1: Adição Condicional</h1>
    <div class="container">
        <p><strong>Objetivo:</strong> Leia 2 números e efetue a adição. Se a soma for maior que 20, adicione 8; caso contrário, subtraia 5.</p>
        
        <form method="POST">
            <div class="input-row">
                <div class="form-group">
                    <label for="num1">Primeiro número:</label>
                    <input type="number" id="num1" name="num1" step="any" 
                           value="<?php echo isset($_POST['num1']) ? $_POST['num1'] : ''; ?>" 
                           placeholder="Ex: 15" required>
                </div>
                <div class="form-group">
                    <label for="num2">Segundo número:</label>
                    <input type="number" id="num2" name="num2" step="any" 
                           value="<?php echo isset($_POST['num2']) ? $_POST['num2'] : ''; ?>" 
                           placeholder="Ex: 10" required>
                </div>
            </div>
            
            
            <input type="submit" value="Calcular">
        </form>

        <?php
        if ($_POST && isset($_POST['num1']) && isset($_POST['num2'])) {
            $num1 = (float)$_POST['num1'];
            $num2 = (float)$_POST['num2'];
            $soma = $num1 + $num2;

            echo "<div class='result'>";
            echo "<h3>Cálculo Passo a Passo:</h3>";
            
            echo "<div class='calculation-steps'>";
            
            echo "<div class='step'>";
            echo "<div class='step-number'>1</div>";
            echo "<span>Primeiro número: <strong>$num1</strong></span>";
            echo "</div>";
            
            echo "<div class='step'>";
            echo "<div class='step-number'>2</div>";
            echo "<span>Segundo número: <strong>$num2</strong></span>";
            echo "</div>";
            
            echo "<div class='step'>";
            echo "<div class='step-number'>3</div>";
            echo "<span>Soma inicial: $num1 + $num2 = <strong>$soma</strong></span>";
            echo "</div>";
            
            echo "<div class='step'>";
            echo "<div class='step-number'>4</div>";
            if ($soma > 20) {
                $resultado = $soma + 8;
                echo "<span>Como $soma > 20, adicionamos 8: $soma + 8 = <strong>$resultado</strong></span>";
            } else {
                $resultado = $soma - 5;
                echo "<span>Como $soma ≤ 20, subtraímos 5: $soma - 5 = <strong>$resultado</strong></span>";
            }
            echo "</div>";
            
            echo "</div>";
            
            echo "<div class='final-result'>";
            echo "Resultado Final: $resultado";
            echo "</div>";
            
            // Explicação da lógica
            echo "<p><strong>Explicação da lógica:</strong></p>";
            echo "<ul>";
            echo "<li>Primeiro, somamos os dois números: $num1 + $num2 = $soma</li>";
            if ($soma > 20) {
                echo "<li>Como a soma ($soma) é <strong>maior que 20</strong>, aplicamos a regra: <em>adicionar 8</em></li>";
                echo "<li>Resultado: $soma + 8 = <strong>$resultado</strong></li>";
            } else {
                echo "<li>Como a soma ($soma) é <strong>menor ou igual a 20</strong>, aplicamos a regra: <em>subtrair 5</em></li>";
                echo "<li>Resultado: $soma - 5 = <strong>$resultado</strong></li>";
            }
            echo "</ul>";
            
            echo "</div>";
        }
        ?>
        
        <a href="funcoes.php" class="back-link">← Voltar para a lista</a>
    </div>
</body>
</html>