<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $nota = trim($_POST['nota']);
    $data = trim($_POST['data']);

    if ($nome && $nota && $data) {
        $linha = "$data + $nota + $nome" . PHP_EOL;
        file_put_contents('notas.txt', $linha, FILE_APPEND);
        echo "<script>alert('Nota salva com sucesso!'); window.location.href = 'index.html';</script>";
    } else {
        echo "<script>alert('Todos os campos são obrigatórios!'); window.history.back();</script>";
    }
} else {
    header("Location: index.html");
    exit();
}
?>
