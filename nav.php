<?php
$trenutnastranica = basename($_SERVER['SCRIPT_NAME']);

switch ($trenutnastranica) {
    case 'omeni.php':
        $title = "O meni | Marko Radovanovic";
        break;
    case 'projekti.php':
        $title = "Projekti | Marko Radovanovic";
        break;
    case 'kontakt.php':
        $title = "Kontakt | Marko Radovanovic";
        break;
        default:
            $title = "Marko Radovanovic";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="widht=device-width, initial-scale=1">
    <title><?php echo $title?></title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <script src="js/bootstrap.bundle.js"></script>
</head>
<body>
<nav class="navbar sm:navbar-expand bg-1 fg-2">
        <div class="container">
            <a class="navbar-brand logo" href="index.php">marko.<span>rad</span></a>
            <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon" aria-hidden="true"></span>
            </button>
            <dialog class="drawer drawer-end" tabindex="-1" id="navbarNav" aria-labelledby="navbarNavLabel">
                <div class="drawer-header">
                    <h5 class="drawer-title" id="navbarNavLabel">Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Close"></button>
                </div>
                <div class="container-fluid ul_format">
                    <ul class="nav justify-content-end">
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($trenutnastranica == 'index.php') ? 'active' : ''; ?>" aria-current="page" href="index.php">Početna</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($trenutnastranica == 'omeni.php') ? 'active' : ''; ?>" href="omeni.php">O meni</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link <?php echo ($trenutnastranica == 'projekti.php') ? 'active' : ''; ?>" href="projekti.php">Projekti <span class="caret">▾</span></a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="projekti.php#kod">Programiranje</a></li>
                                <li><a class="dropdown-item" href="projekti.php#foto">Fotografija</a></li>
                                <li><a class="dropdown-item" href="projekti.php">Svi projekti</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($trenutnastranica == 'kontakt.php') ? 'active' : ''; ?>" href="kontakt.php">Kontakt</a>
                        </li>
                    </ul>
                </div>
            </dialog>
        </div>
    </nav>



