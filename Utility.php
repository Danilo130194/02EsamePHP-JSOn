<?php

namespace MieClassi;

/**
 * Questa classe contiene tutti i metodi utili
 * @author Danilo Chiera
 * @copyright 2025
 * @license LGPL
 * @version 1.0.0
 */

class Utility
{
    //-----------------------------------------------------------------
    /**
     * Controlla se una stringa sta all'interno di un range di lunghezza
     * @param string $stringa Stringa da controllare
     * @param integer $min Lunghezza minima
     * @param integer $max Lunghezza massima
     * @return boolean True se la stringa è valida, false altrimenti
     */
    public static function controllaRangeStringa($stringa, $min = null, $max = null)
    {
        $rit = 0;
        $n = strlen($stringa);
        if ($min != null && $n < $min) {
            $rit++;
        }
        if ($max != null && $n > $max) {
            $rit++;
        }
        return ($rit == 0);
    }
    //-----------------------------------------------------------------
    /**
     * Legge il contenuto di un file di testo
     * @param string $file Nome del file
     * @return boolean|string Il contenuto del file o false in caso di errore
     */
    public static function leggiTesto($file)
    {
        $rit = false;
        if (!$fp = fopen($file, 'r')) {
            echo "Non posso aprire il file $file<br>";
        } else {
            if (is_readable($file) === false) {
                echo "Il file $file non è leggibile<br>";
            } else {
                $rit = fread($fp, filesize($file));
            }
        }
        fclose($fp);
        return $rit;
    }
    //-----------------------------------------------------------------
    /**
     * Legge il contenuto di un file CSV e lo restituisce come array
     * @param string $file Nome del file
     * @return boolean|array Array di righe o false in caso di errore
     */
    public static function leggiTestoCSV($file)
    {
        $rit = false;
        $riga = 0;
        if (!$fp = fopen($file, 'r')) {
            echo "Non posso aprire il file $file<br>";
        } else {
            if (is_readable($file) === false) {
                echo "Il file $file non è leggibile<br>";
            } else {
                while (($data = fgetcsv($fp, null, ";")) !== false) {
                    $rit[$riga] = $data;
                    $riga++;
                }
            }
        }
        fclose($fp);
        return $rit;
    }
    //-----------------------------------------------------------------
    /**
     * Estrae dal $_POST o dal $_GET la proprietà richiesta
     * @param string $str Nome della proprietà da cercare
     * @return string|null Il valore trovato o null se non esiste
     */
    public static function richiestaHTTP($str)
    {
        $rit = null;
        if ($str !== null) {
            if (isset($_POST[$str])) {
                $rit = $_POST[$str];
            } elseif (isset($_GET[$str])) {
                $rit = $_GET[$str];
            }
        }
        return $rit;
    }
    //-----------------------------------------------------------------
    /**
     * Scrive del testo in un file (append)
     * @param string $file Nome del file
     * @param string $stringa Testo da inserire
     * @param boolean $commenta Se true, stampa a video l'operazione
     * @return boolean True se scrittura avvenuta, false altrimenti
     */
    public static function scriviTesto($file, $stringa, $commenta = false)
    {
        $rit = false;
        if (!$fp = fopen($file, 'a')) {
            echo "Non posso aprire il file $file<br>";
        } else {
            if (is_writable($file) === false) {
                echo "Il file $file non è scrivibile<br>";
            } else {
                if (!fwrite($fp, $stringa)) {
                    echo "Non posso scrivere il file $file<br>";
                } else {
                    if ($commenta) echo "Operazione completata!<br> Ho scritto:<br>" . str_repeat("-", 20) . "<br>" . str_replace(chr(10), "<br>", $stringa) . "<br>" . str_repeat("-", 20) . "<br>Nel file $file<br>";
                    $rit = true;
                }
            }
        }
        fclose($fp);
        return $rit;
    }
}

define("COMMENTA", true);
