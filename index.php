<?php

require_once 'tris.php';

$t = [5, 3, 8, 1, 4];

echo "avant de trier  : " . implode(", ", $t) . "\n";
echo"Tri à bulles : \n";
echo implode(", ", triBulles($t)) . "\n";

echo"l'algorithme du tri à bulles a fait : " 
    . triBullesCompte($t) . 
    " comparaisons pour trier un tableau de " . 
    count($t) . " éléments \n";


$tailles = [100 , 500 , 1000 , 2000 , 5000 , 10000];

foreach ( $tailles as $n ) {
     $tab = range ( $n , 1) ; // [n, n -1 , ... , 2 , 1] = cas defavorable
        
     $nbComp = triBullesCompte ( $tab ) ;
     $temps = triBullesChrono ( $tab ) ;
     echo "n = $n : $nbComp comparaisons , $temps ms\n";

}


echo"Tri par sélection : \n";
echo implode(", ", triSelection($t)) . "\n";

echo "l'algorithme du tri par sélection a fait : "
    . triSelectionCompte($t)
    . " comparaisons pour trier un tableau de "
    . count($t) . " éléments \n";
    

echo"\nAnalyse : \n";
$tailles = [100 , 500 , 1000 , 2000 , 5000 , 10000];

foreach ( $tailles as $n ) {
     $tab = range ( $n , 1) ; // [n, n -1 , ... , 2 , 1] = cas defavorable
        
     $nbComp = triSelectionCompte ( $tab ) ;
     $temps = triSelectionCompte ( $tab ) ;
     echo "n = $n : $nbComp comparaisons , $temps ms\n";

}

echo"Tri par insertion : \n";
echo implode(", ", triInsertion($t)) . "\n";

?>