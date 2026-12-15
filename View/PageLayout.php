<?php

include('../Controller/ControllerLayout.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);


global $titre, $content;
$database = new DatabaseAlert();
if (!isset($_SESSION['user'])) {
    $user = '';
    $alert = 0;
} else {
    $user = unserialize($_SESSION['user']);
    $alert = $database->hasPastAlert($user->getLogin());
}
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-translate-customization" content="9f841e7780177523-3214ceb76f765f38-gc38c6fe6f9d06436-c">
    <title><?= htmlspecialchars($titre) ?></title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="icon" href="../public/img/logo_ico.ico">
    <link rel="stylesheet" href="../public/css/footerandbutton.css">
    <script src="../public/js/languageToggle.js" defer></script>
    <script>
        var titreInitial = "<?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?>";
    </script>
</head>
<body>
<header>
    <nav class="navbar navbar-expand-lg navbar-light bg-blue">
        <a class="navbar-brand ms-4" href="PageAccueil.php">
            <img src="../public/img/logo-couleur.png" alt="SISLAB   " class="img-fluid" style="max-height: 40px;">
        </a>
        <div class="navbar-center-title">
            <h1 class="navbar-title">
                <?= htmlspecialchars($titre) ?>
            </h1>
        </div>
        <?php if (basename($_SERVER['PHP_SELF']) !== 'index.php'): ?>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
                    aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        <?php endif; ?>
        <?php if (basename($_SERVER['PHP_SELF']) !== 'index.php'): ?>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
            <ul class="navbar-nav">
                <?php else: ?>
                <div class="d-flex justify-content-end" id="navbarNavDropdown">
                    <ul class="navbar-nav">
                        <?php endif; ?>
                <?php if ($user === null || is_string($user)): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="PageConnexion.php">
                                    <i class="bi bi-box-arrow-in-right" style="font-size: 3.5rem;"></i>
                                </a>
                            </li>
                        <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link d-flex align-items-center" href="PageProfil.php" style="padding: 0px;">
                                <i class="bi bi-person-circle" style="font-size: 1.5rem;"></i>
                                <span class="ms-2">
                                <?= htmlspecialchars($user->getLastName() ?? '') . " " . htmlspecialchars(($user->getFirstName() ?? '')[0]) . "." ?>
                            </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="PageAlertes.php">
                                <?= $alert > 0 ? '<i class="bi bi-bell-fill" style="font-size: 1.5rem;"></i>' : '<i class="bi bi-bell" style="font-size: 1.5rem;"></i>' ?>
                            </a>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="langDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-translate" style="font-size: 1.5rem;"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="langDropdown">
                                <li><a class="dropdown-item lang-option" href="#" data-lang="french">Français</a></li>
                                <li><a class="dropdown-item lang-option" href="#" data-lang="vietnamese">Vietnamien</a></li>
                                <li><a class="dropdown-item lang-option" href="#" data-lang="english">Anglais</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../Controller/logout.php">
                                <i class="bi bi-arrow-bar-right" style="font-size: 1.5rem;"></i>
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
    </nav>
</header>


<div class="container-body">
    <?php if (isset($_SESSION['user'])): ?>
        <section>
            <div class="container">
                <nav class="navbar navbar-expand-md navbar-light bg-light">
                    <a class="navbar-brand" href="#">Navigation bar</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarSupportedContent"
                            aria-controls="#navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav me-auto">
                            <li class="nav-item">
                                <a class="nav-link" href="PageAccueil.php">Home page</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="PageMachines.php">Visualize machines</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="DisplayCreationDevice.php">Register a system</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="PageEnvoieMail.php">Send an e-mail</a>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </section>
    <?php endif; ?>
<?php
    if (basename($_SERVER['PHP_SELF']) === 'PageAccueil.php' || basename($_SERVER['PHP_SELF']) === 'PageLayout.php' || basename($_SERVER['PHP_SELF']) === 'index.php'):
    if ($user == ''):
    ?>
        <main class="container mt-4">
            <div class="row">
                <div class="col-md-6">
                    <div class="border border-dark p-3">
                        <div class="viet-text">
                            <p> Chào mừng bạn đến với trang web SISLAB – không gian quản trị dành riêng cho việc
                                quản lý, giám sát và khai thác dữ liệu IoT. Đây là giao diện chỉ dành cho quản trị
                                viên, được thiết kế để tập trung luồng dữ liệu và tối ưu hóa việc trực quan hóa
                                thông qua ThingsBoard.<br/><br/>

                                SISLAB được xây dựng với một tầm nhìn rõ ràng: cung cấp một môi trường điều khiển
                                hiệu quả để theo dõi, tổ chức và phân tích dữ liệu từ các thiết bị kết nối. Với sự
                                tích hợp của ThingsBoard, nền tảng này cho phép giám sát thiết bị một cách chi tiết,
                                hiển thị dữ liệu theo thời gian thực và quản lý nâng cao các quy tắc và cảnh
                                báo.<br/><br/>

                                Hãy khám phá các mục chức năng để kết nối cảm biến mới, truy cập vào các bảng điều
                                khiển động và phân tích dữ liệu lịch sử. Bạn cũng có thể cấu hình nguồn dữ liệu cục
                                bộ, tích hợp các gateway và quản lý người dùng được phép truy cập. SISLAB là một
                                công cụ dạng mô-đun, phù hợp với các mục đích học thuật, thử nghiệm hoặc công
                                nghiệp.<br/><br/>

                                Là quản trị viên, bạn đóng vai trò trung tâm của hệ thống: điều khiển cấu trúc nền
                                tảng, định tuyến luồng dữ liệu và đảm bảo tính nhất quán trong việc hiển thị dữ
                                liệu. SISLAB là trung tâm điều hành giúp bạn đảm bảo chất lượng, bảo mật và tính phù
                                hợp của dữ liệu.<br/><br/>

                                Việc làm chủ dự án IoT của bạn bắt đầu từ đây, trong không gian quản trị của SISLAB.
                                Chào mừng bạn đến với trung tâm thần kinh của hạ tầng IoT của bạn.</p>
                        </div>
                        <div class="english-text" style="display:none;">
                            <p>Welcome to the SISLAB website, your administration space dedicated to the
                                management, supervision, and exploitation of IoT data. This is an interface reserved
                                for administrators, designed to centralize data flows and optimize visualization
                                through ThingsBoard.<br/><br/>

                                SISLAB was built with a clear vision: to provide an efficient control environment
                                for monitoring, organizing, and analyzing data from connected devices. With
                                ThingsBoard integration, the platform enables precise equipment monitoring,
                                real-time data visualization, and advanced rule and alert management.<br/><br/>

                                Browse through our functional sections to connect new sensors, explore dynamic
                                dashboards, and analyze historical data. You can also configure local sources,
                                integrate gateways, and manage user access to data. SISLAB is a modular tool
                                designed to adapt to academic, experimental, or industrial use cases.<br/><br/>

                                As an administrator, you are at the heart of the system: you control the platform's
                                structure, define data flows, and ensure the coherence of visualizations. SISLAB is
                                your control center for guaranteeing the quality, security, and relevance of the
                                data.<br/><br/>

                                Your connected project mastery starts here, in the SISLAB admin space. Welcome to
                                the nerve center of your IoT infrastructure.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <img src="../public/img/layout.jpg" alt="Apprenticeship Opportunities" class="img-fluid">
                    <div class="text-center mt-2">
                        <div class="btn-group btn-group-toggle" data-toggle="buttons">
                            <label class="btn btn-secondary active">
                                <input type="radio" name="languageOptions" id="frenchOption" autocomplete="off" checked>
                                Vietnamien
                            </label>
                            <label class="btn btn-secondary">
                                <input type="radio" name="languageOptions" id="englishOption" autocomplete="off">
                                English
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    <?php
    endif;
    endif;
    ?>
<?= $content ?>
</div>
<footer class="bg-light text-center text-lg-start mt-4">
    <div class="text-center p-3" style="background-color: rgba(15, 148, 180, 1);">
        <div class="viet-text">
            <p>© 2025 Sislab. Mọi quyền được bảo lưu.</p>
        </div>
        <div class="english-text" style="display:none;">
            <p>© 2025 Sislab. All rights reserved.</p>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" async defer></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.lang-option').forEach(el => {
            el.addEventListener('click', e => {
                e.preventDefault();
                const lang = el.dataset.lang;
                triggerTranslation(lang);
            });
        });
    });
</script>
</body>
</html>
