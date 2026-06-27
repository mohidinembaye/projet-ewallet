<?php
namespace App\Controller;

use function App\Service\traiterCreationWallet;
use function App\Service\traiterDepot;



function routerChoix(int $choix): void
{
    switch ($choix) {
        case 1: 
            traiterCreationWallet();
            break;
        case 2:
             traiterDepot();
            break;
        case 3:
            break;
        case 4:
            break;
        default:
            echo "Choix invalide, veuillez réessayer.\n";
    }
}

