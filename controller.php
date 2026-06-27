<?php
namespace App\Controller;

use function App\Service\traiterCreationWallet;
use function App\Service\traiterRetrait;
use function App\Service\traiterListeTransactions;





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
            traiterRetrait();
            break;
        case 4:
            traiterListeTransactions();
            break;
        default:
            echo "Choix invalide, veuillez réessayer.\n";
    }
}

