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
        echo "informations invalides : " . $resultat . "\n";
        return null;
    }

    $wallet = [
        "nom" => $nom,
        "telephone" => $telephone,
        "code" => $code,
        "solde" => $solde
    ];

    ajouterWallet($wallet);

    return $wallet;
}

function FaireDepot()
{
    print("\n=== Dépôt ===\n");

    $telephone = saisir("Téléphone");
    $montant   = (float) saisir("Montant");

    $resultat = effectuerDepot($telephone, $montant);

    if ($resultat !== "ok") {
        afficherErreur($resultat);
        return;
    }

    afficherSucces("Dépôt effectué avec succès.");
};

function effectuerDepot($telephone, $montant)
{
    $erreur = validerDepot($telephone, $montant);

    if ($erreur !== "ok") {
        return $erreur;
    }

    $walletIndex = rechercherWallet('telephone', $telephone);
    if ($walletIndex === "introuvable") {
        return "Wallet introuvable.";
    }

    global $wallets, $transactions;
    $wallets[$walletIndex]['solde'] += $montant;

    $transactions[] = [
        'type'      => 'DEPOT',
        'telephone' => $telephone,
        'montant'   => $montant
    ];

    return "ok";
}
function calculerFrais($montant)
{
    if ($montant <= 10000) {
        return 200;
    }
    if ($montant <= 100000) {
        return 500;
    }
    $frais = $montant * 0.01;
    if ($frais > 5000) {
        $frais = 5000;
    }
    return $frais;
}


function effectuerRetrait($telephone, $montant)
{
    $erreur = validerRetrait($telephone, $montant);
 
    if ($erreur !== "ok") {
        return $erreur;
    }
 
    $frais = calculerFrais($montant);

    $walletIndex = rechercherWallet('telephone', $telephone);
    if ($walletIndex === "introuvable") {
        return "Wallet introuvable.";
    }

    global $wallets, $transactions;
    $wallets[$walletIndex]['solde'] -= ($montant + $frais);

    $transactions[] = [
        'type'      => 'RETRAIT',
        'telephone' => $telephone,
        'montant'   => $montant,
        'frais'     => $frais
    ];

    return "ok";
}

function validerSoldeRetrait($telephone, $montant)
{
    global $wallets;

    $index = rechercherWallet('telephone', $telephone);
    if ($index === "introuvable") {
        return "Wallet introuvable.";
    }

    $frais = calculerFrais($montant);

    if ($wallets[$index]['solde'] < $montant + $frais) {
        return "Solde insuffisant.";
    }

    return "ok";
}

 
 
function validerRetrait($telephone, $montant)
{
    $validations = [
        validerWalletExiste($telephone),
        validerMontant($montant),
        validerSoldeRetrait($telephone, $montant),
    ];
 
    for ($i = 0; $i < count($validations); $i++) {
        if ($validations[$i] !== "ok") {
            return $validations[$i];
        }
    }
    return "ok";
}

 
function FaireRetrait()
{
    print("\n=== Retrait ===\n");
 
    $telephone = saisir("Téléphone");
    $montant   = (float) saisir("Montant");
 
    $resultat = effectuerRetrait($telephone, $montant);
 
    if ($resultat !== "ok") {
        afficherErreur($resultat);
        return;
    }
 
    $frais = calculerFrais($montant);
    afficherSucces("Retrait effectué. Frais appliqués : " . $frais . " CFA");
}
function listerTransactions()
{
    global $transactions;

    // Retourne l'historique en gardant l'ordre d'ajout
    return $transactions;
}


function afficherTransactions()
{
    $transactions = listerTransactions();
 
    print("\n=== Historique des Transactions ===\n");
 
    if (count($transactions) === 0) {
        print("Aucune transaction.\n");
        return;
    }
 
    for ($i = 0; $i < count($transactions); $i++) {
        print("---\n");
        foreach ($transactions[$i] as $cle => $valeur) {
            print($cle . " : " . $valeur . "\n");
        }
    }
}




 