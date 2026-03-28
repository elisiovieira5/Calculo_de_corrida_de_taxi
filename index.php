<?php
include 'CalcularCorrida.php';
include 'ExibirCorrida.php';
const TAXA_CORRIDA = 23;
$motorista="Elisio Vieira";
$passageiro= "Azevedo";
$local_origem = "Centralidade do Quilomosso";
$destino="Popular";
$distancia=87;
$FimDeSemana=true ;
$preco=CalcularCorrida($distancia, TAXA_CORRIDA, $FimDeSemana);
ExibirCorrida($motorista, $passageiro, $local_origem, $destino, TAXA_CORRIDA, $distancia, $FimDeSemana,$preco);
?>