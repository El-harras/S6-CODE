<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presentation</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="CSS/Presentation-style.css">
</head>

<body>

    <header>
        <div class="logo">
            <img src="images/LOGO.png" alt="logo LifeFlow">
            <h2>LifeFlow</h2>
        </div>
        <div class="compte">
            <a href="../Gestion_modules/modules.html" class="connecter">Se connecter</a>
            <a href="#" class="creer">Créer un compte</a>
        </div>
    </header>

    <section>

        <div class="resume">
            <p class="Soutien">Une vie plus sereine</p>
            <h1>Tout ce qui compte, dans un seul flux.</h1>
            <p>
                LifeFlow réunit votre budget, votre maison, votre véhicule, votre santé, vos
                tâches et vos rendez-vous dans un espace personnel. Chaque matin, vous
                voyez ce qui demande votre attention.
            </p>
            <div class="actions">
                <a href="#" class="creer">Créer un compte</a>
                <a href="#" class="connecter">J'ai déjà un compte</a>
            </div>
            <div class="propietes">
                <p><ion-icon name="ellipse"></ion-icon> Données visibles par vous seul</p>
                <p><ion-icon name="ellipse"></ion-icon> Téléphone et ordinateur</p>
                <p><ion-icon name="ellipse"></ion-icon> Français · English · العربية</p>
            </div>
        </div>


        <div class="example">
            <div class="colonne">
                <div class="carte">
                    <p class="petit">Reste à dépenser</p>
                    <p class="gros">3 420,50 <span>MAD</span></p>
                    <div class="barre">
                        <div class="vert"></div>
                    </div>
                    <p class="petit">57 % du budget utilisé</p>
                </div>
                <div class="carte">
                    <p class="etiquette taches">Tâches</p>
                    <p class="titre">3 sur 5 accomplies</p>
                    <div class="barre">
                        <div class="teal"></div>
                    </div>
                </div>
            </div>

            <div class="colonne decale">
                <div class="carte">
                    <p class="etiquette sante">Santé</p>
                    <p class="gros">13:00</p>
                    <p class="petit">Metformine · 500 mg</p>
                </div>
                <div class="carte">
                    <p class="etiquette vehicule">Véhicule</p>
                    <p class="titre">Vidange dans 280 km</p>
                    <div class="barre">
                        <div class="orange"></div>
                    </div>
                </div>
            </div>
        </div>



    </section>

    <main>
        <div>
            <h2>Cinq espaces pour le quotidien</h2>
            <p class="text">Activez ceux dont vous avez besoin. Les autres restent cachés, sans rien perdre.</p>
            <div class="cinq">
                <?php foreach ($options as $option): ?>
                    <div class="<?= htmlspecialchars($option['choise']) ?>">
                        <ion-icon name="<?= htmlspecialchars($option['icon']) ?>"></ion-icon>
                        <h4><?= htmlspecialchars($option['type']) ?></h4>
                        <p><?= htmlspecialchars(mb_substr($option['travail'], 0, 200)) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div>
            <h2>Prêt en trois étapes</h2>
            <p class="text">Moins de deux minutes entre l'inscription et votre première journée.</p>
            <div class="pret">
                <?php foreach ($etapes as $etape): ?>
                    <div class="etapes">
                        <div class="rond"></div>
                        <h4><?= htmlspecialchars($etape['options']) ?></h4>
                        <p><?= htmlspecialchars(mb_substr($etape['actions'], 0, 200)) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </main>

    <footer>
        <h2>
            Une meilleure organisation <br>
            pour une vie plus sereine.
        </h2>
        <a href="#">Créer mon compte</a>
    </footer>

    <script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>
</body>

</html>