 <?php

 $wallets=[];
 $transactions=[];

function creerWallet(){
 
      $nom = saisir("Nom");
    $telephone = saisir("Téléphone");
    $code = saisir("Code");
    $solde = (float) saisir("Solde");

    $resultat = validerCreationWallet($nom, $telephone, $code, $solde);

    if ($resultat != "ok") {
        echo "Les informations saisies sont invalides.\n";
        return null;
    }

    return [
        "nom" => $nom,
        "telephone" => $telephone,
        "code" => $code,
        "solde" => $solde
    ];
}