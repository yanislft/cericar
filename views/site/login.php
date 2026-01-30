<?php
/**
 * Vue Connexion
 *
 * Page permettant à un utilisateur de se connecter à l'application CERICAR
 * via son pseudo et son mot de passe.
 *
 * @var yii\web\View $this
 * @var app\models\LoginForm $model
 */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Connexion';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-7 col-lg-5">

            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">
                        <h1 class="h3 fw-bold mb-2">Connexion</h1>
                        <p class="text-muted mb-0">
                            Connecte-toi pour accéder à ton espace.
                        </p>
                    </div>

                    <!-- Formulaire de connexion -->
                    <?php $form = ActiveForm::begin([
                        'id' => 'login-form',
                        'options' => ['class' => 'needs-validation'],
                    ]); ?>

                        <div class="mb-3">
                            <?= $form->field($model, 'pseudo', [
                                'template' => "{label}\n{input}\n{error}",
                                'labelOptions' => ['class' => 'form-label fw-semibold'],
                                'errorOptions' => ['class' => 'invalid-feedback d-block'],
                            ])->textInput([
                                'autofocus' => true,
                                'placeholder' => 'Votre pseudo',
                                'class' => 'form-control form-control-lg',
                            ]) ?>
                        </div>

                        <div class="mb-3">
                            <?= $form->field($model, 'password', [
                                'template' => "{label}\n{input}\n{error}",
                                'labelOptions' => ['class' => 'form-label fw-semibold'],
                                'errorOptions' => ['class' => 'invalid-feedback d-block'],
                            ])->passwordInput([
                                'placeholder' => 'Votre mot de passe',
                                'class' => 'form-control form-control-lg',
                            ]) ?>
                        </div>

                        <div class="d-grid mt-4">
                            <?= Html::submitButton('Se connecter', [
                                'class' => 'btn btn-success btn-lg fw-semibold',
                                'name' => 'login-button'
                            ]) ?>
                        </div>

                        <!-- Lien vers inscription -->
                        <div class="text-center mt-3">
                            <span class="text-muted">Pas encore de compte ?</span>
                            <a class="text-decoration-none fw-semibold"
                               href="<?= \yii\helpers\Url::to(['site/signup']) ?>"
                               data-ajax-nav="1">
                                Inscription
                            </a>
                        </div>

                    <?php ActiveForm::end(); ?>

                </div>
            </div>

        </div>
    </div>
</div>