<?php
/**
 * Vue Proposer un voyage
 *
 * Formulaire permettant à un utilisateur connecté (avec permis valide)
 * de proposer un nouveau voyage (trajet, véhicule, places, tarif).
 *
 * @var yii\web\View $this
 * @var app\models\ProposerVoyageForm $model
 */

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use app\models\TypeVehicule;
use app\models\MarqueVehicule;

// Listes pour les dropdowns véhicule
$types   = TypeVehicule::getNomTypes();
$marques = MarqueVehicule::getNomMarques();

$this->title = "Proposer un voyage";
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h1 class="h4 fw-bold mb-1">Proposer un voyage</h1>
                    <p class="text-muted mb-0">
                        Renseigne ton trajet, ton véhicule et le tarif.
                    </p>
                </div>

                <div class="card-body p-4">

                    <?php $form = ActiveForm::begin([
                        'options' => [
                            'class' => 'needs-validation',
                            'data-ajax'    => 'true',
                            'data-target'  => '#resultats-voyages',
                            'data-message' => '#resultats-message',
                        ],
                        'fieldConfig' => [
                            'options' => ['class' => 'mb-3'],
                            'labelOptions' => ['class' => 'form-label fw-semibold'],
                            'inputOptions' => ['class' => 'form-control'],
                            'errorOptions' => ['class' => 'invalid-feedback d-block'],
                            'hintOptions' => ['class' => 'form-text text-muted'],
                        ],
                    ]); ?>

                    <!-- SECTION : Trajet -->
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h2 class="h6 fw-bold mb-0">Trajet</h2>
                        <span class="badge bg-light text-dark border">Obligatoire</span>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <?= $form->field($model, 'depart')
                                ->textInput([
                                    'placeholder' => 'Ex: Marseille'
                                ]) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($model, 'arrivee')
                                ->textInput([
                                    'placeholder' => 'Ex: Nice'
                                ]) ?>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- SECTION : Détails du voyage -->
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h2 class="h6 fw-bold mb-0">Détails</h2>
                        <span class="badge bg-light text-dark border">Obligatoire</span>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <?= $form->field($model, 'heuredepart')
                                ->textInput([
                                    'placeholder' => 'Ex: 14:30'
                                ]) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($model, 'nbplacedispo')
                                ->input('number', [
                                    'min' => 1,
                                    'max' => 8,
                                    'placeholder' => '1 à 8'
                                ]) ?>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- SECTION : Véhicule -->
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h2 class="h6 fw-bold mb-0">Véhicule</h2>
                        <span class="badge bg-light text-dark border">Obligatoire</span>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <?= $form->field($model, 'idtype', [
                                    'inputOptions' => ['class' => 'form-select']
                                ])
                                ->dropDownList($types, [
                                    'prompt' => 'Choisir un type'
                                ]) ?>
                        </div>

                        <div class="col-md-6">
                            <?= $form->field($model, 'idmarque', [
                                    'inputOptions' => ['class' => 'form-select']
                                ])
                                ->dropDownList($marques, [
                                    'prompt' => 'Choisir une marque'
                                ]) ?>
                        </div>
                    </div>

                    <!-- Tarif et contraintes -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tarif</label>
                            <div class="input-group">
                                <?= Html::activeInput('number', $model, 'tarif', [
                                    'class' => 'form-control',
                                    'step' => '0.01',
                                    'min' => 0,
                                    'placeholder' => 'Ex: 0.20'
                                ]) ?>
                                <span class="input-group-text">€/km</span>
                            </div>
                            <?= Html::error($model, 'tarif', [
                                'class' => 'invalid-feedback d-block'
                            ]) ?>
                            <div class="form-text text-muted">
                                Prix par kilomètre (ex : 0.20).
                            </div>
                        </div>

                        <div class="col-md-6">
                            <?= $form->field($model, 'contraintes')
                                ->textInput([
                                    'placeholder' => 'Animaux, non-fumeur… (optionnel)'
                                ])
                                ->hint('Optionnel') ?>
                        </div>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>

                <!-- Bouton de soumission -->
                <div class="card-footer bg-white border-0 p-4 pt-0">
                    <div class="d-grid">
                        <?= Html::submitButton('Proposer', [
                            'class' => 'btn btn-success btn-lg',
                            'form'  => $form->id ?? null,
                        ]) ?>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>