<?php include 'db_connect.php'; ?>
<?php
// Récupération des demandes en attente
$query = $pdo->query("SELECT * FROM users WHERE status = 'en_attente' ORDER BY date_inscription DESC");
$requests = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord Admin - ANARS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#"><i class="bi bi-shield-lock-fill me-2"></i>Espace Admin</a>
            <a href="index.php" class="btn btn-outline-light btn-sm">Se déconnecter</a>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row mb-4 align-items-center">
            <div class="col">
                <h2 class="fw-bold">Validation des inscriptions</h2>
                <p class="text-muted">Gérez les demandes de nouveaux membres.</p>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Membre</th>
                                <th>N° Pension</th>
                                <th>Téléphone</th>
                                <th>Email</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="user-requests">
                            <?php if (count($requests) > 0): ?>
                                <?php foreach ($requests as $user): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold"><?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?></div>
                                            <div class="small text-muted">Inscrit le <?= date('d/m/Y', strtotime($user['date_inscription'])) ?></div>
                                        </td>
                                        <td><span class="badge bg-secondary"><?= htmlspecialchars($user['num_pension']) ?></span></td>
                                        <td><?= htmlspecialchars($user['telephone']) ?></td>
                                        <td><?= htmlspecialchars($user['email']) ?></td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-success btn-sm me-2" onclick="process(<?= $user['id'] ?>, 'valide')"><i class="bi bi-check-lg"></i></button>
                                            <button class="btn btn-outline-danger btn-sm" onclick="process(<?= $user['id'] ?>, 'rejete')"><i class="bi bi-trash"></i></button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="empty-state" class="text-center py-5 <?= count($requests) > 0 ? 'd-none' : '' ?>">
            <i class="bi bi-person-check text-muted display-1"></i>
            <p class="mt-3 lead text-muted">Toutes les demandes ont été traitées.</p>
        </div>
    </div>

    <script>
        function process(userId, action) {
            if(confirm(`Voulez-vous marquer cette demande comme ${action} ?`)) {
                window.location.href = `admin_action.php?id=${userId}&status=${action}`;
            }
        }
    </script>
</body>
</html>