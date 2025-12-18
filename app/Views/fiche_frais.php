<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des frais - Fiche frais</title>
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
        <h1>Fiche de frais</h1>
        <div class="form-container">
            <h2>Nouvelle fiche de frais</h2>
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                <div class="form-row">
                    <div class="form-group">
                        <label for="mois">Mois</label>
                        <input type="month" id="mois" name="mois" value="<?php echo $moisActuel = date('Y-m'); ?>" readonly required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="date-modif">Date de dernière modification</label>
                        <input type="date" id="date-modif" name="date-modif" value="<?php echo $dateActuelle = date('Y-m-d'); ?>" readonly required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="forfait-etape">Forfait étape</label>
                        <input type="number" id="forfait-etape" name="forfait-etape" value="<?php echo isset($forfaitEtape) ? htmlspecialchars($forfaitEtape): ''; ?>" step="0.1" required>
                    </div>
                    <div class="form-group">
                        <label for="frais-kilometrique">Frais kilométrique</label>
                        <input type="number" id="frais-kilometrique" name="frais-kilometrique" value="<?php echo isset($forfaitEtape) ? htmlspecialchars($forfaitEtape): ''; ?>" step="0.01" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="nuitee-hotel">Nuitée hôtel</label>
                        <input type="number" id="nuitee-hotel" name="nuitee-hotel" value="<?php echo isset($forfaitEtape) ? htmlspecialchars($forfaitEtape): ''; ?>" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <label for="repas-restaurant">Repas restaurant</label>
                        <input type="number" id="repas-restaurant" name="repas-restaurant" value="<?php echo isset($forfaitEtape) ? htmlspecialchars($forfaitEtape): ''; ?>" step="0.01" required>
                    </div>
                </div>
                <div class="button-container">
                    <button type="reset" class="btn btn-reset">Réinitialiser</button>   
                    <button type="submit" class="btn btn-submit">Confirmer</button>
                </div>
            </form>
        </div>
        
        <h2>Liste des fiches de frais</h2>
        <table>
            <thead>
                <tr>
                    <th>Mois</th>
                    <th>Nb. Justificatifs</th>
                    <th>Montant validé</th>
                    <th>Date de modification</th>
                    <th>État</th>
                </tr>
            </thead>
            <tbody>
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
            </tbody>
        </table>
    </main>

    <script>
        document.getElementById('toggleMenu').addEventListener('click', function() {
            document.getElementById('navigation').classList.toggle('show');
        });
    </script>
</body>
</html>

