<?php
/**
 * Vue page d’accueil (index)
 *
 * Page principale de l’application CERICAR.
 * Présente le concept du site et redirige vers la recherche de trajets.
 *
 * @var yii\web\View $this
 */

use yii\bootstrap5\Html;

$this->title = 'CERICAR';
?>

<div class="site-index">

    <!-- Présentation du site -->
    <div class="text-center my-5">
        <h1 class="fw-bold display-5">CERICAR</h1>
        <p class="lead text-muted mt-3">
            Le covoiturage simple, économique et convivial 🚗
        </p>
    </div>

    <!-- Bouton principal vers la recherche de trajets -->
    <div class="text-center my-5">
        <?= Html::a(
            '🔍 Rechercher un trajet',
            ['site/recherche-voyage'],
            [
                'class' => 'btn btn-success btn-lg px-5 py-3 fw-bold',
                'data-ajax-nav' => '1',
            ]
        ) ?>
    </div>

    <!-- Section explicative -->
    <div class="row text-center mt-5">

        <!-- Recherche -->
        <div class="col-md-4">
            <div class="p-4">
                <h5 class="fw-bold">🔍 Trouvez un trajet</h5>
                <p class="text-muted">
                    Accédez rapidement aux trajets disponibles selon vos besoins.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="p-4">
                <h5 class="fw-bold">🚗 Proposez un voyage</h5>
                <p class="text-muted">
                    Publiez vos trajets et partagez les frais de transport.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="p-4">
                <h5 class="fw-bold">🤝 Voyagez ensemble</h5>
                <p class="text-muted">
                    Une solution écologique et conviviale pour tous.
                </p>
            </div>
        </div>

    </div>

</div>