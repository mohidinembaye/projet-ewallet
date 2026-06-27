<?php
namespace App\Controller;

use function App\Service\traiterCreationWallet;


function routerChoix(int $choix): void
{
    switch ($choix) {
        case 1: 
            traiterCreationWallet();
            break;
        case 2:
            break;
        case 3:
            break;
        case 4:
            break;
        default:
            echo "Choix invalide, veuillez réessayer.\n";
    }
}
