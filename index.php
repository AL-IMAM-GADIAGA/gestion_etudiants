<?php
require 'config.php';
$titre = 'Gestion des étudiants';
$champs = ['matricule','nom','prenom','date_naissance','email','filieres_id','niveaux_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['supprimer'])) {                      // SUPPRIMER
            executer('DELETE FROM etudiants WHERE id=?', [$_POST['supprimer']]);
        } else {
            $valeurs = [];
            foreach ($champs as $c) $valeurs[] = trim($_POST[$c]);
            if (!empty($_POST['id'])) {                        // MODIFIER
                $valeurs[] = $_POST['id'];
                executer('UPDATE etudiants SET matricule=?, nom=?, prenom=?, date_naissance=?, email=?, filieres_id=?, niveaux_id=? WHERE id=?', $valeurs);
            } else {                                           // AJOUTER
                executer('INSERT INTO etudiants (matricule,nom,prenom,date_naissance,email,filieres_id,niveaux_id) VALUES (?,?,?,?,?,?,?)', $valeurs);
            }
        }
        header('Location: index.php');
        exit;
    } catch (mysqli_sql_exception $ex) {
        $erreur = 'Opération impossible : matricule ou email peut-être déjà utilisé.';
    }
}

$edit = null;
if (isset($_GET['modifier'])) {
    $edit = executer('SELECT * FROM etudiants WHERE id=?', [$_GET['modifier']])->fetch_assoc();
}
require 'header.php';
?>
<form class="saisie" method="post">
  <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
  <?php foreach (['matricule'=>['Matricule','text'], 'nom'=>['Nom','text'], 'prenom'=>['Prénom','text'], 'date_naissance'=>['Date de naissance','date'], 'email'=>['Email','email']] as $c => [$label, $type]): ?>
    <label><?= $label ?><br>
      <input type="<?= $type ?>" name="<?= $c ?>" value="<?= e($edit[$c] ?? '') ?>" required></label>
  <?php endforeach; ?>
  <?php foreach (['filieres_id'=>['Filière','filieres','nom'], 'niveaux_id'=>['Niveau','niveaux','code']] as $c => [$label, $table, $col]): ?>
    <label><?= $label ?><br>
      <select name="<?= $c ?>" required>
        <option value="">-- Choisir --</option>
        <?php foreach (executer("SELECT * FROM $table ORDER BY $col") as $o): ?>
          <option value="<?= $o['id'] ?>" <?= ($edit[$c] ?? '') == $o['id'] ? 'selected' : '' ?>><?= e($o[$col]) ?></option>
        <?php endforeach; ?>
      </select></label>
  <?php endforeach; ?>
  <button><?= $edit ? 'Enregistrer' : 'Ajouter' ?></button>
  <?php if ($edit): ?><a href="index.php">Annuler</a><?php endif; ?>
</form>

<div class="table"><table>
<tr><th>Matricule</th><th>Nom</th><th>Prénom</th><th>Naissance</th><th>Email</th><th>Filière</th><th>Niveau</th><th>Actions</th></tr>
<?php
$liste = executer('SELECT et.*, f.nom AS filiere, n.code AS niveau FROM etudiants et
    JOIN filieres f ON f.id = et.filieres_id
    JOIN niveaux n ON n.id = et.niveaux_id ORDER BY et.nom');
foreach ($liste as $l): ?>
<tr>
  <?php foreach (['matricule','nom','prenom','date_naissance','email','filiere','niveau'] as $c): ?><td><?= e($l[$c]) ?></td><?php endforeach; ?>
  <td><a href="?modifier=<?= $l['id'] ?>">Modifier</a>
    <form method="post" onsubmit="return confirm('Supprimer ?')">
      <button class="suppr" name="supprimer" value="<?= $l['id'] ?>">Supprimer</button></form></td>
</tr>
<?php endforeach; ?>
</table></div>
</main></body></html>
