

<?php $titre = "Mon Blog"; ?>
<?php ob_start(); ?>
<a href="index.php?action=ajouterBillet" class="btn-ajouter">Ajouter un billet</a>

<?php foreach ($billets as $billet):
    /*comm*/ ?>
<article>
    <header>
        <h1 class="titreBillet"><?= $billet['titre'] ?></h1>
        <time><?= $billet['date'] ?></time>
    </header>
    <p><?= $billet['contenu'] ?></p>
</article>
<hr />
<?php endforeach; ?>
<?php $contenu = ob_get_clean(); ?>
<?php require 'gabarit.php'; ?>
