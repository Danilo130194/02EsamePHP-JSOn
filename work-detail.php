<?php
include_once 'funzioni.php';

// Recupera l'ID del lavoro dalla URL (se presente)
$workId = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Carica i dati dei lavori dal file JSON
$worksJson = file_get_contents('portfolio-works.json');
$works = json_decode($worksJson, true);

// Cerca il lavoro specifico tramite l'ID
$work = null;
foreach ($works as $w) {
    if ($w['id'] === $workId) {
        $work = $w;
        break;
    }
}

// Se il lavoro non viene trovato, reindirizza al portfolio
if (!$work) {
    header('Location: index.php#portfolio');
    exit;
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($work['title']); ?> - Portfolio</title>
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <?php renderMenu($arr, $selezionato, $selezionatoSub); ?>
    <main class="main-detail">
        <section class="work-detail">
            <div class="work-header">
                <!-- Titolo e meta-informazioni del lavoro -->
                <h1><?php echo htmlspecialchars($work['title']); ?></h1>
                <div class="work-meta">
                    <span class="category"><?php echo htmlspecialchars($work['category']); ?></span>
                    <span class="year"><?php echo htmlspecialchars($work['year']); ?></span>
                </div>
            </div>

            <div class="work-content">
                <div class="work-image">
                    <!-- Immagine principale del lavoro -->
                    <img src="<?php echo htmlspecialchars($work['image']); ?>" 
                         alt="<?php echo htmlspecialchars($work['title']); ?>">
                </div>

                <div class="work-info">
                    <div class="work-description">
                        <h2>Descrizione</h2>
                        <p><?php echo htmlspecialchars($work['description']); ?></p>
                    </div>

                    <div class="work-technologies">
                        <h2>Tecnologie Utilizzate</h2>
                        <ul>
                            <?php foreach ($work['technologies'] as $tech): ?>
                                <li><?php echo htmlspecialchars($tech); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="work-client">
                        <h2>Cliente</h2>
                        <p><?php echo htmlspecialchars($work['client']); ?></p>
                    </div>
                    <!-- Link per tornare alla lista dei progetti -->
                    <p><a href="index.php#portfolio" class="back-link" title="Torna alla lista dei progetti">&larr; Torna al portfolio</a></p>
                </div>
            </div>
        </section>
    </main>
    <?php renderFooter(); ?>
</body>
</html> 