<?php

$perfilID = 1;

$perfil = match($perfilID) {
    1 => "Visitante",
    2 => "Moderador",
    3 => "Admin",
    default => throw new Exception('Invalido'),
};

echo $perfil;

// switch ($perfilID) {
//     case 1:
//         $perfil = "Visitante";
//         break;

//     case 2:
//         $perfil = "Moderador";
//         break;

//     case 3:
//         $perfil = "Administrador";
//         break;

//     default:
//         throw new \Exception("Perfil invalido");
// }

