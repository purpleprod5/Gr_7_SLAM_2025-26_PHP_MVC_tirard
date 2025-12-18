<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des frais - Espace Visiteur</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header>
        <div class="logo">GSB</div>
    </header>
    
    <div class="dropdown">
        <button class="dropbtn" id="toggleMenu">Menu ▼</button>
        <div class="dropdown-content" id="navigation">
            <a href="index.php" class="active">Visiteur</a>
            <a href="fiche_frais">Fiche frais</a>
            <a href="frais-forfait">Frais forfait</a>
            <a href="fiche-frais-for-frait">Fiche frais for frait</a>
            <a href="fiche-note-frais">Fiche note de frais</a>
            <a href="etat-frais">État des frais</a>
            <a href="deconnexion">Déconnexion</a>
        </div>
    </div>
    
    <main>
        <h1>Gestion des frais</h1>
        
        <h2>Récapitulatif des fiches de frais</h2>
        <table>
            <thead>
                <tr>
                    <th>Mois</th>
                    <th>nbJustificatifs</th>
                    <th>Montant forfaitisé</th>
                    <th>date</th>
                    <th>État</th>
                </tr>
            </thead>
                <?php 
                    foreach ($datafichefrais as $indice){
                        
                        // Affichage de la ligne
                        echo '<tr>';
                        echo '<td>' . $indice->mois . '</td>';
                        echo '<td>' . $indice->nbJustificatifs . '</td>'; // Il y avait une balise </span> en trop ici
                        echo '<td>' . $indice->montantValide . ' €</td>';
                        echo '<td>' . $indice->dateModif . '</td>';
                        echo '<td><span class="etat '. $indice->idEtat .'">' . $indice->idEtat . '</span></td>'; // Balise span fermée correctement
                        echo '</tr>';
                    }
                ?>
        </table>
        
        <h2>Détails des frais hors forfait</h2>
        <table>
            <thead>
                <tr>
                    <th>Mois</th>
                    <th>Montant</th>
                    <th>date</th>
                    <th>Description</th>
                </tr>
            </thead>
            <?php 
                    foreach ($datafiche_hors_frais as $indice){
                        
                        echo '<tr>';
                        echo '<td>' . esc($indice['mois']) . '</td>';
                        echo '<td>' . esc($indice['montant']) . ' €</td>';
                        echo '<td>' . esc($indice['date']) . '</td>';
                        echo '<td>' . esc($indice['libelle']) . '</td>'; // Suppression de la balise span incorrecte
                        echo '</tr>';
                    }
                ?>
        </table>
    </main>
    <script>
        document.getElementById('toggleMenu').addEventListener('click', function() {
            document.getElementById('navigation').classList.toggle('show');
        });
    </script>
</body>
</html>

