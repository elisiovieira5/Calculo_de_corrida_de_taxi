<?php
function ExibirCorrida(string $motorista, string $passageiro,  string $origem, string $destino , float $taxa, float $corrida, string $fimdesemana, float $preco): void{
    echo "Motorista: " . $motorista . "<br>";
    echo "Passageiro: " . $passageiro . "<br>";
    echo "Local de Origem: " . $origem . "<br>";
    echo "Destino: " . $destino . "<br>";
    echo "Taxa: " . $taxa . "<br>";
    echo "Distancia: " . $corrida . "<br>";
    echo "Fim de Semana: " . ($fimdesemana ? "SIM" : "NAO"). "<br>";
    echo "---------------------------------------- " . "<br>";
    echo "PRECO: " . $preco;
    }
?>