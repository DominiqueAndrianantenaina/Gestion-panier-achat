<?php
session_start();
$Achats = [
  1 => ["nom" => "Achat A", "prix" => 1000],
  2 => ["nom" => "Achat B", "prix" => 5000],
  3 => ["nom" => "Achat C", "prix" => 2000]
];

if (!isset($_SESSION['panier'])){
  $_SESSION['panier'] = [];
}

//Ajout au panier
if (isset($_GET['ajouter'])){
  $id = (int)$_GET['ajouter'];
  if (isset($Achats[$id])){
    if (!isset($_SESSION['panier'][$id])){
      $_SESSION['panier'][$id] = 1;
    } else{
      $_SESSION['panier'][$id]++;
    }
  }
  header('Location: index.php');
  exit;
}

//Supprime
if(isset($_GET['supprimer'])){
  $id = (int)$_GET['supprimer'];
  unset($_SESSION['panier'][$id]);
  header('Location: index.php');
  exit;
}

// Vider panier
if(isset($_GET['vider'])){
  $_SESSION['panier'] = [];
  header('Location: index.php');
  exit;
}

// Modifier quantité
if(isset($_POST['modifier'])){
  foreach ($_POST['quantite'] as $id => $qte){
    $_SESSION['panier'][(int)$id] = max(1, (int)$qte);
  }
  header('Location: index.php');
  exit;
}

//Validation
if (isset($_GET['valider'])) {
  $total = 0;
  foreach ($_SESSION['panier'] as $id => $qte) {
    $total += $Achats[$id]['prix'] * $qte;
  }
  $_SESSION['panier'] = [];
  echo "<html>
      <head>
        <link rel=\"stylesheet\" href=\"style.css\">
      </head>
      <body>
        <h1>Commande enregistré ! Total : $total Ar</h1><a href=\"index.php\">Retour</a>
      </body>
    </html>";
  exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="style.css">
  <title>Mini Panier PHP</title>
</head>
<body>
  <h1>Achats</h1>
  <ul>
    <?php foreach ($Achats as $id => $prod): ?>
      <li>
        <?= htmlspecialchars($prod['nom'])?> - <?= $prod['prix']?> Ar
        <a href="?ajouter=<?= $id ?>">Ajouter au panier</a>
      </li>
    <?php endforeach; ?>
  </ul>

  <h2>Panier</h2>
  <?php if (!empty($_SESSION['panier'])): ?>
    <form method="post">
      <table border="1" cellpadding="5">
        <tr><th>Achat</th><th>Prix</th><th>Quantité</th><th>Sous-total</th><th>Action</th></tr>
        <?php $total = 0; ?>
        <?php foreach ($_SESSION['panier'] as $id => $qte): ?>
          <tr>
            <td><?= htmlspecialchars($Achats[$id]['nom']) ?></td>
            <td><?= $Achats[$id]['prix'] ?> Ar</td>
            <td>
              <input type="number" name="quantite[<?= $id ?>]" value="<?= $qte ?>" min="1">
            </td>
            <td><?= $Achats[$id]['prix'] * $qte ?> Ar</td>
            <td><a href="?supprimer=<?= $id ?>">Supprimer</a></td>
          </tr>
          <?php $total += $Achats[$id]['prix'] * $qte; ?>
        <?php endforeach; ?>
        <tr><td colspan="3">Total</td><td colspan="2"><?= $total ?> Ar</td></tr>
      </table><br>
      <button type="submit" name="modifier">Mettre à jour</button>
    </form><br>
    <a href="?vider=1">Vider le panier</a> | <a href="?valider=1">Valider la commande</a>
  <?php else: ?>
        <p>Votre panier est vide.</p>
    
  <?php endif; ?>
</body>
</html>
