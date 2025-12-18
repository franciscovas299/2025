<?php
session_start();

// Configurar zona horaria (Ecuador/Guayaquil = GMT-5)
date_default_timezone_set('America/Guayaquil');

// Recibir y procesar datos de la respuesta de Payphone
$transaction_id = $_GET['id'] ?? 'No recibido';
$client_transaction_id = $_GET['clientTransactionId'] ?? 'No recibido';
$status = $_GET['status'] ?? 'No recibido';
$status_code = $_GET['statusCode'] ?? 'No recibido';

// Validar contra datos de sesión
$session_data = $_SESSION['transaction_data'] ?? null;
$validation_passed = false;

if ($session_data && $client_transaction_id === $session_data['client_transaction_id']) {
    $validation_passed = true;
}

// Preparar resultado
$resultado = [
    "transactionId" => $transaction_id,
    "clientTransactionId" => $client_transaction_id,
    "status" => $status,
    "statusCode" => $status_code,
    "date" => date('Y-m-d H:i:s'),
    "message" => "Respuesta recibida correctamente desde Payphone",
    "sessionValidation" => $validation_passed ? "✓ Validada" : "✗ No validada",
    "allParams" => $_GET
];

// Log de la transacción
$log_file = __DIR__ . '/transactions.log';
$log_entry = date('Y-m-d H:i:s') . " | TXN: $transaction_id | Client: $client_transaction_id | Status: $status | IP: {$_SERVER['REMOTE_ADDR']}\n";
@file_put_contents($log_file, $log_entry, FILE_APPEND);
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado del Pago</title>
    <style>
        body {
            font-family: Arial;
            padding: 30px;
        }
        pre {
            background: #f4f4f4;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
        }
        .validation {
            padding: 10px;
            margin: 15px 0;
            border-radius: 5px;
            font-weight: bold;
        }
        .validation.valid {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .validation.invalid {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>

<h2>Respuesta recibida desde Payphone</h2>

<div class="validation <?php echo $validation_passed ? 'valid' : 'invalid'; ?>">
    Validación de sesión: <?php echo $validation_passed ? '✓ Transacción verificada' : '✗ No se pudo verificar'; ?>
</div>

<pre>
<?php print_r($resultado); ?>
</pre>

<h3>Todos los parámetros recibidos:</h3>
<pre>
<?php print_r($_GET); ?>
</pre>

<a href="cajita.php">⬅ Volver al Checkout</a>

<script>
// Log completo para debugging
console.log('═══════════════════════════════════════════════════════');
console.log('RESPUESTA COMPLETA DE PAYPHONE');
console.log('═══════════════════════════════════════════════════════');
console.log('Transaction ID:', '<?php echo $transaction_id; ?>');
console.log('Client Transaction ID:', '<?php echo $client_transaction_id; ?>');
console.log('Status:', '<?php echo $status; ?>');
console.log('Status Code:', '<?php echo $status_code; ?>');
console.log('Session Validation:', <?php echo $validation_passed ? 'true' : 'false'; ?>);
console.log('All GET Params:', <?php echo json_encode($_GET); ?>);
console.log('═══════════════════════════════════════════════════════');
</script>

</body>
</html>