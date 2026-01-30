<?php
/**
 * Vue partielle : résultats des voyages
 *
 * Affiche la liste des voyages correspondant à la recherche.
 * Cette vue est injectée dynamiquement en AJAX dans recherche-voyage.php.
 *
 * @var yii\web\View $this
 * @var \app\models\Voyage[] $voyages
 * @var \app\models\Trajet|null $trajet
 * @var string|null $message
 * @var int|null $nbPlaces
 */

use yii\helpers\Html;
use yii\helpers\Url;
?>

<?php if (!empty($voyages)): ?>
    <div class="resultats-voyages">

        <h2 class="resultats-title">Résultats</h2>

        <p id="resultats-message"></p>

        <?php foreach ($voyages as $v): ?>
            <div class="voyage-card">

                <!-- En-tête carte -->
                <div class="voyage-card-header">
                    <div class="voyage-card-main">

                        <div class="voyage-card-title">
                            <?= $v->trajet0
                                ? Html::encode($v->trajet0->depart . ' → ' . $v->trajet0->arrivee)
                                : 'Trajet inconnu' ?>
                        </div>

                        <div class="voyage-card-sub">
                            <?= Html::encode($v->trajet0->distance) ?> km

                            <?php if ($v->conducteur0): ?>
                                <span class="ms-2 d-inline-flex align-items-center gap-2">
                                    <span>
                                        – Conducteur :
                                        <?= Html::encode($v->conducteur0->nom . ' ' . $v->conducteur0->prenom) ?>
                                    </span>

                                    <?php if ($v->conducteur0->photo): ?>
                                        <img
                                            src="<?= Html::encode($v->conducteur0->photo) ?>"
                                            alt="Photo conducteur"
                                            class="rounded-circle border"
                                            style="width:32px;height:32px;object-fit:cover;"
                                        >
                                    <?php endif; ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="voyage-card-price">
                        <?= number_format(
                            $v->tarif * $v->trajet0->distance * $nbPlaces,
                            2,
                            ',',
                            ' '
                        ) ?> €

                        <?php if (!Yii::$app->user->isGuest): ?>

                            <!-- Cas : pas assez de places -->
                            <?php if ($nbPlaces > $v->getPlacesDisponibles()): ?>
                                <?php if ($v->getPlacesDisponibles() > 0): ?>
                                    <span class="btn btn-reserver btn-warning">
                                        Pas assez de places
                                    </span>
                                <?php else: ?>
                                    <span class="btn btn-reserver btn-danger">
                                        COMPLET
                                    </span>
                                <?php endif; ?>

                            <!-- Cas : réservation possible -->
                            <?php else: ?>
                                <?= Html::beginForm(
                                    ['site/reserver-voyage'],
                                    'post',
                                    ['class' => 'reservation-form', 'data-ajax' => 'true']
                                ) ?>
                                    <?= Html::hiddenInput('id', (int)$v->id) ?>
                                    <?= Html::hiddenInput('nbPlaces', (int)$nbPlaces) ?>

                                    <button type="submit" class="btn btn-reserver btn-success">
                                        Réserver
                                    </button>
                                <?= Html::endForm() ?>
                            <?php endif; ?>

                        <?php else: ?>
                            <!-- Utilisateur non connecté -->
                            <a href="<?= Url::to(['site/login']) ?>"
                               class="btn btn-primary"
                               data-ajax-nav="1">
                                Se connecter pour réserver
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Infos détaillées -->
                <div class="voyage-card-infos">

                    <div class="voyage-card-col">
                        <div class="voyage-label">Départ</div>
                        <div class="voyage-value">
                            <?= Html::encode($v->heuredepart) ?>h
                        </div>
                    </div>

                    <div class="voyage-card-col">
                        <div class="voyage-label">Places</div>
                        <div class="voyage-value">
                            <span class="badge-places">
                                <?= (int)$v->getPlacesReservees() ?> réservées
                            </span>

                            <span class="badge-places
                                <?= ($v->getPlacesDisponibles() >= $nbPlaces)
                                    ? 'badge-places-dispo'
                                    : 'badge-places-indispo' ?>">
                                <?= (int)$v->getPlacesDisponibles() ?> dispo
                            </span>
                        </div>
                    </div>

                    <div class="voyage-card-col">
                        <div class="voyage-label">Véhicule</div>
                        <div class="voyage-value">
                            <?= $v->typeVehicule
                                ? Html::encode($v->typeVehicule->typev)
                                : '' ?>
                            <?= $v->marqueVehicule
                                ? ' · ' . Html::encode($v->marqueVehicule->marquev)
                                : '' ?>
                        </div>
                    </div>

                    <div class="voyage-card-col">
                        <div class="voyage-label">Contraintes</div>
                        <div class="voyage-value">
                            <?= Html::encode($v->contraintes ?: 'Aucune') ?>
                        </div>
                    </div>

                </div>
            </div>
        <?php endforeach; ?>

    </div>
<?php else: ?>
    <p>Aucun voyage trouvé pour cette recherche.</p>
<?php endif; ?>