<?php
// Page commune à filieres.php et niveaux.php ($table et $titre viennent d'elles)
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['supprimer'])) {
            executer("DELETE FROM $table WHERE id=?", [$_POST['supprimer']]);
        } else {
            $valeurs = [];
            foreach ($colonnes as $c => $label) $valeurs[] = trim($_POST[$c]);
            if (!empty($_POST['id'])) {                        // MODIFIER
                $set = implode('=?, ', array_keys($colonnes)) . '=?';
                $valeurs[] = $_POST['id'];
                executer("UPDATE $table SET $set WHERE id=?", $valeurs);
            } else {                                           // AJOUTER
                $noms = implode(',', array_keys($colonnes));
                $marques = implode(',', array_fill(0, count($colonnes), '?'));
                executer("INSERT INTO $table ($noms) VALUES ($marques)", $valeurs);
            }
        }
        header("Location: $table.php");
        exit;
    } catch (mysqli_sql_exception $ex) {
        $erreur = 'Opération impossible : valeur déjà existante, ou élément utilisé par un étudiant.';
    }
}

$edit = null;
if (isset($_GET['modifier'])) {
    $edit = executer("SELECT * FROM $table WHERE id=?", [$_GET['modifier']])->fetch_assoc();
}
require 'header.php';
?>
<form class="saisie" method="post">
  <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
  <?php foreach ($colonnes as $c => $label): ?>
    <input name="<?= $c ?>" placeholder="<?= $label ?>" value="<?= e($edit[$c] ?? '') ?>" <?= $c === 'description' ? '' : 'required' ?>>
  <?php endforeach; ?>
  <button><?= $edit ? 'Enregistrer' : 'Ajouter' ?></button>
  <?php if ($edit): ?><a href="<?= $table ?>.php">Annuler</a><?php endif; ?>
</form>
<div class="table"><table>
<tr><?php foreach ($colonnes as $label): ?><th><?= $label ?></th><?php endforeach; ?><th>Actions</th></tr>
<?php foreach (executer("SELECT * FROM $table ORDER BY " . array_key_first($colonnes) . "") as $l): ?>
<tr>
  <?php foreach ($colonnes as $c => $label): ?><td><?= e($l[$c]) ?></td><?php endforeach; ?>
  <td><a href="?modifier=<?= $l['id'] ?>">Modifier</a>
    <form method="post" onsubmit="return confirm('Supprimer ?')">
      <button class="suppr" name="supprimer" value="<?= $l['id'] ?>">Supprimer</button></form></td>
</tr>
<?php endforeach; ?>
</table></div>
</main></body></html>
