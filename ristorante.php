<?php
$isSubmitted = isset($_POST['submit']);
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Ristorante Magico</title>
</head>
<body>

<?php if(!$isSubmitted): ?>

    <h1>Benvenuto al Ristorante Magico</h1>
    <form method="post">
        Nome: <input type="text" name="nome"><br>
        Piatto preferito: <input type="text" name="piatto"><br>
        Allergie:<br>
        <input type="checkbox" name="allergie[]" value="Glutine"> Glutine<br>
        <input type="checkbox" name="allergie[]" value="Lattosio"> Lattosio<br>
        <input type="checkbox" name="allergie[]" value="Frutta secca"> Frutta secca<br>
        <input type="checkbox" name="allergie[]" value="Crostacei"> Crostacei<br>
        <input type="submit" name="submit" value="Invia">
    </form>

<?php else: ?>

    <?php
    $nome = trim($_POST['nome']);
    $piatto = trim($_POST['piatto']);
    $allergie = isset($_POST['allergie']) ? $_POST['allergie'] : [];

    
    if($nome != ""){
        echo "<h2>Ciao, $nome!</h2>";
    } else {
        echo "<h2>Ciao ospite speciale!</h2>";
    }

    
    if($piatto != ""){
        echo "Hai scelto: $piatto<br>";
    } else {
        echo "Non hai indicato nessun piatto, ti sorprenderemo!<br>";
    }

    
    if(count($allergie) > 0){
        echo "Allergie segnalate: " . implode(", ", $allergie) . "<br>";
    } else {
        echo "Nessuna allergia indicata.<br>";
    }

    // Curiosità: IP
    $ip = $_SERVER['REMOTE_ADDR'];
    echo "La tua richiesta arriva dall'indirizzo IP: $ip";
    ?>

<?php endif; ?>

</body>
</html>
