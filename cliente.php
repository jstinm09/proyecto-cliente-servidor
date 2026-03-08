<?php
$host = "127.0.0.1";
$port = 5000;

$client = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
if ($client === false) {
    die("Error al crear el socket del cliente\n");
}

if (!socket_connect($client, $host, $port)) {
    die("Error al conectar con el servidor\n");
}

$payload = "MSG|cliente1|Hola servidor\n";

socket_write($client, $payload, strlen($payload));

echo "Payload enviado: $payload";

$respuesta = socket_read($client, 1024);
if ($respuesta === false) {
    die("Error al leer la respuesta del servidor\n");
}

echo "Respuesta del servidor: $respuesta\n";

socket_close($client);

echo "Socket del cliente cerrado correctamente\n";
?>
