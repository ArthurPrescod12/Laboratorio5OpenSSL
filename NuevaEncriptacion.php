<?php
$mensaje = "";
$claveUsuario = "";
$ivHex = "";
$cifrado = "";
$descifrado = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $mensaje = trim($_POST["mensaje"] ?? "");
    $claveUsuario = trim($_POST["clave"] ?? "");

    if ($mensaje === "" || $claveUsuario === "") {

        $error = "Debe completar ambos campos.";

    } else {

        $metodo = "AES-128-CBC";

        // Normalizar clave a 16 caracteres
        $clave = substr(str_pad($claveUsuario, 16, "0"), 0, 16);

        // Generar IV dinámico
        $iv = openssl_random_pseudo_bytes(
            openssl_cipher_iv_length($metodo)
        );

        // Convertir IV a hexadecimal
        $ivHex = bin2hex($iv);

        // Cifrar mensaje
        $cifrado = openssl_encrypt(
            $mensaje,
            $metodo,
            $clave,
            0,
            $iv
        );

        // Descifrar mensaje
        $descifrado = openssl_decrypt(
            $cifrado,
            $metodo,
            $clave,
            0,
            $iv
        );
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Encriptación con OpenSSL</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <h1>Cifrado Simétrico con OpenSSL</h1>
    <form method="POST">
        <label>Mensaje en claro:</label>
        <textarea name="mensaje" rows="5" required><?php echo htmlspecialchars($mensaje); ?></textarea>
        <label>Clave secreta:</label>
        <input type="text" name="clave" value="<?php echo htmlspecialchars($claveUsuario); ?>" required>
        <button type="submit">Cifrar mensaje</button>
        <a href="NuevaEncriptacion.php" class="btn-limpiar">Limpiar</a>
    </form>
    <?php if ($error): ?>
        <p class="error">
            <?php echo $error; ?>
        </p>
    <?php endif; ?>
    <?php if ($cifrado): ?>
        <div class="resultados">
            <h2>Resultados</h2>
            <h3>Vector de Inicialización (IV)</h3>
            <p><?php echo $ivHex; ?></p>
            <h3>Texto cifrado</h3>
            <p><?php echo $cifrado; ?></p>
            <h3>Texto descifrado</h3>
            <p><?php echo htmlspecialchars($descifrado); ?></p>
        </div>
    <?php endif; ?>
</body>
</html>