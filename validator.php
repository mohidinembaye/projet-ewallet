<?php

function saisir($label)
{
    print($label . " : ");
    return trim(fgets(STDIN));
}

function nomValide($nom)
{
    if (empty($nom)) {
        return "invalide";
    }

    return $nom;
}

function validerPrefixes($telephone)
{
    $prefixes = ["77", "78", "76", "75", "70"];

    for ($i = 0; $i < count($prefixes); $i++) {

        if ($telephone[0] . $telephone[1] === $prefixes[$i]) {
            return true;
        }
    }

    return false;
}

function telephoneValide($telephone, $longueur = 9)
{
    if (strlen($telephone) != $longueur) {
        return "invalide";
    }

    if (!validerPrefixes($telephone)) {
        return "invalide";
    }

    return $telephone;
}

function codeValide($code, $longueur = 4)
{
    if (strlen($code) == $longueur) {
        return $code;
    }

    return "invalide";
}

function soldeValide($solde)
{
    if ($solde >= 0) {
        return $solde;
    }

    return "invalide";
}
function validerCreationWallet($nom, $telephone, $code, $solde)
{
    $validations = [
        nomValide($nom),
        telephoneValide($telephone),
        validerPrefixes($telephone),
        codeValide($code),
        soldeValide($solde),
    ];
 
    for ($i = 0; $i < count($validations); $i++) {
        if ($validations[$i] !== "ok") {
            return $validations[$i];
        }
    }
    return "ok";
}
