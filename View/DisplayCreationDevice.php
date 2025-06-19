<?php
ob_start();
$titre = "Register a system";
session_start();

include '../Model/ClassUtilisateur.php';
include '../Controller/thingsboard_connexion.php';

// Langue et traductions
$lang = $_SESSION['lang'] ?? 'french';
$translations = include '../Controller/translations.php';
$t = $translations[$lang];

$user = unserialize($_SESSION['user']);

// Récupération des clients ThingsBoard ici même
$thingsboardUrl = 'http://ohw.us.to:8080';
$thingsboardToken = getThingsBoardToken();

$ch = curl_init("{$thingsboardUrl}/api/customers?pageSize=1000&page=0");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "X-Authorization: Bearer $thingsboardToken"
]);
$response = curl_exec($ch);
curl_close($ch);

$customers = [];
$data = json_decode($response, true);
if (isset($data['data'])) {
    $customers = $data['data'];
}
?>

<section class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card p-4" style="background-color: #0f94b4;">
                <?php if (isset($_SESSION['message'])): ?>
                    <div class="alert <?= $_SESSION['success'] ? 'alert-success' : 'alert-danger' ?>">
                        <?= htmlspecialchars($_SESSION['message']) ?>
                    </div>
                    <?php unset($_SESSION['message'], $_SESSION['success']); ?>
                <?php endif; ?>

                <h2><?= $t['create_device_title'] ?></h2>

                <form method="post" action="../Controller/ControllerCreationDevice.php" novalidate>
                    <div class="mb-3">
                        <label for="deviceName" class="form-label"><?= $t['device_name'] ?> <span class="text-danger">*</span></label>
                        <input type="text" id="deviceName" name="deviceName" class="form-control" required>
                        <div class="invalid-feedback"><?= $t['device_name_required'] ?></div>
                    </div>

                    <div class="mb-3">
                        <label for="label" class="form-label"><?= $t['device_label'] ?></label>
                        <input type="text" id="label" name="label" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label"><?= $t['device_description'] ?></label>
                        <input type="text" id="description" name="description" class="form-control">
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" id="isGateway" name="isGateway" class="form-check-input">
                        <label for="isGateway" class="form-check-label"><?= $t['device_gateway'] ?></label>
                    </div>

                    <div class="mb-3">
                        <label for="customerId" class="form-label"><?= $t['device_customer'] ?> <span class="text-danger">*</span></label>
                        <select id="customerId" name="customerId" class="form-select" required>
                            <option value=""><?= $t['device_customer_select'] ?></option>
                            <?php foreach ($customers as $customer): ?>
                                <option value="<?= htmlspecialchars($customer['id']['id']) ?>">
                                    <?= htmlspecialchars($customer['title']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback"><?= $t['device_customer_required'] ?></div>
                    </div>

                    <button type="submit" class="btn btn-light"><?= $t['create_button'] ?></button>
                </form>
            </div>
        </div>
    </div>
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

<?php
$content = ob_get_contents();
ob_end_clean();

require_once "../View/PageLayout.php";
?>
