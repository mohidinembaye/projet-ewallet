<?php 
  require "repository.php";
require "validator.php";
require "services.php";
require "controller.php";

  function afficherMenu(){

  while(1){
    echo "\n=========================\n";
    echo "1. Créer Wallet\n";
    echo "2. Faire Dépôt\n";
    echo "3. Faire Retrait\n";
    echo "4. Lister les Transactions\n";
    echo "0. Quitter\n";
    echo "=========================\n";
  $choix= trim(readline("Votre choix : "));
  return $choix;
};
  };
do {
    $choix = afficherMenu();
    routerChoix($choix);
} while ($choix != 0);
