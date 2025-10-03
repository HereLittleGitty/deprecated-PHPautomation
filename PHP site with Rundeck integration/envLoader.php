<?php

// Functie om het .envRundeck bestand in te lezen en de variabelen te laden
function loadEnvRundeck($fileRundeck)
{
    // Controleer of het bestand bestaat
    if (!file_exists($fileRundeck)) {
        die("Het .envRundeck bestand bestaat niet.");
    }

    // Lees het bestand regel voor regel
    $linesRundeck = file($fileRundeck, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($linesRundeck as $lineRundeck) {
        // Verwijder commentaar en ongeldige regels
        $lineRundeck = trim($lineRundeck);
        if (empty($lineRundeck) || $lineRundeck[0] == '#') {
            continue;
        }

        // Scheid de sleutel en waarde
        list($key, $value) = explode('=', $line, 2);
        
        // Verwijder eventuele extra spaties
        $key = trim($key);
        $value = trim($value);
        
        // Zet de variabelen in de globale omgeving (environment variables)
        putenv("$key=$value");
    }
}

function loadEnv($file)
{
    // Controleer of het bestand bestaat
    if (!file_exists($file)) {
        die("Het .env bestand bestaat niet.");
    }

    // Lees het bestand regel voor regel
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        // Verwijder commentaar en ongeldige regels
        $line = trim($line);
        if (empty($line) || $line[0] == '#') {
            continue;
        }

        // Scheid de sleutel en waarde
        list($key, $value) = explode('=', $line, 2);
        
        // Verwijder eventuele extra spaties
        $key = trim($key);
        $value = trim($value);
        
        // Zet de variabelen in de globale omgeving (environment variables)
        putenv("$key=$value");
    }
}


// Laad het .env bestand
//loadEnv(__DIR__ . '/.envRundeck');
//loadEnc(__DIR__ . '/.env');