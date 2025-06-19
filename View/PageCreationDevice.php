<?php
ob_start();
$titre = "Enregistrer un candidat";
session_start();

include '../Model/ClassUtilisateur.php';

$user = unserialize($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Création Device ThingsBoard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<section class="container mt-5">

    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert <?= $_SESSION['success'] ? 'alert-success' : 'alert-danger' ?>">
            <?= htmlspecialchars($_SESSION['message']) ?>
        </div>
        <?php unset($_SESSION['message'], $_SESSION['success']); ?>
    <?php endif; ?>

    <h2>Créer un nouveau device ThingsBoard</h2>

    <form method="post" action="../Controller/ControllerCreationDevice.php" novalidate>
        <div class="mb-3">
            <label for="deviceName" class="form-label">Nom du device <span class="text-danger">*</span></label>
            <input type="text" id="deviceName" name="deviceName" class="form-control" required>
            <div class="invalid-feedback">Le nom du device est requis.</div>
        </div>

        <div class="mb-3">
            <label for="label" class="form-label">Label</label>
            <input type="text" id="label" name="label" class="form-control">
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <input type="text" id="description" name="description" class="form-control">
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" id="isGateway" name="isGateway" class="form-check-input">
            <label for="isGateway" class="form-check-label">Est-ce une gateway ?</label>
        </div>

        <div class="mb-3">
            <label for="customerId" class="form-label">Client (Customer) <span class="text-danger">*</span></label>
            <select id="customerId" name="customerId" class="form-select" required>
                <option value="">-- Sélectionner un client --</option>
                <?php if (isset($_SESSION['customers'])): ?>
                    <?php foreach ($_SESSION['customers'] as $customer): ?>
                        <option value="<?= htmlspecialchars($customer['id']['id']) ?>">
                            <?= htmlspecialchars($customer['title']) ?>
                        </option>
                    <?php endforeach; ?>
                    <?php unset($_SESSION['customers']); ?>
                <?php else: ?>
                    <option disabled>Aucun client trouvé</option>
                <?php endif; ?>
            </select>
            <div class="invalid-feedback">Le client est requis.</div>
        </div>

        <button type="submit" class="btn btn-primary">Créer</button>
    </form>

</section>

<script>
    (() => {
        'use strict'
        const forms = document.querySelectorAll('form')

        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                form.classList.add('was-validated')
            }, false)
        })
    })();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$content = ob_get_contents();
ob_end_clean();

require_once "../View/PageLayout.php";
?>
