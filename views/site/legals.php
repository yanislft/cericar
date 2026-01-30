<?php
/**
 * Vue Mentions légales
 *
 * Page contenant les informations légales du site CERICAR :
 * éditeur, hébergement, données personnelles, cookies et responsabilité.
 *
 * @var yii\web\View $this
 */

use yii\helpers\Html;

$this->title = 'Mentions légales';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-9">

            <div class="text-center mb-4">
                <h1 class="h3 fw-bold mb-2">Mentions légales</h1>
                <p class="text-muted mb-0">
                    Informations légales relatives au site CERICAR.
                </p>
            </div>

            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4 p-md-5">

                    <h2 class="h5 fw-bold mt-0">1- Éditeur du site</h2>
                    <p class="mb-2">
                        <strong>Nom du site :</strong> CERICAR<br>
                        <strong>Projet :</strong> Projet AMS – Architecture Web (cadre pédagogique)<br>
                        <strong>Responsable de publication :</strong> Yanis Laftimi<br>
                        <strong>
                            <a href="<?= Yii::$app->urlManager->createUrl(['site/contact']) ?>" data-ajax-nav="1">
                                Contact
                            </a>
                        </strong>
                    </p>

                    <hr class="my-4">

                    <h2 class="h5 fw-bold">2- Hébergement</h2>
                    <p class="mb-2">
                        <strong>Hébergeur :</strong> CERI<br>
                        <strong>Adresse :</strong> 339 Chemin des Meinajaries - Avignon 84000<br>
                        <strong>Téléphone :</strong> 04 12 34 56 78
                    </p>

                    <hr class="my-4">

                    <h2 class="h5 fw-bold">3- Propriété intellectuelle</h2>
                    <p class="mb-0">
                        Le contenu du site (textes, images, logo, éléments graphiques) est fourni dans le cadre du projet.
                        Toute reproduction, représentation ou utilisation sans autorisation est interdite,
                        sauf exception prévue par la loi.
                    </p>

                    <hr class="my-4">

                    <h2 class="h5 fw-bold">4- Données personnelles</h2>
                    <p class="mb-2">
                        Certaines données peuvent être collectées (pseudo, email, profil, réservations)
                        uniquement pour le fonctionnement du service.
                    </p>
                    <p class="mb-0">
                        <strong>Droits :</strong> Vous pouvez demander l’accès, la modification ou la suppression
                        de vos données via la page Contact, conformément au RGPD.
                    </p>

                    <hr class="my-4">

                    <h2 class="h5 fw-bold">5- Cookies</h2>
                    <p class="mb-0">
                        Le site utilise uniquement des cookies techniques nécessaires au fonctionnement
                        (session utilisateur). Aucun cookie publicitaire n’est utilisé.
                    </p>

                    <hr class="my-4">

                    <h2 class="h5 fw-bold">6- Responsabilité</h2>
                    <p class="mb-0">
                        Les informations du site sont fournies à titre indicatif dans le cadre du projet.
                        L’éditeur ne saurait être tenu responsable d’éventuelles erreurs ou interruptions du service.
                    </p>

                    <hr class="my-4">

                    <p class="text-muted small mb-0">
                        Dernière mise à jour : <?= date('d/m/Y') ?>
                    </p>

                </div>
            </div>

        </div>
    </div>
</div>