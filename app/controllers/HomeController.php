<?php 
namespace App\Controllers;
use App\Models\User;
class HomeController{

public function index():void{
$modelUser = new User ();
$modelUser -> getAllUsers();
 


require __DIR__ . '/../views/home.php';}
}
