<?php
ob_start();

$titre = "Notifications";

require "../Controller/ControllerAlert.php";

// Langue et traductions
$lang = $_SESSION['lang'] ?? 'french';
$translations = include '../Controller/translations.php';
$t = $translations[$lang];

$f = false;
if (isset($_SESSION["Future"])) {
    $f = $_SESSION["Future"];
}

$user = unserialize($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9"
          crossorigin="anonymous">
    <link rel="stylesheet" href="../public/css/pagedesAlertes.css">
    <title><?= htmlspecialchars($t['alerts']) ?></title>
</head>
<body>

<section>
    <div id="add" class="container mt-4">
        <h1><?= $t['add_alert'] ?></h1>
        <form method="POST" action="../Controller/ControllerAlert.php">
            <div class="form-group mb-3">
                <label for="Date"><?= $t['date'] ?></label>
                <input type="date" class="form-control" name="Date" min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>">
            </div>
            <div class="form-group mb-3">
                <label for="Note"><?= $t['note'] ?></label>
                <textarea class="form-control" name="Note" maxlength="300" required></textarea>
            </div>
            <div class="form-check mb-3">
                <input type="checkbox" class="form-check-input" name="Global" id="Global" value="on">
                <label class="form-check-label" for="Global"><?= $t['global_alert'] ?></label>
            </div>
            <button type="submit" class="btn btn-primary" name="Add"><?= $t['add'] ?></button>
        </form>
    </div>
</section>

<section class="affichage">
    <div class="container mt-5">
        <h1><?= $t['alerts'] ?></h1>
        <form method="POST" action="../Controller/ControllerAlert.php" class="mb-3">
            <div class="form-check form-check-inline">
                <input type="checkbox" class="form-check-input" name="Future" id="Future" value="on" <?= isset($_POST['Apply']) ? 'checked' : '' ?>>
                <label class="form-check-label" for="Future"><?= $t['show_future_alerts'] ?></label>
            </div>
            <button type="submit" class="btn btn-primary ms-2" name="Apply"><?= $t['apply'] ?></button>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                <tr>
                    <th scope="col"><?= $t['date'] ?></th>
                    <th scope="col"><?= $t['note'] ?></th>
                    <th scope="col"><?= $t['action'] ?></th>
                </tr>
                </thead>
                <tbody>
                <?php
                $results = ListAlert($user->getLogin(), $f);
                foreach ($results as $row): ?>
                    <tr>
                        <td><?= $row[2] ?></td>
                        <td><?= $row["note"] ?></td>
                        <td>
                            <form method="POST" action="../Controller/ControllerAlert.php">
                                <input type="hidden" name="id" value="<?= $row[0] ?>">
                                <button type="submit" class="btn btn-danger btn-sm" name="Delete"><?= $t['delete'] ?></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Ajout de Popper + Bootstrap Bundle pour que le dropdown fonctionne -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-qL4Fd+eWku/7KY8u4PQY5rpR2aMX1o1vZ7XjvLTnM5GcnbfjrM+eSYumzOaDx9tN"
        crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+AMvyTG2xJgZGzBXVf5D0dz8+fMa2"
        crossorigin="anonymous"></script>

</body>
</html>

<?php
$content = ob_get_contents();
ob_end_clean();
require_once "../View/PageLayout.php";
?>
