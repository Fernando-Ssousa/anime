<?php
header('Content-Type: application/json'); // Define o tipo de conteúdo como JSON

$dadosAnime = []; // Array para armazenar os dados do anime

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['anime'])) {
    $anime = urlencode($_POST['anime']); // Codifica o termo de busca
    $url = "https://kitsu.io/api/edge/anime?filter[text]=$anime"; // URL da Kitsu API

    // Inicia a requisição cURL para a API Kitsu
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json', // Define o tipo de conteúdo como JSON
    ]);

    // Executa a requisição
    $resposta = curl_exec($ch);

    // Verifica se ocorreu algum erro na requisição
    if (curl_errno($ch)) {
        echo json_encode(['error' => curl_error($ch)]);
        exit;
    }

    curl_close($ch);

    // Decodifica a resposta JSON
    $data = json_decode($resposta, true);

    // Verifica se existem dados de anime
    if (!empty($data['data'])) {
        foreach ($data['data'] as $item) {
            $dadosAnime[] = [
                'title' => $item['attributes']['canonicalTitle'], // Título do anime
                'image_url' => $item['attributes']['posterImage']['original'], // URL da imagem
                'synopsis' => $item['attributes']['synopsis'], // Sinopse
            ];
        }
    }
}

echo json_encode($dadosAnime); // Retorna os dados como JSON
?>
