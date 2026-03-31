<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Liste des Livres</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body class="bg-light">

  <header class="topbar">
    <div>
      <div class="hello">Bonjour <strong>User</strong></div>
      <div class="sub">Liste des livres</div>
    </div>
    <a class="btn btn-outline" href="login.php">Déconnexion</a>
  </header>

  <main class="container">
    <section class="card">
      <div class="card-head">
        <h2>Liste des Livres</h2>
        <input class="search" type="search" placeholder="Rechercher (maquette)..." />
      </div>

      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th>Titre</th>
              <th>Auteur</th>
              <th>Année</th>
              <th>Disponible</th>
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
                   <td>" . $row['titre'] . "</td>
                   <td>" . $row['auteur'] . "</td>
                   <td>" . $row['année'] . "</td>
                   <td>" . $row['disponible'] . "</td>

                   
               </tr>";

           }
           ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>

  <script src="app.js"></script>
</body>
</html>
