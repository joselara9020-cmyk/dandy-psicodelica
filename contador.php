<?php

$file="contador.txt";

if(!file_exists($file)){

file_put_contents($file,0);

}

$numero=file_get_contents($file);

$numero++;

file_put_contents($file,$numero);

echo $numero;

?>