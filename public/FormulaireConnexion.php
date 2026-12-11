<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="assets/css/inscrire.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
</head>
<body>
<form action="../src/traitement/traitementConnexion.php" method="post">
    <label for="login">Email</label>
    <input type="email" name="login" id="login">
    <label for="mdp"></label>
    <input type="password" name="mdp" id="mdp">
    <button type="submit">Se Connecter</button>
</form>
<a href="FormulaireInscription.php">Vous n'aviez pas de compte ?</a>
<?php echo "<br>" ?>
<a href="FormulaireMdpOublier.php">Mot de passe Oublier ?</a>
</body>
</html>
