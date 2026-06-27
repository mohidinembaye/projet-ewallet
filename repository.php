<?php
namespace App\Repository;
$wallets = [];
$transactions = [];
function trouverWalletParTelephone(string $telephone): array|false
{
    global $wallets;
 
    $resultat = array_filter($wallets, fn($w) => $w['telephone'] === $telephone);
 
    return empty($resultat) ? false : reset($resultat);
}
 
function trouverWalletParCode(string $code): array|false
{
    global $wallets;
 
    $resultat = array_filter($wallets, fn($w) => $w['code'] === $code);
 
    return empty($resultat) ? false : reset($resultat);
}

function ajouterWallet(array $wallet): void
{
    global $wallets;
 
    $wallets[] = $wallet;
}
 
function ajouterTransaction(array $transaction): void
{
    global $transactions;
 
    $transactions[] = $transaction;
}
 

