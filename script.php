<?php

$nome = 'hello word!';
var_dump($nome); // O var_dump ele imprimi, só que traz informações dizendo que elemento é

// -----------------------------

// ---- EXEMPLOS DE ARREY COM ASPAS DUPLAS ------

$carros = ["Gol", "HB20", "Uno"];

echo"<pre>";

print_r($carros); // Uma forma de imprimir como var_dump

echo $carros[0]; // Buscar um item pela lista arrey

echo"</pre>";

// ---- EXEMPLOS DE ARREY COM ASPAS SIMPLES ------

$carro = ['chave1'  => 'Bmw', 'chave2' => 'HB20s', 'chave3' => 'Onix'];

echo"<pre>";

print_r($carro);
echo $carro['chave2'];

echo"</pre>";

// ---- EXEMPLOS IMPLODE ------

$list = ['fruta1' => 'Maça', 'fruta2' => 'Uva', 'fruta3' =>'Laranja', 'fruta4' => 'Morango'];

echo "<pre>";

print_r($list);
echo implode(",",$list); // ---- busca a lsita completa!
echo $list['fruta3']; // ---- busca a o elemento especifico
echo "</pre>";



// ---- LAÇOS DE REPETIÇÃO (TEM TODOS VISTOS EM ALGORITMOS) ------

for($i = 0; $i < 5; $i++){
    echo '<br> o valor de i é' . $i;
}

// --- SIGINIFICADO DO CRUD! -----------

//  C R U D
//  R E P E
//  E A D L
//  A D A E
//  T   T T
//  E   E E
?>
