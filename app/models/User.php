<?php

namespace app\Models;


class User {

public function getAllUsers(): array{
return [
["Nome" => "Jonathas" , "Sobrenome" => "john"],
["Nome" => "Raimunda" , "Sobrenome" => "Silva"],
];
}
}