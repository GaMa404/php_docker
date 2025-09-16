<?php
// var_dump ($_SERVER)
// Exemplo
// docker build -t tiagotas/php_app:v1
// acessar http://localhost:8080

try {
    $dsn = 'mysql:host=meu_servidor_mysql;dbname=minha_app'
    $cnn = new PDO($dsn, 'root', 'root')

    $teste = $cnn->query('show variables')

    while($row = $state->fetch())
        echo "<p>Name: {$row[0]} : {$row[1]} </p>";

} catch(Exception $e){
    echo "Eror " . $e->getMessage();
}