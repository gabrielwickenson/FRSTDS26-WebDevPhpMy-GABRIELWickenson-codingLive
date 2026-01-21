<?php
// ÉTAPE 1: Créer un tableau d'articles 
$articles = array(
    //Article 1
    array(
        "id" => 1,
        "titre" => "Mon premier article sur le PHP",
        "contenu" => "Le PHP est un langage puissant pour le web. Aujourd'hui, je 
vais vous montrer comment afficher des données dynamiquement.",
        "auteur" => "Alice",
        "date" => "2025-01-05"
    ),
    //Article 2
    array(
        "id" => 2,
        "titre" => "Boucles et Fonctions",
        "contenu" => "Les boucles permettent de traiter plusieurs données sans 
répéter le code. Les fonctions organisent notre code.",
        "auteur" => "Bob",
        "date" => "2025-01-08"
    ),
    //Article 3
    array(
        "id" => 3,
        "titre" => "HTML et Bootstrap",
        "contenu" => "Bootstrap rend le design facile et responsif. Pas besoin de 
CSS complexe pour créer un site professionnel.",
        "auteur" => "Charlie",
        "date" => "2025-01-10"
    ),
    //Article 4
    array(
        "id" => 4,
        "titre" => "Fonction avec Return",
        "contenu" => "Une fonction peut retourner une valeur pour l'utiliser 
ailleurs dans le code. Très utile pour les calculs.",
        "auteur" => "Alice",
        "date" => "2025-01-12"
    )
);

// Extraire les auteurs uniques
$authors = array_unique(array_column($articles, "auteur"));

// Récupérer l'auteur sélectionné depuis l'URL (GET)
$selectedAuthor = isset($_GET['author']) ? $_GET['author'] : null;

// Filtrer les articles selon l'auteur sélectionné
if ($selectedAuthor) {
    $filtered = array_filter($articles, function($article) use ($selectedAuthor) {
        return $article['auteur'] === $selectedAuthor;
    });
} else {
    $filtered = $articles; // Afficher tous les articles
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
    <!-- Composant Bootstrap: navbar  -->
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <span class="navbar-brand">Portfolio Personnel</span>
        </div>
    </nav>
    <!-- Contenue principal -->
    <div class="container mt-5">
        <h1>Portfolio personnel de GABI</h1>
        <p>Bienvenue sur mon Portfolio . Decouvrez mes Travaux.</p>

        <!-- Section Travaux -->
        <h2 class="mt-5">Mes Travaux</h2>

         <!-- ÉTAPE 2: Ajouter des boutons de filtrage par auteur -->
        <div class="mb-4">
            <h5>Filtrer par auteur</h5>
            <a href="?" class="btn btn-outline-secondary">Tous les articles</a>
            <?php foreach ($authors as $author): ?>
                <?php $isActive = ($selectedAuthor === $author) ? 'active' : ''; ?>
                <a href="?author=<?= urlencode($author); ?>" 
                   class="btn btn-outline-primary <?= $isActive; ?>">
                   <?= htmlspecialchars($author); ?>
                </a>
            <?php endforeach; ?>
        </div>


        <!-- Grille de Travail -->
        <div class="row g-3 mt-3" id="conteneurTravaux">


            <!-- ÉTAPE 1: Afficher les articles avec foreach -->
            <?php
            function afficherArticle($article)
            {
                echo ' <div class="col-md-4">';
                echo '<div class="card">';
                echo '<div class="card-body">';
                echo '<span style= "font-size: small ; color:gray;">' . htmlspecialchars($article["id"]) . '</span>';
                echo '<h5 class="card-title">' . htmlspecialchars($article["titre"]) . '</h5>';
                echo '<p class="card-text">' . htmlspecialchars($article["contenu"]) . '</p>';
                echo '<small class= "text-muted"> Par ' . htmlspecialchars($article["auteur"]) . ' -- ' . $article["date"] . '</small>';
                echo '  <div>';
                echo '<a href="#" class="btn btn-primary">Lire plus</a>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
            }
            // FONCTION : Trier les articles par date (du plus récent au plus ancien)
            function sortByDate($articles)
            {
                usort($articles, function ($a, $b) {
                    // Convertir les dates en timestamps pour la comparaison
                    $dateA = strtotime($a["date"]);
                    $dateB = strtotime($b["date"]);
                    // Trier du plus récent au plus ancien
                    return $dateB - $dateA;
                });
                return $articles;
            }

            // FONCTION : Filtrer les articles par auteur
            function filterByAuthor($articles, $author)
            {
                return array_filter($articles, function ($article) use ($author) {
                    return $article["auteur"] === $author;
                });
            }

            // FONCTION : Compter le nombre d'articles
            function compterArticles($articles)
            {
                return count($articles);
            }
            // FONCTION : Obtenir un article par ID
            function obtenirArticleParId($articles, $id)
            {
                foreach ($articles as $article) {
                    if ($article["id"] === $id) {
                        return $article;
                    }
                }
                return null;
            }

            // Récupérer le filtrage par auteur depuis l'URL
            $selectedAuthor = $_GET['author'] ?? null;
            //Appliquer le filtrage si un auteur est sélectionné
            if ($selectedAuthor) {
                $filtered = filterByAuthor($articles, $selectedAuthor);
            }
            //Sinon, afficher tous les articles
            else {
                //
                $filtered = $articles;
            }

            
            
            echo "<p class='text-muted'>" . count($filtered) . " article(s) trouvé(s)</p>";
            if (empty($filtered)) {
                echo "<div class='alert alert-info'>Aucun article trouvé pour l'auteur sélectionné.</div>";
            } else {
                foreach ($filtered as $article) {
                    echo afficherArticle($article);
                }
            }
            ?>
            
            <!-- Articles Cachés -->
            <div class="row g-3 mt-3" id="articlesCachés" style="display: none;">
                <!-- Article 4 -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Gaphique Design</h5>
                            <p class="card-text">jai decouvert comment faire mon premier design . C'est fatiguant!</p>
                            <a href="#" class="btn btn-primary">Lire plus</a>
                        </div>
                    </div>
                </div>
                <!-- Article 5 -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Installation systeme solaire photovoltaique</h5>
                            <p class="card-text">jai appris a faire l'installation de mon premier systemen. C'est
                                hhhmmmm !</p>
                            <a href="#" class="btn btn-primary">Lire plus</a>
                        </div>
                    </div>
                </div>
                <!-- Article 6 -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Techniques Windows</h5>
                            <p class="card-text">jai decouvert comment installer mon premier fenetre . C'est tres
                                interesant.
                                satisfaisant!</p>
                            <a href="#" class="btn btn-primary">Lire plus</a>
                        </div>
                    </div>
                </div>
            </div>
            <!--Bouton pour charger plus d'articles-->
            <div class="mt-5 text-center">
                <button id="boutChargerPlus" class="btn btn-success btn-lg">charger plus de Travaux</button>
            </div>
        </div>
       

        <script src="script.js"></script>
    </div>
</body>

</html>