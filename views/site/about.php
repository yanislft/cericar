<?php
/**
 * Vue "À propos"
 *
 * Présente le projet CERICAR :
 * - objectif de l’application
 * - fonctionnalités principales
 * - contexte pédagogique
 *
 * @var yii\web\View $this
 */

use yii\helpers\Html;

$this->title = 'À propos';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10">

            <!-- Carte principale -->
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4 p-md-5">

                    <!-- Titre -->
                    <div class="text-center mb-4">
                        <h1 class="h3 fw-bold mb-2">À propos de CERICAR</h1>
                        <p class="text-muted mb-0">
                            Une application de covoiturage simple pour rechercher, proposer et réserver un trajet.
                        </p>
                    </div>

                    <hr class="my-4">

                    <!-- Contenu -->
                    <div class="row g-4">

                        <!-- Objectif -->
                        <div class="col-12 col-md-6">
                            <h2 class="h5 fw-semibold mb-2">Notre objectif</h2>
                            <p class="text-muted mb-0">
                                Faciliter les déplacements en mettant en relation conducteurs et passagers,
                                tout en optimisant les trajets et en réduisant les coûts.
                            </p>
                        </div>

                        <!-- Fonctionnalités -->
                        <div class="col-12 col-md-6">
                            <h2 class="h5 fw-semibold mb-2">Ce que vous pouvez faire</h2>
                            <ul class="text-muted mb-0 ps-3">
                                <li>Rechercher un trajet (départ, arrivée, nombre de places).</li>
                                <li>Réserver un voyage en quelques clics.</li>
                                <li>Proposer un trajet si vous avez un permis valide.</li>
                                <li>Consulter votre profil, vos réservations et vos voyages proposés.</li>
                            </ul>
                        </div>

                        <!-- Contexte pédagogique -->
                        <div class="col-12">
                            <h2 class="h5 fw-semibold mb-2">Projet pédagogique</h2>
                            <p class="text-muted mb-0">
                                CERICAR est un projet réalisé dans le cadre de l’enseignement « Architecture Web »
                                à l’Université d’Avignon. L’application met en pratique l’authentification,
                                la gestion de formulaires, l’accès aux données et les interactions utilisateur.
                            </p>
                        </div>
                    </div>

                    <!-- Boutons d’action -->
                    <div class="d-flex flex-column flex-md-row gap-2 justify-content-center mt-4">
                        <a href="<?= \yii\helpers\Url::to(['site/recherche-voyage']) ?>"
                           class="btn btn-success btn-lg"
                           data-ajax-nav="1">
                            Rechercher un trajet
                        </a>

                        <?php if (Yii::$app->user->isGuest): ?>
                            <a href="<?= \yii\helpers\Url::to(['site/signup']) ?>"
                               class="btn btn-outline-success btn-lg"
                               data-ajax-nav="1">
                                Créer un compte
                            </a>
                        <?php else: ?>
                            <a href="<?= \yii\helpers\Url::to(['site/profil']) ?>"
                               class="btn btn-outline-success btn-lg"
                               data-ajax-nav="1">
                                Voir mon profil
                            </a>
                        <?php endif; ?>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>