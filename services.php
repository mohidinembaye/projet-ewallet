<?php

$wallets = [];
$transactions = [];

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

    // Persiste le wallet en mémoire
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

    // Met à jour le solde et enregistre la transaction (stockées en mémoire)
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

