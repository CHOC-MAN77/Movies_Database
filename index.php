<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="/css/style.css">
    <title>Document</title>
</head>
<body>
    <?include_once("./header.php"); ?>

    <section class="hero_section">
        <h1>Vivez la magie du <br><span>grand écran.</span></h1>

        <p>
            Le point de rendez-vous de ceux qui aiment le septième art.
        </p>

        <a href="./search.html" class="btn-hero">
            Voir les films
            <i class="fa-solid fa-arrow-right"></i>
        </a>
    </section>

    <main id="tendance">
        <section class="tendance">
            <h2>Films tendance</h2>

            <div class="films_tendances">
                <!-- Liste de 3 films tendances en 2026 -->
            </div>

        </section>

        <section class="plusDeFilms2026">
            <h2>Plus de films 2026</h2>

            <div id="liste-2026">

            </div>
            <button id="charger_plus">Charger plus de films</button>
        </section>
        <?include_once("./footer.php"); ?>
    </main>
    
</body>
</html>