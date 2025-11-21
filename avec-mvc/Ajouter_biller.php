<?php
$titre = "Ajouter un billet"; // titre de la page

ob_start(); // début de la capture du contenu
?>

<h2>Ajouter un nouveau billet</h2>

<form action="index.php?action=ajouterBillet" method="post">

    <label for="titre">Titre :</label><br>
    <input type="text" id="titre" name="titre" required><br><br>

    <label for="contenu">Contenu :</label><br>
    <textarea id="contenu" name="contenu" rows="10" required></textarea><br><br>

    <input type="submit" value="Ajouter">
</form>

<?php
$contenu = ob_get_clean(); // fin de la capture

require 'gabarit.php'; // inclusion du gabarit
