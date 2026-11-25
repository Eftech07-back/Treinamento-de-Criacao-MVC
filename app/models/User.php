<?php

namespace app\Models;


class User {
//banco de dados simulados
public function getAllUsers(): array{
return [
["Nome" => "Jonathas" , "Sobrenome" => "john"],
["Nome" => "Raimunda" , "Sobrenome" => "Silva"],
];
}
}