<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
if (isset($_POST['texto'])) {
    $entrada = $_POST['texto'];
    $texto = strtolower(str_replace(' ', '', $entrada));

    if ($texto == strrev($texto)) {
        echo "Es un palindromo";
    } else {
        echo "No es un palindromo";
    }
}
?>

<form method="post">
    <input type="text" name="texto" required>
    <button type="submit">Verificar</button>
</form>
    
</body>
</html>