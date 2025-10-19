<?php
require_once 'dados.php';
require_once 'funcoes.php';
?>
<!DOCTYPE html>
<html lang='pt-br'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Nossa Equipe</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>
    <style>
        body { background-color: #f8f9fa; }
        h1 { margin: 40px 0 20px; }
        .card img { height: 300px; object-fit: cover; }
    </style>
</head>
<body>
    <div class='container'>
        <h1 class='text-center'>Conheça Nossa Equipe</h1>
        <p class='text-center text-muted mb-5'>Com nosso time, você pode esperar atenção personalizada e designs envolventes.</p>
        <div class='row'>
            <?php
            foreach ($equipe as $membro) {
                renderizar_card_membro($membro);
            }
            ?>
        </div>
    </div>
    <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js'></script>
</body>
</html>
