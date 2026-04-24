<?php

$nombre = $_POST["nombre"];

$edad = $_POST["edad"];

if($edad>= 18) {
echo "Hola" . $nombre. "tenes" .$edad. ".Sos mayor de edad";
}
    else {echo "Hola" . $nombre . "tenes" .  $edad . "Sos menor de edad";
    }
