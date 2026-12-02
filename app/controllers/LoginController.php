<?php

namespace App\Controllers;

use App\Models\User;
use Dotenv\Dotenv;

require_once __DIR__ . '/../../config.php';
class LoginController
{
    // Função para instanciar os usuários na variável users
    public function index(): void
    {
             
       require __DIR__ . '/../views/login.php'; }
        
    }
