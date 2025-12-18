<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GSB - Connexion</title>
    <link rel="stylesheet" href="/css/style.css">
    <style>
        body {
            background-color: #f5f5f5;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }
    </style>
</head>
<body>
    <div class="language-selector">fr-FR</div>
    
    <div class="login-container">
        <div class="logo-container">
            <div class="logo-box">
                <div class="logo-icon">&#9764;</div>
                <div class="logo-text">GSB</div>
            </div>
        </div>
        
        <div class="login-header">
            <div class="login-step">Étape 1 sur 1</div>
            <h1>Connexion</h1>
        </div>
        

        <form id="loginForm" method="post">
            <div class="form-group">
                <label for="username">Identifiant</label>
                <input type="text" id="username" name="login" required>
            </div>
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn-login">Se connecter</button>
        </form>
    </div>

    <!--<script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            window.location.href = 'index.php';
        });
    </script>-->
</body>
</html>

