<?php

namespace App\Service;


use function App\Validator\validerTelephone;
use function App\Validator\validerSoldeInitial;
use function App\Repository\trouverWalletParTelephone;
use function App\Repository\ajouterTransaction;


use function App\Validator\telephoneUnique;
use function App\Validator\telephoneExiste;
use function App\Validator\validerMontantPositif;
use function App\Validator\mettreAJourSolde;
use function App\Validator\soldeDisponible;



use function App\Validator\codeUnique;
use function App\Service\creerWalletLeService;

 
use function App\Repository\ajouterWallet;

function creerWalletLeService(string $telephone, string $nom, float $solde, string $code): void
{
    $wallet = [
        'telephone' => $telephone,
        'nom'       => $nom,
        'solde'     => $solde,
        'code'      => $code,
    ];
 
    ajouterWallet($wallet);
}


function traiterCreationWallet(): void
{
    echo "\n--- Créer un Wallet ---\n";
 
    echo "Numéro de téléphone : ";
    $telephone = trim(fgets(STDIN));
 
    if (!validerTelephone($telephone)) {
        echo "Erreur : numéro invalide (9 chiffres requis).\n";
        return;
    }
 
    if (!telephoneUnique($telephone)) {
        echo "Erreur : ce numéro est déjà utilisé.\n";
        return;
    }
 
    echo "Nom du client : ";
    $nom = trim(fgets(STDIN));
 
    if ($nom === '') {
        echo "Erreur : le nom est obligatoire.\n";
        return;
    }
 
    echo "Solde initial (FCFA) : ";
    $soldeStr = trim(fgets(STDIN));
 
    if (!validerSoldeInitial($soldeStr)) {
        echo "Erreur : le solde initial doit être supérieur ou égal à 0.\n";
        return;
    }
 
    echo "Code secret : ";
    $code = trim(fgets(STDIN));
 
    if ($code === '') {
        echo "Erreur : le code secret est obligatoire.\n";
        return;
    }
 
    if (!codeUnique($code)) {
        echo "Erreur : ce code secret est déjà utilisé.\n";
        return;
    }
 
    creerWalletLeService($telephone, $nom, (float)$soldeStr, $code);
 
    echo "Wallet créé avec succès pour $nom !\n";
}

function effectuerDepot(string $telephone, float $montant): void
{
    $wallet = trouverWalletParTelephone($telephone);
 
    $nouveauSolde = $wallet['solde'] + $montant;
 
    mettreAJourSolde($telephone, $nouveauSolde);
 
    ajouterTransaction([
        'telephone' => $telephone,
        'type'      => 'DEPOT',
        'montant'   => $montant,
        'frais'     => 0,
        'solde'     => $nouveauSolde,
    ]);
}
 
function traiterDepot(): void
{
    echo "\n--- Faire un Dépôt ---\n";
 
    echo "Numéro de téléphone : ";
    $telephone = trim(fgets(STDIN));
 
    if (!telephoneExiste($telephone)) {
        echo "Erreur : wallet introuvable.\n";
        return;
    }
 
    echo "Montant à déposer (FCFA) : ";
    $montantStr = trim(fgets(STDIN));
 
    if (!validerMontantPositif($montantStr)) {
        echo "Erreur : le montant doit être strictement positif.\n";
        return;
    }
 
    effectuerDepot($telephone, (float)$montantStr);
 
    echo "Dépôt effectué avec succès.\n";
}

function calculerFrais(float $montant): float
{
    $frais = match (true) {
        $montant <= 10000               => 200.0,
        $montant <= 100000              => 500.0,
        default                         => min($montant * 0.01, 5000.0),
    };
 
    return $frais;
}


function traiterRetrait(): void
{
    echo "\n--- Faire un Retrait ---\n";
 
    echo "Numéro de téléphone : ";
    $telephone = trim(fgets(STDIN));
 
    if (!telephoneExiste($telephone)) {
        echo "Erreur : wallet introuvable.\n";
        return;
    }
 
    echo "Montant à retirer (FCFA) : ";
    $montantStr = trim(fgets(STDIN));
 
    if (!validerMontantPositif($montantStr)) {
        echo "Erreur : le montant doit être strictement positif.\n";
        return;
    }
 
    $montant = (float)$montantStr;
    $frais   = calculerFrais($montant);
 
    if (!soldeDisponible($telephone, $montant, $frais)) {
        echo "Erreur : solde insuffisant (frais inclus : $frais FCFA).\n";
        return;
    }
 
    $fraisAppliques = effectuerRetrait($telephone, $montant);
 
    echo "Retrait effectué. Frais appliqués : $fraisAppliques FCFA.\n";
}
 

function effectuerRetrait(string $telephone, float $montant): float
{
    $frais        = calculerFrais($montant);
    $wallet       = trouverWalletParTelephone($telephone);
    $nouveauSolde = $wallet['solde'] - $montant - $frais;
 
    mettreAJourSolde($telephone, $nouveauSolde);
 
    ajouterTransaction([
        'telephone' => $telephone,
        'type'      => 'RETRAIT',
        'montant'   => $montant,
        'frais'     => $frais,
        'solde'     => $nouveauSolde,
    ]);
 
    return $frais;
}


function listerTransactions(string $telephone = ''): array
{
    global $transactions;
 
    if ($telephone === '') {
        return $transactions;
    }
 
    return array_values(
        array_filter($transactions, fn($t) => $t['telephone'] === $telephone)
    );
}

function listerTousLesWallets(): array
{
    global $wallets;
    return $wallets;
}

 

function traiterListeTransactions(): void
{
    echo "\n--- Lister les Transactions ---\n";
    echo "Numéro de téléphone (laisser vide pour tout afficher) : ";
 
    $telephone = trim(fgets(STDIN));
 
    $liste = listerTransactions($telephone);
 
    if (empty($liste)) {
        echo "Aucune transaction trouvée.\n";
        return;
    }
 
    array_walk($liste, function ($t) {
        $fraisInfo = $t['frais'] > 0 ? " | Frais : {$t['frais']} FCFA" : '';
        echo "[{$t['type']}] Tel : {$t['telephone']} | Montant : {$t['montant']} FCFA{$fraisInfo} | Solde après : {$t['solde']} FCFA\n";
    });
}
