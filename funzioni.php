<?php
ini_set("auto_detect_line_endings", true);

require_once('Utility.php');
use MieClassi\Utility as UT;

// Carica il menu dal file JSON tramite funzione utility
$file = "menu.json";
$arr = json_decode(UT::leggiTesto($file));
// Recupera la voce selezionata dal menu (se presente nella richiesta)
$selezionato = UT::richiestaHTTP("selezionato") ?? 1;
$selezionatoSub = UT::richiestaHTTP("selezionatoSub");
?>

<!DOCTYPE html>
<html lang="it">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pagina Home-Develope</title>
  <link href="css/style.css" rel="stylesheet">
  <script>
// Script per la gestione del menu su dispositivi mobili
// Permette di aprire/chiudere i sottomenu cliccando sulle voci principali
  document.addEventListener('DOMContentLoaded', function() {
    // Gestione submenu su mobile
    const submenuItems = document.querySelectorAll('.has-submenu > a');
    
    submenuItems.forEach(item => {
        item.addEventListener('click', function(e) {
            if (window.innerWidth <= 768) {
                e.preventDefault();
                const parent = this.parentElement;
                parent.classList.toggle('active');
            }
        });
    });
});
</script>
  
</head>

<body>

<?php
// Funzione per renderizzare il menu di navigazione principale
function renderMenu($arrMenuPrincipale, $selezionato, $selezionatoSub)
{
    echo '<nav id="hamburger-menu" class="hamburger-menu">
        <a href="#hamburger-menu" class="label-controllo" title="Apri il menu di navigazione"><span></span></a>
        <a href="#main" class="label-controlloChiuso" title="Chiudi il menu di navigazione"><span></span></a>
        <a href="index.php" class="logo" title="Torna alla pagina principale">DEVELOPE</a>
        <ul id="menu">';

    foreach ($arrMenuPrincipale as $link) {
        $isSelected = ($link->id == $selezionato);
        $liClass = $isSelected ? ' class="selezionato"' : '';
        $url = $link->url;
        $hasSubmenu = !empty($link->sub);
        $submenuClass = $hasSubmenu ? ' class="has-submenu"' : '';

        // Ogni voce di menu ha un title descrittivo
        echo "<li$liClass$submenuClass><a class=\"vociMenu\" href=\"$url\" title=\"$link->title\">$link->nome</a>";

        // Sottomenu, se presenti
        if ($hasSubmenu) {
            echo '<ul class="submenu">';
             
            foreach ($link->sub as $sub) {
                $isSubSelected = ($sub->id == $selezionatoSub);
                $subLiClass = $isSubSelected ? ' class="sub-selezionato"' : '';
                // $subUrl = $sub->url;
                $subUrl_rino = "work-detail.php?fatto=rino&id=".$sub->id;
                echo "<li$subLiClass><a class=\"vociMenu sub\" href=\"$subUrl_rino\" title=\"$sub->title\">$sub->nome</a></li>";
            }
            echo '</ul>';
        }

        echo '</li>';
    }

    echo '</ul></nav>';
}

// Funzione per renderizzare il footer del sito
function renderFooter()
{
    echo '<footer class="site-footer">
        <div class="container">
            <p>&copy; ' . date("Y") . ' Il tuo sito. Tutti i diritti riservati.</p>
        </div>
    </footer>';
}
?>

</body>
</html>
