<?php
include("connexion.php");

$error = "";
$success = "";
$nom = "";
$prenom = "";
$age = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim(strip_tags($_POST["nom"] ?? ""));
    $prenom = trim(strip_tags($_POST["prenom"] ?? ""));
    $age = trim(strip_tags($_POST["age"] ?? ""));
    $email = trim(strip_tags($_POST["email"] ?? ""));
    $mot_de_passe_raw = $_POST["mot_de_passe"] ?? "";

    if ($nom === "" || $prenom === "" || $age === "" || $email === "" || $mot_de_passe_raw === "") {
        $error = "Veuillez renseigner tous les champs.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Adresse email non valide.";
    } elseif (!is_numeric($age) || (int)$age <= 0) {
        $error = "Âge invalide.";
    } else {
        $mot_de_passe = password_hash($mot_de_passe_raw, PASSWORD_DEFAULT);
        $req = $bdd->prepare("INSERT INTO etudiants (nom, prenom, age, email, mot_de_passe) VALUES (:nom, :prenom, :age, :email, :mot_de_passe)");

        try {
            $res = $req->execute([
                "nom" => $nom,
                "prenom" => $prenom,
                "age" => $age,
                "email" => $email,
                "mot_de_passe" => $mot_de_passe,
            ]);

            if ($res) {
                $success = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
                $nom = $prenom = $age = $email = "";
            } else {
                $error = "Une erreur est survenue lors de l'inscription.";
            }
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $error = "Cet email est déjà utilisé.";
            } else {
                $error = "Erreur base de données : " . $e->getMessage();
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Inscription</h1>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p class="success"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <form action="" method="POST">
        <div>
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>" required>
        </div>

        <div>
            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($prenom) ?>" required>
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
        </div>

        <div>
            <label for="age">Âge</label>
            <input type="number" id="age" name="age" value="<?= htmlspecialchars($age) ?>" required>
        </div>

        <div>
            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required>
        </div>

        <div>
            <button type="submit">INSCRIPTION</button>
        </div>
    </form>

    <p><a href="login.php">Vous avez déjà un compte ? Connectez-vous</a></p>
</body>
</html>