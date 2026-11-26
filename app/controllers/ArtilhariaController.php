<?php
namespace App\Controllers;
use App\Models\User;
use Dotenv\Dotenv;
require_once __DIR__ . '/../../config.php';
class ArtilhariaController
{
    // Função para instanciar os usuários na variável users
    public function index(): array
    {
$apiKey = $_ENV['API_FUTEBOL_KEY'];
        $url = 'https://api.api-futebol.com.br/v1/campeonatos/10/artilharia';

        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer {$apiKey}",
                "Content-Type: application/json",
                "Accept: application/json"
            ]
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            echo 'Erro na requisição: ' . curl_error($ch);
        } else {
            $dados = json_decode($response, true);
            echo '<pre>';
            print_r($dados);
            return ($dados);
            echo '</pre>';
        }

        curl_close($ch);

        require __DIR__ . '/../views/artilharia.php';
    }
}
?>
