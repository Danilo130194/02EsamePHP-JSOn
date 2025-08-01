<?php
// Includo le funzioni personalizzate e la classe Utility
include_once 'funzioni.php';
require_once('Utility.php');

use MieClassi\Utility as UT;

// Inizializzo le variabili del form di contatto
$nome = $cognome = $email = $telefono = $argomento = $oggetto = $testo = "";
$clsErroreNome = $clsErroreCognome = $clsErroreEmail = $clsErroreTelefono = 
$clsErroreArgomento = $clsErroreOggetto = $clsErroreTesto = "";
$inviato = false;

// Gestione invio del form di contatto
if (UT::richiestaHTTP("inviato") == 1) {
    $valido = 0;
    $clsErrore = ' class="errore" ';
    
    // Recupero i dati inviati dal form
    $nome = UT::richiestaHTTP("nome");
    $cognome = UT::richiestaHTTP("cognome");
    $email = UT::richiestaHTTP("email");
    $telefono = UT::richiestaHTTP("telefono");
    $argomento = UT::richiestaHTTP("argomento");
    $oggetto = UT::richiestaHTTP("oggetto");
    $testo = UT::richiestaHTTP("testo");

    // Validazione dei dati del form
    // Controllo nome
    if (($nome != "") && (strlen($nome) <= 25)) {
        $clsErroreNome = "";
    } else {
        $valido++;
        $clsErroreNome = $clsErrore;
        $nome = "";
    }
    // Controllo cognome
    if (($cognome != "") && UT::controllaRangeStringa($cognome, 0, 25)) {
        $clsErroreCognome = "";
    } else {
        $valido++;
        $clsErroreCognome = $clsErrore;
        $cognome = "";
    }
    // Controllo email (formato e lunghezza)
    if (($email != "") && UT::controllaRangeStringa($email, 10, 100) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $clsErroreEmail = "";
    } else {
        $valido++;
        $clsErroreEmail = $clsErrore;
        $email = "";
    }
    // Controllo telefono (opzionale)
    if (($telefono == "") || UT::controllaRangeStringa($telefono, 5, 20)) {
        $clsErroreTelefono = "";
    } else {
        $valido++;
        $clsErroreTelefono = $clsErrore;
        $telefono = "";
    }
    // Controllo argomento (obbligatorio)
    if ($argomento != "") {
        $clsErroreArgomento = "";
    } else {
        $valido++;
        $clsErroreArgomento = $clsErrore;
        $argomento = "";
    }
    // Controllo oggetto
    if (($oggetto != "") && UT::controllaRangeStringa($oggetto, 4, 100)) {
        $clsErroreOggetto = "";
    } else {
        $valido++;
        $clsErroreOggetto = $clsErrore;
        $oggetto = "";
    }
    // Controllo testo del messaggio
    if (($testo != "") && UT::controllaRangeStringa($testo, 10, 500)) {
        $clsErroreTesto = "";
    } else {
        $valido++;
        $clsErroreTesto = $clsErrore;
        $testo = "";
    }
    // Se non ci sono errori, il form è valido
    $inviato = ($valido == 0);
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

<?php
// Controllo se le variabili per il menu sono definite (per evitare errori)
if (!isset($arr)) $arr = [];
if (!isset($selezionato)) $selezionato = null;
if (!isset($selezionatoSub)) $selezionatoSub = null;
?>
<?php renderMenu($arr, $selezionato, $selezionatoSub); ?>
<!-- <div id="main"></div> -->
<section class="cover" role="banner" id="home" data-nome="Home" title="Vai alla Home page">
    <h1>Benvenuto sul mio sito web</h1>
    <p>Scorri verso il basso per scoprire i miei contenuti</p>
    <!-- Pulsante per scorrere alla sezione portfolio -->
    <a href="index.php#2" class="button" title="Scorri alla sezione portfolio">Scorri verso i nostri contenuti</a>
</section>

<main>
  <!-- Sezione Portfolio -->
  <section class="portfolio" id="2" data-nome="Portfolio" title="vai alla sezione portfolio">
    <h2>Portfolio</h2>
    <p>In questa sezione andrò a illustrare tutto il percorso che andremmo a fare insieme...</p>
    <?php
    // Carico i lavori dal file JSON
    $worksJson = file_get_contents('portfolio-works.json');
    $works = json_decode($worksJson, true);
    ?>
    <div class="portfolio-grid">
      <?php foreach ($works as $work): ?>
        <div class="portfolio-item">
          <!-- Ogni lavoro è un link alla pagina di dettaglio -->
          <a href="work-detail.php?id=<?php echo $work['id']; ?>" class="portfolio-link" title="Visualizza dettagli del progetto <?php echo htmlspecialchars($work['title']); ?>">
            <img src="<?php echo htmlspecialchars($work['image']); ?>" 
                 alt="<?php echo htmlspecialchars($work['title']); ?>">
            <div class="portfolio-overlay">
              <h3><?php echo htmlspecialchars($work['title']); ?></h3>
              <p><?php echo htmlspecialchars($work['category']); ?></p>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Sezione Chi Siamo -->
  <section class="about" id="3" data-nome="Chi Siamo" title="vai alla sezione chi siamo">
    <h2>Chi Siamo</h2>
    <p>Una breve descrizione che spiega chi siamo.</p>
    <div class="row company-info">
      <h3>La nostra storia</h3>
      <p>C'era una volta a Kriens, una piccola città svizzera ai piedi delle montagne, tre amici appassionati di tecnologia: Danilo, Giulio e Lucia. Tutti e tre erano appassionati di sviluppo web fin dai tempi del liceo, dove passavano le ore a programmare insieme e a sognare di creare qualcosa di grande.
        Un giorno decisero di mettere le loro competenze insieme e fondarono una piccola azienda di sviluppo web nel garage di Danilo. Non avevano molto all'inizio, ma con determinazione e creatività riuscirono a ottenere i primi clienti locali. Il loro lavoro era così buono che il passaparola cominciò a diffondersi rapidamente.
        Giulio era il genio del design, Lucia il mago del back-end e Danilo il visionario che sapeva come portare avanti l'azienda. Grazie alla loro collaborazione e alla qualità del loro lavoro, l'azienda crebbe rapidamente. Presto, i clienti provenivano non solo da Kriens o dalla Svizzera, ma da tutto il mondo.
        Il loro punto di svolta arrivò quando un cliente internazionale rimase così colpito dal loro lavoro che li raccomandò ad altre grandi aziende. Da quel momento in poi, l'azienda dei tre amici decollò veramente. Assunsero nuovi talenti, aprirono uffici in diverse città e divennero leader nel loro settore.
        Oggi, l'azienda di web development fondata da Danilo, Giulio e Lucia è un punto di riferimento mondiale nell'innovazione digitale. Continuano a crescere, a sviluppare tecnologie all'avanguardia e a ispirare nuove generazioni di sviluppatori. La loro storia dimostra che con passione, impegno e una grande squadra,
        è possibile realizzare grandi cose, anche partendo da una piccola città come Kriens.</p>
    </div>
    <div class="row mission-vision">
      <h3>La nostra missione</h3>
      <p>La nostra missione è di trasformare le idee in realtà digitale, fornendo soluzioni innovative e di alta qualità che superano
        le aspettative dei nostri clienti in tutto il mondo. Vogliamo essere i pionieri nel settore dello sviluppo web,
        guidati dalla passione per la tecnologia e dalla costante ricerca dell'eccellenza.</p>
      <h3>La nostra visione</h3>
      <p>La nostra visione è di diventare un punto di riferimento globale nel campo dello sviluppo web, riconosciuti per la nostra creatività,
        competenza tecnica e capacità di fornire soluzioni su misura che spingono i limiti dell'innovazione digitale. Vogliamo ispirare e guidare altri nel settore,
        creando un impatto positivo non solo per i nostri clienti, ma anche per la comunità tecnologica nel suo insieme.</p>
    </div>
  </section>

  <!-- Sezione Contatti -->
  <section class="contact" id="4" data-nome="Contatti" title="vai alla sezione contatti">
    <h2>Contatti</h2>
    <?php if (!$inviato): ?>
        <p>
            <!-- Spiegazione sulla validazione lato server -->
            Aggiungo al tag FORN l'attributo "novalidate" per riuscire a validare lato server senza che il browser mi blocchi l'invio dei dati.<br>
            In situazione normale (quindi in produzione) non lo inserirei se non in casi eccezionali lasciando la validazione sia al browser che al server.<br>
            Il server deve sempre avere il controllo della situazione per evitare problemi di sicurezza e quindi una validazione lato server è sempre preferibile ad una lato client facilmente aggirabile.
        </p>
        <form action="index.php?inviato=1#4" method="POST" novalidate>
            <fieldset>
                <legend>Contattaci</legend>
                <!-- Ogni campo del form mostra un errore se la validazione fallisce -->
                <label for="nome" <?php echo $clsErroreNome; ?>>Nome <span>*</span></label>
                <input type="text" id="nome" name="nome" placeholder="Nome" required maxlength="25" value="<?php echo htmlspecialchars($nome); ?>" />
                <label for="cognome" <?php echo $clsErroreCognome; ?>>Cognome</label>
                <input type="text" id="cognome" name="cognome" placeholder="Cognome" maxlength="25" value="<?php echo htmlspecialchars($cognome); ?>" />
                <label for="email" <?php echo $clsErroreEmail; ?>>E-mail <span>*</span></label>
                <input type="email" id="email" name="email" placeholder="E-mail" required maxlength="100" minlength="10" value="<?php echo htmlspecialchars($email); ?>" />
                <label for="telefono" <?php echo $clsErroreTelefono; ?>>Telefono</label>
                <input type="tel" id="telefono" name="telefono" placeholder="Telefono" maxlength="20" minlength="5" value="<?php echo htmlspecialchars($telefono); ?>" />
                <label for="argomento" <?php echo $clsErroreArgomento; ?>>Argomento <span>*</span></label>
                <select name="argomento" id="argomento" required>
                    <option value="" <?php echo ($argomento == "") ? 'selected' : ''; ?>>Seleziona argomento</option>
                    <option value="1" <?php echo ($argomento == 1) ? 'selected' : ''; ?>>Informazioni</option>
                    <option value="2" <?php echo ($argomento == 2) ? 'selected' : ''; ?>>Assistenza</option>
                </select>
                <label for="oggetto" <?php echo $clsErroreOggetto; ?>>Oggetto <span>*</span></label>
                <input type="text" id="oggetto" name="oggetto" placeholder="Oggetto" required maxlength="100" value="<?php echo htmlspecialchars($oggetto); ?>" />
                <label for="testo" <?php echo $clsErroreTesto; ?>>Testo <span>*</span></label>
                <textarea id="testo" name="testo" placeholder="Testo" required maxlength="500"><?php echo htmlspecialchars($testo); ?></textarea>
                <button type="submit">Contattaci</button>
            </fieldset>
        </form>
    <?php else: 
        // Se il form è stato inviato correttamente, mostro il riepilogo dei dati
        $argomento = ($argomento == 1) ? "Informazioni" : "Assistenza";
        $str = "<strong>Nome:</strong> %s<br>" .
               "<strong>Cognome:</strong> %s<br>" .
               "<strong>E-Mail:</strong> %s<br>" .
               "<strong>Telefono:</strong> %s<br>" .
               "<strong>Argomento:</strong> %s<br>" .
               "<strong>Oggetto:</strong> %s<br>" .
               "<strong>Testo:</strong><br>%s<br>";
        $str = sprintf(
            $str,
            htmlspecialchars($nome),
            htmlspecialchars($cognome),
            htmlspecialchars($email),
            htmlspecialchars($telefono),
            htmlspecialchars($argomento),
            htmlspecialchars($oggetto),
            nl2br(htmlspecialchars($testo))
        );
        echo "<h3>Grazie per averci contattato</h3>Ecco il riepilogo dei tuoi dati:<br><br>$str";
        // Salvo i dati su file di testo
        $strFile = str_replace('<br>', chr(10), $str);
        $file = 'modulocontatto.txt';
        $strFile = str_repeat("-", 30) . chr(10) . $strFile . chr(10) . str_repeat("-", 30) . chr(10);
        $rit = UT::scriviTesto($file, $strFile);
        if ($rit) {
            echo "<br>" . str_repeat("-", 30) . "<br>Modulo inviato correttamente<br>";
        } else {
            echo "<br>" . str_repeat("-", 30) . "<br>Problema nell'invio del modulo<br>";
        }
    endif; ?>
  </section>
</main>
<?php renderFooter(); ?>
</body>
</html>