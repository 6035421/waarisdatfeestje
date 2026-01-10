<?php

spl_autoload_register(function ($classname) {
    // Paden naar de directories met de classes
    $baseDirs = [
        __DIR__ . '/models/',
        __DIR__ . '/services/'
    ];

    // Doorzoek elke directory naar de class
    foreach ($baseDirs as $baseDir) {
        $file = $baseDir . $classname . '.php';
        
        // Veilig controleren of bestand bestaat
        if (file_exists($file)) {
            require_once $file;
            return true;
        }
    }
    
    // Optioneel: foutmelding als class niet gevonden is
    throw new Exception("Kan class $classname niet vinden");
    return false;
});