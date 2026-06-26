<?php


function routerChoix($choix)
{
    switch ($choix) {
        case "1":
            creerWallet();
            break;
                    case "2":
            FaireDepot();
            break;
        case "3":
            FaireRetrait();
            break;
                    case "4":
            afficherTransactions();
            break;
        case "0":
            afficherSucces("Au revoir !");
            break;
        default:
            afficherErreur("Choix invalide, veuillez réessayer.");


       
    
 
    }
}
 
