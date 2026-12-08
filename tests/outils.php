<?php

// Les assert() de PHP peuvent etre desactives selon la configuration,
// donc les tests utilisent cette fonction qui affiche toujours le resultat.
function verifier(bool $condition, string $message): void
{
    if ($condition) {
        echo "[OK] " . $message . PHP_EOL;
    } else {
        echo "[ECHEC] " . $message . PHP_EOL;
    }
}
