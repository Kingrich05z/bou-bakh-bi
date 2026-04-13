<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Identification Admin - ANARS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; height: 100vh; display: flex; align-items: center; }
        .login-card { border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 90%; max-width: 400px; padding: 2rem; margin: auto; }
    </style>
</head>
<body>
    <div class="login-card bg-white text-center container-fluid">
        <h2 class="fw-bold text-primary mb-4">Administration</h2>
        <p class="text-muted mb-4">Entrez le code d'accès confidentiel</p>
        <div class="mb-3">
            <input type="password" id="accessCode" class="form-control form-control-lg text-center" placeholder="Code d'accès">
        </div>
        <button onclick="verifyCode()" class="btn btn-primary btn-lg w-100 mb-3">Se connecter</button>
        <div id="errorMsg" class="alert alert-danger py-2" style="display:none;">Code incorrect.</div>
        <a href="index.php" class="text-decoration-none small text-secondary">Retour au site</a>
    </div>

    <script>
        function verifyCode() {
            const input = document.getElementById('accessCode').value;
            const error = document.getElementById('errorMsg');
            if (input === '2018292') {
                window.location.href = 'admin_dashboard.php';
            } else {
                error.style.display = 'block';
                document.getElementById('accessCode').value = '';
            }
        }
        document.getElementById('accessCode').addEventListener('keypress', function (e) {
            if (e.key === 'Enter') verifyCode();
        });
    </script>
</body>
</html>