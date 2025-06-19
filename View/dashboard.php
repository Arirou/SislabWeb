<?php
ob_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

require "../Controller/ControllerAffichageEtudiant.php";
include '../Model/ClassUtilisateur.php';

if (isset($_POST['parcours'])) {
    $selectedParcours = $_POST['parcours'];
} else {
    $selectedParcours = '';
}

if (empty($_SESSION['user'])) {
    echo '<script>
        alert("Veuillez vous connecter");
        window.location.href = "../View/PageConnexion.php";
        </script>';
}
$user = unserialize($_SESSION['user']);

$idDashboard = $_GET['id'];

$dashboardInfo = getDashboardById($idDashboard);
$dashboardFormations = getFormationOfADashboard($idDashboard);

$titre = !empty($dashboardInfo['nameofdashboard']) ? $dashboardInfo['nameofdashboard'] : "SANS NOM";

$courses = [];
foreach (getParcoursOfADashboard($idDashboard) as $parcours) {
    $courses[] = $parcours["nameparcours"];
}
?>


    <!doctype html>
    <html lang="fr">
    <head>
        <title>Les Candidats</title>
        <meta charset="UTF-8">
        <meta name="viewport"
              content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link rel="icon" href="../public/img/logoUPHF.ico">
        <link rel="stylesheet" href="../public/css/AffichageDashBoard.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"
              integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9"
              crossorigin="anonymous">
    </head>
    <body>
    <input type="hidden" id="courses" value="<?php echo htmlspecialchars(json_encode($courses)); ?>">

    <section class="bg-custom rounded p-3 mt-4">

        <div class="container mt-4">

            <div class="row align-items-center">
                <div class="col-md-3">
                    <label for="formation" class="form-label">Département</label>
                    <select class="form-select" name="formation" id="formationDashboard">
                        <option value="" selected="selected">Choisir la formation</option>
                        <?php
                        $selected = '';
                        $selectedFormation = (isset($_POST['formation'])) ? $_POST['formation'] : '';
                        foreach ($dashboardFormations as $formation) {
                            $selected = ($selectedFormation == $formation['nameformation']) ? 'selected' : ''; ?>
                        <option value="<?php echo $formation['nameformation']; ?>" <?php echo $selected ?>> <?php echo $formation['nameformation']; ?></option><?php
                        } ?>
                        <option value="Aucune Option">Aucune Option</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="parcours" class="form-label">Parcours</label>
                    <select class="form-select" name="parcours" id="parcours">
                        <option value="">Choisir un parcours</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="nameCandidates" class="form-label">Filtrage par nom</label>
                    <input type="text" class="form-control" name="nameCandidates" id="nameCandidates" placeholder="Filtrage par nom">
                </div>

                <div class="col-md-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="isActive" id="isActive">
                        <label for="isActive" class="form-check-label">Non-actif</label>
                    </div>
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" name="isFound" id="isFound">
                        <label for="isFound" class="form-check-label">Affiche ceux qui ont une alternance</label>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-12 d-flex justify-content-end">
                        <?php if ($dashboardInfo['isheadcount'])  : ?>
                            <div class="col-md-6">
                                <button type="button" id="modalShow" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                                    Afficher les effectifs
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

    </section>



        <section class="afficheCandidats">
            <div class="table-container">
                <div class="table-wrapper">
                    <table class="table" id="candidateTable">
                        <thead>
                        <tr>
                            <th>P.Nom</th>
                            <th>Formation</th>
                            <th>Détail</th>
                            <th>Modifier</th>
                        </tr>
                        </thead>
                        <tbody id="candidates_Infos">
                        </tbody>
                    </table>
                </div>
            </div>
        </section>


        <!--
        Code du modal repris de la documentation boostrap : Réadapté par Nathan Strady
        https://getbootstrap.com/docs/5.0/components/modal/
        -->
        <section id="modal">
            <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
                 aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="staticBackdropLabel">Les effectifs du tableau
                                : <?= !empty($dashboardInfo['nameofdashboard']) ? $dashboardInfo['nameofdashboard'] : "SANS NOM" ?> </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <h5> Informations sur tous les candidats</h5>
                            <table class="table">
                                <thead>
                                <tr>
                                    <th>Nombre de candidats</th>
                                    <th>Actifs</th>
                                    <th>Non-actifs</th>
                                    <th>Alternants</th>
                                    <th>Non-Alternants</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td><?= getNbEtuWithFormation($dashboardFormations); ?></td>
                                    <td style="color: green;"><?= getNbEtuActivesWithFormation($dashboardFormations, 1); ?></td>
                                    <td style="color: red;"><?= getNbEtuActivesWithFormation($dashboardFormations, 0); ?></td>
                                    <td style="color: green;"><?= getNbEtuFoundAppWithFormation($dashboardFormations, 1); ?></td>
                                    <td style="color: red;"><?= getNbEtuFoundAppWithFormation($dashboardFormations, 0); ?></td>
                                </tr>
                                </tbody>
                            </table>
                            <?php foreach ($dashboardFormations as $formation) {


                                $nbStudentFormation = getNbEtuPerFormation($formation['nameformation']);
                                $nbStudentParcours = getNbEtuPerParcours($formation['nameformation']);
                                ?>
                                <div class="rounded-box">
                                    <hr>
                                    <h5><?= $formation['nameformation'] ?></h5>
                                    <table class="table">
                                        <thead>
                                        <tr>
                                            <th>Nombre de candidat.e.s</th>
                                            <th>Actifs</th>
                                            <th>Non-actifs</th>
                                            <th>Alternants</th>
                                            <th>Non-Alternants</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td><?= (isset($nbStudentFormation['effectifformation'])) ? $nbStudentFormation['effectifformation'] : "0"; ?></td>
                                            <td style="color: green;"><?= isset($nbStudentFormation['actifs']) ? $nbStudentFormation['actifs'] : 0; ?></td>
                                            <td style="color: red;"><?= isset($nbStudentFormation['inactifs']) ? $nbStudentFormation['inactifs'] : 0; ?></td>
                                            <td style="color: green;"><?= isset($nbStudentFormation['alternants']) ? $nbStudentFormation['alternants'] : 0; ?></td>
                                            <td style="color: red;"><?= isset($nbStudentFormation['non_alternants']) ? $nbStudentFormation['non_alternants'] : 0; ?></td>
                                        </tr>
                                        </tbody>
                                    </table>

                                    <table class="table">
                                        <thead>
                                        <tr>
                                            <th>Parcours</th>
                                            <th>Nombre de candidat.e.s</th>
                                            <th>Actifs</th>
                                            <th>Non-actifs</th>
                                            <th>Alternants</th>
                                            <th>Non-Alternants</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php foreach ($nbStudentParcours as $nbStudent) {
                                            if (in_array($nbStudent['nameparcours'], $courses)) { ?>
                                                <tr>
                                                    <td><?= $nbStudent['nameparcours'] ?></td>
                                                    <td><?= (isset($nbStudent['nombreetudiants'])) ? $nbStudent['nombreetudiants'] : "0"; ?></td>
                                                    <td style="color: green;"><?= isset($nbStudent['actifs']) ? $nbStudent['actifs'] : 0; ?></td>
                                                    <td style="color: red;"><?= isset($nbStudent['inactifs']) ? $nbStudent['inactifs'] : 0; ?></td>
                                                    <td style="color: green;"><?= isset($nbStudent['alternants']) ? $nbStudent['alternants'] : 0; ?></td>
                                                    <td style="color: red;"><?= isset($nbStudent['non_alternants']) ? $nbStudent['non_alternants'] : 0; ?></td>
                                                </tr>
                                            <?php } ?>
                                        <?php } ?>


                                        </tbody>

                                    </table>
                                </div>
                            <?php } ?>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>





    <div class="d-flex justify-content-center my-4" id="pagination">
        <div id="pagination" class="d-flex justify-content-center my-4">
            <nav aria-label="Page navigation">
                <ul class="pagination">
                </ul>
            </nav>
        </div>
    </div>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
    <script src="../public/js/jsPagination.js"></script>
    <script src="../public/js/JsDashBoard.js"></script>
    <script src="../public/js/jsParcoursFilterDashboard.js"></script>

    <?php
$content = ob_get_contents();
ob_end_clean();

require_once "../View/PageLayout.php";
?>

