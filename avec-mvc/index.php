 <?php
             
      require_once 'model.php';
      $action = $_GET['action'] ?? '';

     if ($action === 'ajouterBillet') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        ajouter($_POST['titre'], $_POST['contenu']);
        header('Location: index.php');
        exit;
    } else {
        require 'Ajouter_biller.php';
    }
} else {
    $billets = getBillets();
    require 'vueAccueil.php';
}
            ?>
