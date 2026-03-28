<?php function CalcularCorrida( float $distanciaKM, float $taxa, $fimdesemana): float{
$corrida=$distanciaKM * $taxa;
if ($fimdesemana){
    $corrida = $corrida * 1.05;
}
return $corrida;
}
?>