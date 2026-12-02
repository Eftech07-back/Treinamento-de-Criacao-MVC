<?php

namespace App\Controllers;

use PDO;
use PDOException;
use App\Models\Conn;



class LoginController
{
    public function index(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $conn = Conn::getConnection();

            $nome = $_POST['Nome_Usuário'] ?? '';
            $email = $_POST['Email'] ?? '';
            $senha = password_hash($_POST['Senha'] ?? '', PASSWORD_DEFAULT);
            $data_nasc = $_POST['data_nasc'] ?? '';

            $sql = "INSERT INTO dadosusuário (Nome_Usuário, Email, Senha, data_nasc)
                    VALUES (:nome, :email, :senha, :data_nasc)";

            try {
                $res = $conn->prepare($sql);
                $res->bindValue(':nome', $nome, PDO::PARAM_STR);
                $res->bindValue(':email', $email, PDO::PARAM_STR);
                $res->bindValue(':senha', $senha, PDO::PARAM_STR);
                $res->bindValue(':data_nasc', $data_nasc, PDO::PARAM_STR);

                if ($res->execute()) {
                    print "<script>alert('Cadastro feito com sucesso!')</script>";
                    print "<script>location.href='home'</script>";
                    exit;
                }
            } catch (PDOException $e) {
                print "<script>alert('Não foi possível executar seu cadastro, tente novamente')</script>";
                print "<script>location.href='login.php</script>";
                exit;
            }
        }

        require __DIR__ . '/../views/login.php';
    }
}
