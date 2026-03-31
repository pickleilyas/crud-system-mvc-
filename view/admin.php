<?php
session_start();
if(!isset($_SESSION['id_user'])){
header('Location: login.php');
exit;
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Gestion des Livres</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body class="bg-light">

  <header class="topbar">
    <div>
      <div class="hello">Bonjour <strong>Admin</strong></div>
      <div class="sub">Gestion des livres</div>
    </div>
    <a class="btn btn-outline" href="../controller/logout.php">Déconnexion</a>
  </header>

  <main class="container">
    <section class="card">
      <h2>Ajouter un nouveau livre</h2>

      <form action="#" method="post" class="grid">
        <label class="field">
          <span>Titre</span>
          <input type="text" name="titre" required />
        </label>

        <label class="field">
          <span>Auteur</span>
          <input type="text" name="auteur" required />
        </label>

        <label class="field">
          <span>Année</span>
          <input type="number" name="annee" required />
        </label>

        <label class="field">
          <span>Disponible</span>
          <select name="disponible">
            <option value="1">Oui</option>
            <option value="0">Non</option>
          </select>
        </label>

        <div class="actions">
          <button class="btn btn-success" type="submit">Ajouter le livre</button>
        </div>
      </form>
    </section>

    <section class="card">
      <div class="card-head">
        <h2>Liste des livres</h2>
        <input class="search" type="search" placeholder="Rechercher (maquette)..." />
      </div>

      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th>#</th>
              <th>Titre</th>
              <th>Auteur</th>
              <th>Année</th>
              <th>Disponible</th>
              <th>Modifier</th>
              <th>Supprimer</th>
            </tr>
          </thead>
          <tbody>
           <?php
           require '../model/dbConnection.php';

           $sql = "SELECT * FROM livres";
           $result = $con->query($sql);

           if ($result === false) {
               $errorInfo = $con->errorInfo();
               die("invalid query " . $errorInfo[2]);
           }

           while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
               echo "
               <tr>
                  <td>" . $row['id_livre'] . " </td>
                   <td>" . $row['titre'] . "</td>
                   <td>" . $row['auteur'] . "</td>
                   <td>" . $row['année'] . "</td>
                   <td>" . $row['disponible'] . "</td>
                    <td>
                       <a class='btn btn-warning' href='edit.php?id=" . $row['id_livre'] . "'>edit</a>

                   </td>
                   <td>
                       <a class='btn btn-danger' href='delete.php?id=" . $row['id_livre'] . "'>delete</a> 
                    </td>

               </tr>";
           }
           ?>
        </table>
      </div>
      <p class="hint">Tout est statique ici (pas de DB, pas de JS).</p>
    </section>
  </main>

  <script src="app.js"></script>
</body>
</html>