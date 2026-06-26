<?php
$wallets = [];
$transactions = [];
function ajouterWallet($wallet)
{
    global $wallets;

    $wallets[] = $wallet;
}

function listerWallets()
{
    global $wallets;

    print_r($wallets);
}
