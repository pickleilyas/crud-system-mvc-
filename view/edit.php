<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Modifier le Livre</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body class="bg-light">

  <header class="topbar">
    <div>
      <div class="hello">Modifier le livre</div>
      <div class="sub">Édition (maquette)</div>
    </div>
    <a class="btn btn-outline" href="admin.html">Retour</a>
  </header>

  <main class="container">
    <section class="card">
      <h2>Modifier le Livre</h2>

      <form action="#" method="post" class="grid">
        <input type="hidden" name="id" value="1" />

        <label class="field">
          <span>Titre</span>
          <input type="text" name="titre" value="Le Petit Prince" required />
        </label>

        <label class="field">
          <span>Auteur</span>
          <input type="text" name="auteur" value="Antoine de Saint-Exupéry" required />
        </label>

        <label class="field">
          <span>Année</span>
          <input type="number" name="annee" value="1943" required />
        </label>

        <label class="field">
          <span>Disponible</span>
          <select name="disponible">
            <option value="1" selected>Oui</option>
            <option value="0">Non</option>
          </select>
        </label>

        <div class="actions">
          <button class="btn btn-primary" type="submit">Enregistrer</button>
        </div>
      </form>

      <p class="hint">Le bouton “Enregistrer” ne fait rien ici (statique).</p>
    </section>
  </main>

  <script src="app.js"></script>
</body>
</html>