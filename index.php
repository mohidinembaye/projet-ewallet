<?php

require_once 'repository.php';
require_once 'validator.php';
require_once 'services.php';
require_once 'controller.php';

use function App\Controller\routerChoix;
do {
    echo "\n** Menu Distributeur **\n";
    echo "1 - Créer Wallet\n";
    echo "2 - Faire Dépôt\n";
    echo "3 - Faire Retrait\n";
    echo "4 - Lister les Transactions\n";
    echo "0 - Quitter\n";
    echo "Votre choix : ";

    $saisie = trim(fgets(STDIN));

    if (!ctype_digit($saisie)) {
        echo "Choix invalide, veuillez réessayer\n";
        continue;
    }

    $choix = (int)$saisie;

    if ($choix !== 0 && ($choix < 1 || $choix > 4)) {
        echo "Choix invalide, veuillez réessayer\n";
        continue;
    }

    if ($choix !== 0) {
        routerChoix($choix);
    }

} while ($choix !== 0);

echo "Au revoir !\n";