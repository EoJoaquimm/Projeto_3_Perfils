<?php
// Protege a função contra redeclaração
if (!function_exists('renderizar_card_membro')) {
    function renderizar_card_membro($membro) {
        // Caminho da imagem
        $caminhoImagem = 'imagens/' . $membro['imagem'];

        // Se a imagem não existir, usar fallback
        if (!file_exists($caminhoImagem)) {
            $caminhoImagem = 'imagens/fallback.jpg'; // Coloque uma imagem padrão aqui
        }

        echo "
        <div class='col-md-4 mb-4'>
            <div class='card shadow-sm'>
                <img src='{$caminhoImagem}' class='card-img-top' alt='{$membro['nome']}'>
                <div class='card-body'>
                    <h5 class='card-title'>{$membro['nome']}</h5>
                    <p class='card-text'><strong>{$membro['cargo']}</strong></p>
                    <p class='card-text'>{$membro['bio']}</p>
                </div>
            </div>
        </div>
        ";
    }
}
?>
