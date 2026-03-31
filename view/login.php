<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Connexion</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body class="bg-light">
  <main class="auth">
    <section class="card">
      <h1>Authentification</h1>

      <form action="../controller/loginAction.php" method="post" novalidate>
        <label class="field">
          <span>Adresse e-mail</span>
          <input type="email" name="email" required placeholder="exemple@domaine.com" />
        </label>

        <label class="field">
          <span>Mot de passe</span>
          <input type="password" name="password" required placeholder="********" />
        </label>

        <button class="btn btn-primary w-100" type="submit">Se connecter</button>
      </form>

      <p class="hint">
        Liens de navigation (maquette) :
        <a href="user.php">Espace user</a> ·
        <a href="admin.php">Espace admin</a>
      </p>
    </section>
  </main>

  <script src="app.js"></script>
</body>
</html>