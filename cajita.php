
<?php
session_start();

date_default_timezone_set('America/Guayaquil');

// Configuración de credenciales Payphone
$token = 'OSv9mDcsu1GtXXx1kSPIWokdrJPiwHlR0SY9N5uA_M0HuZzXjMuGJK60fpATGn-KFzVYEY_CBuqz3pstpYZM0tlr-QJg8-TfMaU7s7llCSJsu3Qs9fphA2c-f9a7gFOyYoGWnK9k57GbWK5PG-l47Ol-5CAVY11B-KtWJzWMAXuDsIW_FW0GhiwK65YuhJzUwN36aZqUsuWD3UAMABPrWN0Gxdb64B3wYQFUeEI8ttmMd5btNYGn41j-FSdMAsA4QrY80A1HV_OLGduHd0EhxS7eHiKj53tqg0TNRQwq6l3XYj2XirkfDRtMeHfMoIUZLsYyqA';
$store_id = '449bb504-b791-4d73-af89-8ede60dbc49f';

// Generación de ID único para la transacción
$client_transaction_id = 'TEST-' . uniqid();
$monto_total = 115;
$monto_sin_impuestos = 100;
$impuestos = 15;
$referencia = 'Compra de prueba académica';

// Guardar datos en sesión para validación posterior
$_SESSION['transaction_data'] = [
    'client_transaction_id' => $client_transaction_id,
    'amount' => $monto_total,
    'reference' => $referencia,
    'timestamp' => time()
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Checkout Payphone</title>

    <link rel="stylesheet" href="https://cdn.payphonetodoesposible.com/box/v1.1/payphone-payment-box.css">
    <script type="module" src="https://cdn.payphonetodoesposible.com/box/v1.1/payphone-payment-box.js"></script>
</head>
<body>

<div id="pp-button"></div>

<script>
window.addEventListener('DOMContentLoaded', () => {
    
    console.log('Inicializando Payphone Payment Box...');
    console.log('Client Transaction ID:', "<?php echo $client_transaction_id; ?>");
    console.log('Monto Total:', <?php echo $monto_total; ?>);
    
    try {
        // Inicializar el botón de pago de Payphone
        const ppb = new PPaymentButtonBox({
            token: "<?php echo $token; ?>",
            storeId: "<?php echo $store_id; ?>",
            clientTransactionId: "<?php echo $client_transaction_id; ?>",
            reference: "<?php echo $referencia; ?>",
            amount: <?php echo $monto_total; ?>,
            amountWithTax: <?php echo $monto_sin_impuestos; ?>,
            tax: <?php echo $impuestos; ?>,
            urlResponse: "<?php echo 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/respuesta.php'; ?>"
        });

        // Renderizar el botón en el contenedor
        ppb.render("pp-button");
        
        console.log('Botón de Payphone renderizado correctamente');
        
    } catch (error) {
        console.error('Error al inicializar Payphone:', error);
        alert('Error al cargar el sistema de pagos. Por favor, recarga la página.');
    }
});
</script>

</body>
</html>