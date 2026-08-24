<?php
include_once 'config/connexion.php';

if (isset($_POST['ajouter'])) {
    
    $req = "INSERT INTO colis(numero_suivi,client,telephone,description,statut) VALUES (?,?,?,?,?)";
   
    $res = $pdo->prepare($req);
   
    extract($_POST);

    $res->execute([$numero, $client, $telephone, $description, 'Créé']);
    
    header("Location: colis.php");
    exit;
}


 $req = $pdo->query("SELECT * FROM colis ORDER BY id DESC");
 $listeColis = $req->fetchAll();

$numeroColis = "SC-".date("Ymd")."-".count($listeColis) +1;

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
    <div class="container mt-2">
      
        <div class="card">
            <div class="card-header bg-dark text-white h4">Ajouter un colis</div>
            <div class="card-body">
                <form method="post">
                    <div class="row">
                        <div class="col-6">
                            <label for="">Numéro</label>
                            <input readonly type="text" value="<?= $numeroColis ?>" class="form-control" name="numero">
                        </div>
                        <div class="col-6">
                            <label for="">Nom Complet Client</label>
                            <input type="text" class="form-control" name="client">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <label for="">Téléphone</label>
                            <input type="text" class="form-control" name="telephone">
                        </div>
                        <div class="col-6">
                            <label for="">Description</label>
                            <input type="text" class="form-control" name="description">
                        </div>
                    </div>
                    <div class="text-center mt-2">
                        <button class="btn btn-success" name="ajouter">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="card-header mt-2">LISTE DES COLIS</div>
        <table class="table table-hover">
            <thead class="table-info">
                <tr>
                    <th>Numéro</th>
                    <th>Client</th>
                    <th>Téléphone</th>
                    <th>Description</th>
                    <th>Statut</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($listeColis as $key => $c) { ?>
                   <tr>
                        <td><?= $c['numero_suivi'] ?></td>
                        <td><?= $c['client'] ?></td>
                        <td><?= $c['telephone'] ?></td>
                        <td><?= $c['description'] ?></td>
                        <td><span class="badge <?= $c['statut'] == "Livré" ? "bg-success" : "bg-warning" ?> "><?= $c['statut'] ?></span></td
>
                        <td>
                            <a class="btn btn-info btn-sm" href="suivi.php?id=<?= $c['id'] ?>">Détail</a>
                        </td>
                   </tr>
               <?php } ?>
            </tbody>
        </table>
    </div>

</body>

</html>