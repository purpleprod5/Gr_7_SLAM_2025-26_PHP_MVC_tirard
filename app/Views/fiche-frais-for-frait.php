<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiche de frais hors forfait</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header>
        <div class="logo">GSB</div>
    </header>

    <div class="dropdown">
        <button class="dropbtn" id="toggleMenu">Menu ▼</button>
        <div class="dropdown-content" id="navigation">
            <a href="<?= site_url('index') ?>" class="active">Visiteur</a>
            <a href="<?= site_url('fiche-frais') ?>">Fiche frais</a>
            <a href="<?= site_url('frais-forfait') ?>">Frais forfait</a>
            <a href="<?= site_url('frais-hors-forfait') ?>">Fiche frais hors forfait</a>
            <a href="<?= site_url('etat-frais') ?>">État des frais</a>
            <a href="<?= site_url('deconnexion') ?>">Déconnexion</a>
        </div>
    </div>

    <main>
        <div class="form-container">
            <h2><?= isset($frais) ? 'Modifier frais hors forfait' : 'Nouvelle fiche de frais hors forfait' ?></h2>
            <form method="POST" action="<?= site_url('frais-hors-forfait/save') ?>">
                <input type="hidden" name="id" value="<?= isset($frais['id']) ? esc($frais['id']) : '' ?>">
                <div class="form-row">
                    <div class="form-group">
                        <label for="mois">Mois</label>
                        <input type="month" id="mois" name="mois" value="<?= isset($frais['mois']) ? esc($frais['mois']) : esc($moisActuel) ?>" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="montant">Montant</label>
                        <input type="number" id="montant" name="montant" step="0.01" value="<?= isset($frais['montant']) ? esc($frais['montant']) : '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="date-modif">Date de dernière modification</label>
                        <input type="date" id="date-modif" name="date-modif" value="<?= isset($frais['date']) ? esc($frais['date']) : esc($dateActuelle) ?>" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="commentaire">Description</label>
                        <input type="text" id="commentaire" name="commentaire" value="<?= isset($frais['libelle']) ? esc($frais['libelle']) : '' ?>" required>
                    </div>
                </div>
                <div class="button-container">
                    <button type="reset" class="btn btn-reset">Réinitialiser</button>
                    <button type="submit" class="btn btn-submit">Confirmer</button>
                </div>
            </form>
        </div>

        <h1>Fiche de frais hors forfait</h1>
        <table>
            <thead>
                <tr>
                    <th>Mois</th>
                    <th>Montant</th>
                    <th>Date</th>
                    <th>Description</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($getFraisByUser as $frais): ?>
                    <tr>
                        <td><?= esc($frais['mois']) ?></td>
                        <td><?= esc($frais['montant']) ?> €</td>
                        <td><?= esc($frais['date']) ?></td>
                        <td><?= esc($frais['libelle']) ?></td>
                        <td><a href="<?= site_url('frais-hors-forfait/edit/' . $frais['id']) ?>">Modifier</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

    <footer>
        <p>&copy; 2025 - Gestion des frais</p>
    </footer>

    <script>
        document.getElementById('toggleMenu').addEventListener('click', function() {
            document.getElementById('navigation').classList.toggle('show');
        });
    </script>
</body>
</html>
