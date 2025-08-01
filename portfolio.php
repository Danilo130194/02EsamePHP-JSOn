<?php
// Carica il file JSON con i lavori del portfolio
$contenuto = file_get_contents('portfolio-works.json');
$lavori = json_decode($contenuto, true);
?>
<?php renderMenu($arr, $selezionato, $selezionatoSub); ?>
<section class="banner">
  <h1>Portfolio</h1>
</section>
<div class="container">
  <h1>Portfolio</h1>
  <ul>
    <?php foreach ($lavori as $lavoro): ?>
      <li>
        <!-- Titolo del lavoro -->
        <h2><?= $lavoro['title'] ?></h2>
        <!-- Immagine rappresentativa del lavoro -->
        <img src="<?= $lavoro['image'] ?>" alt="<?= $lavoro['title'] ?>" width="200">
        <!-- Descrizione del lavoro -->
        <p><?= $lavoro['description'] ?></p>
        <!-- Link ai dettagli del lavoro -->
        <a href="work-detail.php?id=<?= $lavoro['id'] ?>" title="Vedi i dettagli di <?= htmlspecialchars($lavoro['title']) ?>">Vedi Dettagli</a>
      </li>
    <?php endforeach; ?>
  </ul>
</div>