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
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $name = htmlspecialchars($_POST["Name"]);
            echo "<p>merci <strong>$name</strong>, pour votre message. Nous vous répondrons sous peu.</p>";
        }
        ?>
    </div>

    <script src="script.js"></script>
</body>

</html>