<?php
$hora = date("h:i:s");
$archivo = fopen("ingresos.txt", "a");

if($archivo){
    $mensaje="Se Ingresó en esta hora exácta:".$hora."\n";
    fwrite($archivo,$mensaje);
    fclose($archivo);
    echo "nuevo ingreso detectado";
}