<?php
/**
 * Layout principal (main.php)
 *
 * Contient la structure globale :
 * - head (assets, meta, css externes)
 * - navbar (liens + menu utilisateur)
 * - zone de contenu (#ajax-content) pour la navigation AJAX
 * - footer
 *
 * @var yii\web\View $this
 * @var string $content
 */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Html;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>

    <!-- Librairies CSS externes -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="site-layout">
<?php $this->beginBody() ?>

<!-- Bannière de notification -->
<div id="notification-banner"><span id="notification-text"></span></div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white">
    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand" href="<?= Yii::$app->homeUrl ?>" data-ajax-nav="1">
            <img src="<?= Yii::getAlias('@web') ?>/images/CERICAR.png"
                 alt="CERICAR"
                 class="navbar-logo">
        </a>

        <!-- Bouton mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNavbar" aria-controls="mainNavbar"
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Contenu -->
        <div class="collapse navbar-collapse" id="mainNavbar">

            <!-- Menu gauche -->
            <ul class="navbar-nav mb-2 mb-lg-0 menu-left" style="margin-right:auto;">
                <li class="nav-item">
                    <a class="nav-link" href="<?= Yii::$app->urlManager->createUrl(['site/recherche-voyage']) ?>" data-ajax-nav="1">
                        Covoiturage
                    </a>
                </li>

                <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->permis != '0'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= Yii::$app->urlManager->createUrl(['site/proposer-voyage']) ?>" data-ajax-nav="1">
                            Proposer un voyage
                        </a>
                    </li>
                <?php endif; ?>
            </ul>

            <!-- Menu droite (utilisateur) -->
            <ul class="navbar-nav" style="margin-left:auto;">
                <?php if (Yii::$app->user->isGuest): ?>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown"
                           role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-user fa-xl"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="<?= \yii\helpers\Url::to(['site/login']) ?>" data-ajax-nav="1">
                                    Connexion
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="<?= \yii\helpers\Url::to(['site/signup']) ?>" data-ajax-nav="1">
                                    Inscription
                                </a>
                            </li>
                        </ul>
                    </li>

                <?php else: ?>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown"
                           role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <?= Yii::$app->user->identity->pseudo ?>
                            <i class="fa-solid fa-user-check fa-xl"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="<?= \yii\helpers\Url::to(['site/profil']) ?>" data-ajax-nav="1">
                                    Mon profil
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <!-- Déconnexion -->
                                <form method="post" action="<?= \yii\helpers\Url::to(['site/logout']) ?>">
                                    <?= \yii\helpers\Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->csrfToken) ?>
                                    <button type="submit" class="dropdown-item text-danger">
                                        Déconnexion
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>

                <?php endif; ?>
            </ul>

        </div>
    </div>
</nav>

<!-- CONTENU -->
<main id="main" class="site-content flex-shrink-0" role="main">
    <!-- Zone remplacée par la navigation AJAX -->
    <div class="container" id="ajax-content">

        <?= Alert::widget() ?>
        <?= $content ?>

    </div>
</main>

<!-- FOOTER -->
<footer class="footer-cericar mt-5">
    <div class="container py-4">
        <div class="row align-items-center text-center text-md-start">

            <!-- Marque -->
            <div class="col-md-4 mb-3 mb-md-0">
                <strong class="footer-brand">© CERICAR 2025</strong>
            </div>

            <!-- Liens -->
            <div class="col-md-4 mb-3 mb-md-0 text-center">
                <a class="footer-link" href="<?= Yii::$app->urlManager->createUrl(['site/legals']) ?>" data-ajax-nav="1">Mentions légales</a>
                <span class="footer-separator">•</span>
                <a class="footer-link" href="<?= Yii::$app->urlManager->createUrl(['site/contact']) ?>" data-ajax-nav="1">Contact</a>
                <span class="footer-separator">•</span>
                <a class="footer-link" href="<?= Yii::$app->urlManager->createUrl(['site/about']) ?>" data-ajax-nav="1">À propos</a>
            </div>

            <div class="col-md-4 text-md-end text-center">
                <span class="footer-project">Projet AMS Architechture Web</span>
            </div>

        </div>
    </div>
</footer>

<!-- JS Bootstrap (dropdown, navbar mobile...) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>