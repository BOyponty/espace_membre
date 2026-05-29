<?php
include("connexion.php");
session_start();

$error = "";
$success = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $mot_de_passe = $_POST["mot_de_passe"] ?? "";

    if ($email === "" || $mot_de_passe === "") {
        $error = "Veuillez remplir l'email et le mot de passe.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Adresse email non valide.";
    } else {
        $req = $bdd->prepare("SELECT id, nom, mot_de_passe FROM etudiants WHERE email = :email LIMIT 1");
        $req->execute(["email" => $email]);
        $user = $req->fetch();

        if ($user && password_verify($mot_de_passe, $user["mot_de_passe"])) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["nom"];
            $success = "Connexion réussie. Bonjour " . htmlspecialchars($user["nom"]) . " !";
            $email = "";
        } else {
            $error = "Email ou mot de passe incorrect.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Connexion</h1>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p class="success"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <form action="" method="POST">
        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
        </div>

        <div>
            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required>
        </div>

        <div>
            <button type="submit">SE CONNECTER</button>
        </div>
    </form>

    <p><a href="register.php">Pas encore inscrit ?</a></p>
</body>
</html>