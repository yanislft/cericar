<?php
/**
 * Vue Profil utilisateur
 *
 * Affiche les informations personnelles de l'internaute connecté,
 * ses réservations effectuées et, s'il possède un permis valide,
 * les voyages qu'il a proposés.
 *
 * @var yii\web\View              $this
 * @var app\models\Internaute     $user
 * @var app\models\Reservation[] $reservations
 * @var app\models\Voyage[]      $voyagesProposes
 */

use yii\helpers\Html;
use yii\helpers\Url;

?>

<div class="container my-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0">Mon profil</h1>
    </div>

    <div class="row g-4">

        <!-- COLONNE GAUCHE : INFOS UTILISATEUR -->
        <div class="col-12 col-lg-4">
            <div class="card shadow-sm">
                <div class="card-body">

                    <!-- Photo + identité -->
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="flex-shrink-0">
                            <img
                                src="<?= Html::encode($user->photo ?: Yii::getAlias('@web') . '/images/default.jpg') ?>"
                                alt="Photo profil"
                                class="rounded-circle border"
                                style="width:72px;height:72px;object-fit:cover;"
                            >
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-bold fs-5">
                                <?= Html::encode($user->prenom . ' ' . $user->nom) ?>
                            </div>
                            <div class="text-muted">
                                @<?= Html::encode($user->pseudo) ?>
                            </div>
                        </div>
                    </div>

                    <!-- Informations principales -->
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Mail</span>
                            <span class="fw-semibold"><?= Html::encode($user->mail) ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Permis</span>
                            <span class="fw-semibold">
                                <?= Html::encode($user->permis ?: 'Non renseigné') ?>
                            </span>
                        </li>
                    </ul>

                    <!-- Actions rapides -->
                    <div class="mt-3 d-grid gap-2">
                        <a href="<?= Url::to(['site/recherche-voyage']) ?>"
                           class="btn btn-outline-success"
                           data-ajax-nav="1">
                            Rechercher un trajet
                        </a>

                        <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->permis != '0'): ?>
                            <a href="<?= Url::to(['site/proposer-voyage']) ?>"
                               class="btn btn-success"
                               data-ajax-nav="1">
                                Proposer un trajet
                            </a>
                        <?php else: ?>
                            <button class="btn btn-secondary" disabled>
                                Proposer un trajet (permis requis)
                            </button>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>

        <!-- COLONNE DROITE : RÉSERVATIONS & VOYAGES -->
        <div class="col-12 col-lg-8">
            <div class="row g-4">

                <!-- Mes réservations -->
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Mes réservations</span>
                            <span class="badge text-bg-primary"><?= count($reservations) ?></span>
                        </div>

                        <div class="card-body">
                            <?php if (empty($reservations)): ?>
                                <div class="alert alert-light border mb-0">
                                    Aucune réservation pour le moment.
                                </div>
                            <?php else: ?>
                                <div class="list-group">
                                    <?php foreach ($reservations as $r): ?>
                                        <?php
                                            $v = $r->voyage0 ?? null;
                                            $t = $v->trajet0 ?? null;          
                                            $c = $v->conducteur0 ?? null;      
                                            $prix = $v->prixVoyage ?? null;
                                        ?>

                                        <div class="list-group-item">
                                            
                                            <div class="d-flex justify-content-between align-items-start gap-3">
                                                
                                                <div class="flex-grow-1">
                                                    
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <div class="fw-semibold">
                                                            Réservation #<?= (int)$r->id ?>

                                                            
                                                        </div>

                                                        

                                                        <span class="badge text-bg-success">Confirmée</span>
                                                    </div>

                                                    <div class="text-muted small mt-1">
                                                        <?php if ($t): ?>
                                                            <span class="fw-semibold"><?= Html::encode($t->depart . ' → ' . $t->arrivee) ?></span>
                                                            · <?= (int)$t->distance ?> km
                                                        <?php else: ?>
                                                            <span>Trajet inconnu</span>
                                                        <?php endif; ?>
                                                    </div>

                                                    <div class="row g-2 mt-2 text-muted small">
                                                        <div class="col-12 col-md-6">
                                                            <span class="fw-semibold">Départ :</span>
                                                            <?= $v ? Html::encode($v->heuredepart) . 'h' : '—' ?>
                                                        </div>

                                                        <div class="col-12 col-md-6">
                                                            <span class="fw-semibold">Places réservées :</span>
                                                            <?= (int)$r->nbplaceresa ?>
                                                        </div>

                                                        <div class="col-12 col-md-6">
                                                        <?php if ($c && !empty($c->photo)): ?>
                                                            <div class="flex-shrink-0">
                                                                <img
                                                                    src="<?= Html::encode($c->photo) ?>"
                                                                    alt="Photo conducteur"
                                                                    class="rounded-circle border"
                                                                    style="width:52px;height:52px;object-fit:cover;"
                                                                >
                                                            </div>
                                                        <?php endif; ?>    
                                                        <span class="fw-semibold">Conducteur :</span>
                                                            <?php if ($c): ?>
                                                                <?= Html::encode($c->prenom . ' ' . $c->nom) ?>
                                                                
                                                            <?php else: ?>
                                                                —
                                                            <?php endif; ?>

                                                            
                                                        </div>

                                                        <div class="col-12 col-md-6">
                                                            <span class="fw-semibold">Véhicule :</span>
                                                            <?php if ($v): ?>
                                                                <?= $v->typeVehicule ? Html::encode($v->typeVehicule->typev) : '—' ?>
                                                                <?= $v->marqueVehicule ? ' · ' . Html::encode($v->marqueVehicule->marquev) : '' ?>
                                                            <?php else: ?>
                                                                —
                                                            <?php endif; ?>
                                                        </div>

                                                        <div class="col-12 col-md-6">
                                                            <span class="fw-semibold">Prix total :</span>
                                                            <?= $prix !== null ? number_format($prix, 2, ',', ' ') . ' €' : '—' ?>
                                                        </div>

                                                        <div class="col-12 col-md-6">
                                                            <span class="fw-semibold">Places restantes :</span>
                                                            <?= $v ? (int)$v->getPlacesDisponibles() : '—' ?>
                                                        </div>

                                                        <div class="col-12">
                                                            <span class="fw-semibold">Contraintes :</span>
                                                            <?= ($v && $v->contraintes) ? Html::encode($v->contraintes) : 'Aucune' ?>
                                                        </div>
                                                    </div>

                                                </div>

                                                

                                            </div>

                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Mes voyages proposés (si permis valide) -->
                <?php if ($user->permis != '0'): ?>
                    <div class="col-12">
                        <div class="card shadow-sm">
                            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                                <span class="fw-bold">Mes voyages proposés</span>
                                <span class="badge text-bg-primary"><?= count($voyagesProposes) ?></span>
                            </div>

                            <div class="card-body">
                                <?php if (empty($voyagesProposes)): ?>
                                    <div class="alert alert-light border mb-0">
                                        Aucun voyage proposé pour le moment.
                                    </div>
                                <?php else: ?>
                                    <div class="list-group">
                                        <?php foreach ($voyagesProposes as $v): ?>
                                            <?php
                                                $t = $v->trajet0 ?? null;

                                                $reservees = (int)$v->getPlacesReservees();
                                                $dispo     = (int)$v->getPlacesDisponibles();

                                                $prix1 = $v->prixVoyage;
                                                
                                                $badgeClass = ($dispo > 0) ? 'text-bg-success' : 'text-bg-danger';
                                                $badgeText  = ($dispo > 0) ? ($dispo . ' dispo') : 'COMPLET';
                                            ?>

                                            <div class="list-group-item">
                                                <div class="d-flex justify-content-between align-items-start gap-3">

                                                    <div class="flex-grow-1">

                                                        <div class="d-flex align-items-center justify-content-between">
                                                            <div class="fw-semibold">
                                                                Voyage #<?= (int)$v->id ?>
                                                            </div>

                                                            <span class="badge <?= $badgeClass ?>">
                                                                <?= Html::encode($badgeText) ?>
                                                            </span>
                                                        </div>

                                                        <div class="text-muted small mt-1">
                                                            <?php if ($t): ?>
                                                                <span class="fw-semibold"><?= Html::encode($t->depart . ' → ' . $t->arrivee) ?></span>
                                                                · <?= (int)$t->distance ?> km
                                                            <?php else: ?>
                                                                <span>Trajet inconnu</span>
                                                            <?php endif; ?>
                                                        </div>

                                                        <div class="row g-2 mt-2 text-muted small">
                                                            <div class="col-12 col-md-6">
                                                                <span class="fw-semibold">Départ :</span>
                                                                <?= Html::encode($v->heuredepart) ?>h
                                                            </div>

                                                            <div class="col-12 col-md-6">
                                                                <span class="fw-semibold">Tarif :</span>
                                                                <?= number_format((double)$v->tarif, 2, ',', ' ') ?> €/km
                                                            </div>

                                                            <div class="col-12 col-md-6">
                                                                <span class="fw-semibold">Prix (1 passager) :</span>
                                                                <?= $prix1 !== null ? number_format($prix1, 2, ',', ' ') . ' €' : '—' ?>
                                                            </div>

                                                            <div class="col-12 col-md-6">
                                                                <span class="fw-semibold">Places :</span>
                                                                <?= $reservees ?> réservées · <?= $dispo ?> dispo
                                                            </div>

                                                            <div class="col-12 col-md-6">
                                                                <span class="fw-semibold">Véhicule :</span>
                                                                <?= $v->typeVehicule ? Html::encode($v->typeVehicule->typev) : '—' ?>
                                                                <?= $v->marqueVehicule ? ' · ' . Html::encode($v->marqueVehicule->marquev) : '' ?>
                                                            </div>

                                                            <div class="col-12 col-md-6">
                                                                <span class="fw-semibold">Contraintes :</span>
                                                                <?= Html::encode($v->contraintes ?: 'Aucune') ?>
                                                            </div>
                                                        </div>

                                                    </div>

                                                </div>
                                            </div>

                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>

    </div>
</div>