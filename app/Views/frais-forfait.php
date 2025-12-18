
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des frais - Frais forfait</title>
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
        <h2>Historique des montants forfaitaires</h2>
        <table>
            <thead>
                <tr>
                    <th>Date de modification</th>
                    <th>prix</th>
                    <th>quantite</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                    <?php 

                        foreach ($ligne_forfatiser as $indice) {

                            if ($indice['idFraisForfait'] == 'ETP'){

			                    $prixE = $indice['quantite'] * 110;
		                    }elseif ($indice['idFraisForfait'] == 'KM'){

                                $prixK = $indice['quantite'] * 1;
                            }elseif ($indice['idFraisForfait'] == 'NUI') {

                                $prixN = $indice['quantite'] * 80;
                            }elseif ($indice['idFraisForfait'] == 'REP') {
                                $prixR = $indice['quantite'] * 25;
                            };

                            
                            if ($indice['idFraisForfait'] == 'KM'){
                                $prix = $prixK;
                                $libelle = 'frais kilométrique';
                            }elseif ($indice['idFraisForfait'] == 'ETP'){ 
                                $prix = $prixE;
                                $libelle = 'forfait étape';
                            }elseif ($indice['idFraisForfait'] == 'NUI'){
                                $prix = $prixN;
                                $libelle = 'nuitée hotel';
                            }else {
                                $prix = $prixR;
                                $libelle = 'repas restaurant';
                            };

                            echo '<tr>';
                            echo '<td>' . esc($indice['mois']) . '</td>';
                            echo '<td>' . $prix .' €</td>';
                            echo '<td>' . esc($indice['quantite']) . '</td>'; 
                            echo '<td>'. $libelle . '</td>';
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

