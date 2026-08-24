<?php
include_once 'config/connexion.php';

$etapes = ['Créé', 'Pris en charge', 'En transit', 'Arrivé à destination', 'Livré'];

if (isset($_GET['id'])) {
    $id = $_GET['id'];
} else {
    $id = null;
}
if (!$id) {
    header("Location: colis.php");
    exit;
}


$req = $pdo->prepare("SELECT * FROM colis WHERE id = ?");
$req->execute([$id]);
$colis = $req->fetch();

if (!$colis) {
    header("Location: colis.php");
    exit;
}

$indexActuel = array_search($colis['statut'], $etapes);


if (isset($_POST['maj'])) {
    if ($colis['statut'] == 'Livré') {
    
        header("Location: suivi.php?id=" . $id);
        exit;
    }

    $nouveauStatut = $_POST['statut'];
    $indexNouveau = array_search($nouveauStatut, $etapes);

    
    if ($indexNouveau !== false && $indexNouveau > $indexActuel) {
        $req = $pdo->prepare("UPDATE colis SET statut = ? WHERE id = ?");
        $req->execute([$nouveauStatut, $id]);

        $req = $pdo->prepare("INSERT INTO suivi_colis(colis_id, etat) VALUES (?, ?)");
        $req->execute([$id, $nouveauStatut]);
    }

    header("Location: suivi.php");
    exit;
}


$req = $pdo->prepare("SELECT * FROM suivi_colis WHERE colis_id = ? ORDER BY date_suivi DESC");
$req->execute([$id]);
$historique = $req->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SUIVI-COLIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand">SUIVI COLIS</span>
            <a href="colis.php" class="btn btn-secondary">Gestion des Colis</a>
        </div>
    </nav>

    <div class="container mt-3">
        <div class="card">
            <div class="card-header bg-primary text-white h5"><?= $colis['numero_suivi'] ?></div>
            <div class="card-body">
                <p><strong>Client :</strong> <?= $colis['client'] ?></p>
                <p><strong>Statut :</strong> <span class="fw-bold"><?= $colis['statut'] ?></span></p>

                <?php if ($colis['statut'] == 'Livré') { ?>
                    <div class="alert alert-success">Colis livré. Modification interdite.</div>
                <?php } else { ?>
                    <form method="post">
                        <select name="statut" class="form-select mb-2">
                            <?php foreach ($etapes as $i => $etape) { ?>
                                <?php if ($i > $indexActuel) { ?>
                                    <option value="<?= $etape ?>"><?= $etape ?></option>
                                <?php } ?>
                            <?php } ?>
                        </select>
                        <button type="submit" name="maj" class="btn btn-success">Mettre à jour</button>
                    </form>
                <?php } ?>

                <hr>
                <h6 class="mt-3">Historique</h6>
                <?php foreach ($historique as $h) { ?>
                    <div class="border rounded p-2 mb-2">
                        <strong><?= $h['etat'] ?></strong><br>
                        <small class="text-muted"><?= date('Y-m-d H:i:s', strtotime($h['date_suivi'])) ?></small>
                    </div>
                <?php } ?>

                <a href="colis.php" class="btn btn-secondary mt-2">Retour</a>
            </div>
        </div>
    </div>

</body>

</html>