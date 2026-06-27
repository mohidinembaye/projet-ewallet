<?php

namespace App\Validator;
 
use function App\Repository\trouverWalletParTelephone;
use function App\Repository\trouverWalletParCode;
 
function validerTelephone(string $telephone): bool
{
    if (strlen($telephone) !== 9 || !ctype_digit($telephone)) {
        return false;
    }

    return true;
}

function telephoneExiste(string $telephone): bool
{
    return trouverWalletParTelephone($telephone) !== false;
}
 
function telephoneUnique(string $telephone): bool
{
    return trouverWalletParTelephone($telephone) === false;
}

function validerSoldeInitial(string $valeur): bool
{
    return is_numeric($valeur) && (float)$valeur >= 0;
}

 
function codeUnique(string $code): bool
{
    return trouverWalletParCode($code) === false;
}
 
