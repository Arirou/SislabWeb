<?php

if (empty($_SESSION)) {
    echo '<script>
        alert("Veuillez vous connecter");
        window.location.href = "../View/index.php";
        </script>';
}

