<?php
$bdd = new PDO('mysql:host=localhost;dbname=monblog;charset=utf8',
                        'root', '');
function getBillets(){
        global $bdd;
   
                $billets = $bdd->query('select BIL_ID as id, BIL_DATE as date,'
                        . ' BIL_TITRE as titre, BIL_CONTENU as contenu from T_BILLET'
                        . ' order by BIL_ID desc');
          
                        return   $billets;
}
  function ajouter($titre, $contenu) {
           global $bdd;
       $req = $bdd->prepare('INSERT INTO T_BILLET(BIL_TITRE, BIL_CONTENU, BIL_DATE) VALUES (?, ?, NOW())');

        $req->execute([$titre, $contenu]);
    }
?>