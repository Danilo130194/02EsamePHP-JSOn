<?php
include_once 'funzioni.php';

// Leggi l'ID dalla URL (se presente)
$id = $_GET['id'] ?? null;

// Carica il file JSON del menu
$jsonData = file_get_contents('menu.json');
if ($jsonData === false) {
    die("Errore nel caricamento del file menu.json");
}

// Decodifica il JSON in array associativo
$data = json_decode($jsonData, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    die("Errore nel parsing del file JSON");
}

// Cerca il dettaglio della voce di menu corrispondente all'ID
$dettaglio = null;
foreach ($data as $categoria) {
    foreach ($categoria['sub'] as $card) {
        if ($card['id'] == $id) {
            $dettaglio = $card;
            break 2; // Esce da entrambi i cicli
        }
    }
}
?>

<!DOCTYPE html>
<html lang="it">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pagina Home-Develope</title>
  <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <div class="container">
        <?php if ($dettaglio): ?>
            <!-- Mostra il dettaglio della voce di menu trovata -->
            <h1><?php echo htmlspecialchars($dettaglio['nome']); ?></h1>
            <p><?php echo htmlspecialchars($dettaglio['title']); ?></p>
        <?php else: ?>
            <!-- Messaggio di errore se l'elemento non esiste -->
            <h1>Pagina non trovata</h1>
            <p>L'elemento richiesto non esiste.</p>
        <?php endif; ?>
    </div>
</body>

</html>
