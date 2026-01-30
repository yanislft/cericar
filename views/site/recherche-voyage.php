<?php
/**
 * Vue Recherche voyage
 *
 * Affiche le formulaire de recherche (départ, arrivée, places)
 * et la zone qui recevra les résultats (HTML renvoyé en AJAX).
 *
 * @var yii\web\View $this
 * @var app\models\RechercheVoyageForm $model
 * @var app\models\Voyage[] $voyages
 * @var string|null $message
 */

use yii\widgets\ActiveForm;
use yii\helpers\Html;
?>

<div class="page-section">

    <!-- Titre de la page -->
    <h1 class="text-center" style="margin-bottom: 30px;">
        Où est-ce que vous allez ?
    </h1>

    <!-- Image + barre de recherche -->
    <div class="search-img">
        <img src="<?= Yii::getAlias('@web/images/i1.jpg') ?>" alt="Covoiturage">

        <!-- Formulaire de recherche (AJAX) -->
        <div class="search-bar-wrapper search-bar-on-img">
            <?php $form = ActiveForm::begin([
                'id'     => 'recherche-voyage-form',
                'method' => 'post',
                'action' => ['site/recherche-voyage'],

                // Options AJAX génériques
                'options' => [
                    'class'        => 'search-bar-form',
                    'data-ajax'    => 'true',
                    'data-target'  => '#resultats-voyages',
                    'data-message' => '#resultats-message',
                ],
            ]); ?>

            <div class="search-bar">

                <div class="search-segment">
                    <?= $form->field($model, 'depart')->textInput([
                        'placeholder' => 'Ville de départ',
                        'class'       => 'search-input',
                        'value'       => 'Marseille',
                    ])->label(false) ?>
                </div>

                <div class="search-segment">
                    <?= $form->field($model, 'arrivee')->textInput([
                        'placeholder' => "Ville d'arrivée",
                        'class'       => 'search-input',
                        'value'       => 'Paris',
                    ])->label(false) ?>
                </div>

                <div class="search-segment">
                    <?= $form->field($model, 'nbPlaces')->input('number', [
                        'min'         => 1,
                        'class'       => 'search-input',
                        'placeholder' => 'Passagers',
                        'value'       => '1',
                    ])->label(false) ?>
                </div>

                <div class="search-button-wrapper">
                    <button type="submit" class="btn search-btn">
                        Rechercher
                    </button>
                </div>

            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>


<p id="resultats-message"></p>

<!-- Zone résultats (HTML injecté en AJAX) -->
<div id="resultats-voyages"></div>