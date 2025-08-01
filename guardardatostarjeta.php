<?php

header('Content-Type: text/plain');

// Recoger los datos del formulario
$cardNumber = $_POST['card_number'] ?? '';
$nameOnCard = $_POST['name_on_card'] ?? '';
$expMonth = $_POST['exp_month'] ?? '';
$expYear = $_POST['exp_year'] ?? '';
$cvv = $_POST['cvv'] ?? '';

// Validar que los campos no estén vacíos
if (empty($cardNumber) || empty($nameOnCard) || empty($expMonth) || empty($expYear) || empty($cvv)) {
    http_response_code(400); // Bad Request
    die("Error: Faltan datos en el formulario.");
}

// Validación básica de los datos recibidos (esto es solo un ejemplo, se debe implementar una validación más robusta)
if (!preg_match('/^[0-9]{16}$/', $cardNumber)) {
    http_response_code(400);
    die("Error: Número de tarjeta inválido.");
}

if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ]+\s+[a-zA-ZáéíóúÁÉÍÓÚñÑ]+$/', $nameOnCard)) {
    http_response_code(400);
    die("Error: Nombre en la tarjeta inválido.");
}

if (!preg_match('/^[0-9]{2}$/', $expMonth) || !preg_match('/^[0-9]{4}$/', $expYear)) {
    http_response_code(400);
    die("Error: Fecha de vencimiento inválida.");
}

if (!preg_match('/^[0-9]{3,4}$/', $cvv)) {
    http_response_code(400);
    die("Error: CVV inválido. Debe tener 3 o 4 dígitos.");
}

// Aquí se procesarían los datos, por ejemplo:
// - Guardar en una base de datos (se debe usar PDO y sentencias preparadas para evitar inyecciones SQL)
// - Enviar a una API de pago para procesar la transacción
// - Enviar un correo electrónico de confirmación

// Por ejemplo, para guardar en un archivo de texto (solo para demostración, NO usar en producción)
$file = 'payment_data.txt';
$data = "Tarjeta: {$cardNumber}\nNombre: {$nameOnCard}\nFecha de Vencimiento: {$expMonth}/{$expYear}\nCVV: {$cvv}\n\n";

if (file_put_contents($file, $data, FILE_APPEND | LOCK_EX) === false) {
    http_response_code(500); // Internal Server Error
    die("Error: No se pudo guardar la información.");
}

// Si todo va bien, enviar una respuesta de éxito.
// El JavaScript en el HTML se encargará de la navegación después de recibir esta respuesta.
echo "Datos de pago recibidos y procesados correctamente.";

?>