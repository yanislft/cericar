<?php
/**
 * Vue : inscription utilisateur
 *
 * Affiche le formulaire de création de compte (internautes).
 * Les données sont validées via SignupForm côté serveur.
 *
 * @var yii\web\View $this
 * @var app\models\SignupForm $model
 */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Inscription';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">

            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">
                        <h1 class="h3 fw-bold">Créer un compte</h1>
                        <p class="text-muted">Rejoignez la communauté CERICAR</p>
                    </div>

                    <?php $form = ActiveForm::begin(); ?>

                        <div class="row">
                            <div class="mb-3">
                                <?= $form->field($model, 'prenom', [
                                    'labelOptions' => ['class' => 'form-label fw-semibold']
                                ])->textInput([
                                    'placeholder' => 'Prénom',
                                    'class' => 'form-control'
                                ]) ?>
                            </div>

                            <div class="mb-3">
                                <?= $form->field($model, 'nom', [
                                    'labelOptions' => ['class' => 'form-label fw-semibold']
                                ])->textInput([
                                    'placeholder' => 'Nom',
                                    'class' => 'form-control'
                                ]) ?>
                            </div>
                        </div>

                        <div class="mb-3">
                            <?= $form->field($model, 'pseudo', [
                                'labelOptions' => ['class' => 'form-label fw-semibold']
                            ])->textInput([
                                'placeholder' => 'Nom d’utilisateur',
                                'class' => 'form-control'
                            ]) ?>
                        </div>

                        <div class="mb-3">
                            <?= $form->field($model, 'mail', [
                                'labelOptions' => ['class' => 'form-label fw-semibold']
                            ])->input('email', [
                                'placeholder' => 'Adresse e-mail',
                                'class' => 'form-control'
                            ]) ?>
                        </div>

                        <div class="mb-3">
                            <?= $form->field($model, 'pass', [
                                'labelOptions' => ['class' => 'form-label fw-semibold']
                            ])->passwordInput([
                                'placeholder' => 'Mot de passe',
                                'class' => 'form-control'
                            ]) ?>
                        </div>

                        <div class="mb-3">
                            <?= $form->field($model, 'photo', [
                                'labelOptions' => ['class' => 'form-label fw-semibold']
                            ])->textInput([
                                'placeholder' => 'URL de votre photo (optionnel)',
                                'class' => 'form-control'
                            ]) ?>
                        </div>

                        <div class="mb-4">
                            <?= $form->field($model, 'permis', [
                                'labelOptions' => ['class' => 'form-label fw-semibold']
                            ])->textInput([
                                'placeholder' => 'Numéro de permis (optionnel)',
                                'class' => 'form-control'
                            ]) ?>
                        </div>

                        <div class="d-grid">
                            <?= Html::submitButton('Créer mon compte', [
                                'class' => 'btn btn-success btn-lg'
                            ]) ?>
                        </div>

                        <div class="text-center mt-3">
                            <span class="text-muted">Déjà inscrit ?</span>
                            <a href="<?= \yii\helpers\Url::to(['site/login']) ?>"
                               class="fw-semibold"
                               data-ajax-nav="1">
                                Se connecter
                            </a>
                        </div>

                    <?php ActiveForm::end(); ?>

                </div>
            </div>

        </div>
    </div>
</div>