<?php

$dados = [
    'nome' => 'Chico Pezão',
    'cidade' => 'Caucaia',
    'time' => 'Mulambo Futebol Clube',
];

extract($dados);

echo $nome.PHP_EOL;
echo $time.PHP_EOL;
