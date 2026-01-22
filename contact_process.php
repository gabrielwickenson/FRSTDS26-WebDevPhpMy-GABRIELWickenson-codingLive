<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //initialiser un tableau pour stocker les erreurs
    $errors = [];
    //recupereration et nettoyage des données du formulaire
    $name = trim($_POST["Name"]);
    $email = trim($_POST["Email"]);
    $message = trim($_POST["Message"]);
    //validation couche 1 : Champs obligatoires
    if (empty($name)) {
        $errors[] = "Le nom est requis.";
    }
    if (empty($email)) {
        $errors[] = "Un email valide est requis.";
    }
    if (empty($message)) {
        $errors[] = "Le message ne peut pas être vide.";
    }
    //validation couche 2 : Format des données valides
    if (empty($errors)) {
        //verifiez la longueur du nom
        if (strlen($name) < 2) {
            $errors[] = "Le nom doit contenir au moins 2 caractères.";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "L'adresse email n'est pas valide. {format : user@domain.com}";
        }
        if (strlen($message) < 10) {
            $errors[] = "Le message doit contenir au moins 10 caractères.";
        }
    }


?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Portfolio</title>
    <!-- Bootstrap CSS depuis cmd -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <!-- Composant Bootstrap: navbar  -->
        <nav class="navbar navbar-dark bg-dark">
            <div class="container-fluid">
                <span class="navbar-brand">Portfolio Personnel</span>
            </div>
        </nav>
    </header>

    <!-- Contenue principal -->
    <div class="container mt-5">
        <h1>Portfolio personnel de GABI</h1>
        <p>Bienvenue sur mon Portfolio . Decouvrez mes Travaux.</p>

        <!-- Section Travaux -->
        <h2 class="mt-5">Confirmation d'envoi de message</h2>
        <?php
     
            if (!empty($errors)) {
            echo '<div class="error-list">';
                foreach ($errors as $error) {
                    echo "<div class='alert alert-danger' role='alert'>$error</div>";
                }
            echo '</div>';
            } else {
                echo "<p> Merci, <strong>$name</strong>, pour votre message. Je vous recontacterai sous peu.</p>";

            }
        
        ?>
    </div>

    <script src="script.js"></script>
</body>

</html>
<?php
}?>