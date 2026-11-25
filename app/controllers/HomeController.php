<?php 
namespace App\Controllers;
use App\Models\User;
class HomeController{

//função para instanciar os usuários na variável users
public function index():void{
$modelUser = new User ();
 $users = $modelUser -> getAllUsers();



require __DIR__ . '/../views/home.php';}
}
