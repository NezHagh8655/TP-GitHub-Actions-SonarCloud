<?php

function calculerTotal($prix, $quantite) {
    return $prix * $quantite;
}

$total = calculerTotal(100, 2);

echo "Le total est : " . $total;

?>
