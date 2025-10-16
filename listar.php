<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Notas Salvas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f9fc;
            padding: 20px;
        }
        h2 {
            color: #007bff;
        }
        .nota {
            background: #fff;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #007bff;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <h2>Notas Salvas</h2>

    <?php
    $arquivo = 'notas.txt';

    if (file_exists($arquivo)) {
        $linhas = file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (count($linhas) > 0) {
            foreach ($linhas as $linha) {
                echo "<div class='nota'>" . htmlspecialchars($linha) . "</div>";
            }
        } else {
            echo "<p>Nenhuma nota cadastrada ainda.</p>";
        }
    } else {
        echo "<p>Arquivo de notas não encontrado.</p>";
    }
    ?>

    <a href="index.html">← Voltar para o formulário</a>

</body>
</html>
