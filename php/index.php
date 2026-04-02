<?php

require '../phpqrcode/qrlib.php';


$lien = "";

$qrImage = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['lien'])) {
    $lien = $_POST['lien'];
   

    //   dossier pas existant
    if (!file_exists('qrcodes')) {
        mkdir('qrcodes');
    }
    // ça c'est le chemin j'ai mis png parce que c'est representé sous forme d'image
    $chemin = 'qrcodes/'.time();".png";
    QRcode::png($lien, $chemin, QR_ECLEVEL_L, 6);

    $qrImage = $chemin;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Code QR </title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">
    <h1> Code QR </h1>
    <p> Entre ton <strong>lien </strong></p>
    <form method="POST">
        <input type="text" name="lien"  required>
        
        <button type="submit">Générer mon QR </button>

    </form>
<!-- Ici c'est pour verifier que le qr exite  -->
    <?php if ($qrImage): ?>
        <h3> QR généré </h3>
        <img src="<?= $qrImage ?>" alt="QR Wave">
        <br>
        <a href="<?= $qrImage ?>" download class="telecharge"> Télécharger le QR</a>
        
    <?php endif; ?>
    </div>

</body>
</html>