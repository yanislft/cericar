<?php
/**
 * Vue "Contact"
 *
 * Permet à un utilisateur d’envoyer un message via un formulaire :
 * - nom
 * - email
 * - sujet
 * - message
 *
 * @var yii\web\View $this
 * @var yii\bootstrap5\ActiveForm $form
 * @var app\models\ContactForm $model
 */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\captcha\Captcha;

$this->title = 'Contact';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">

            <!-- Titre -->
            <div class="text-center mb-4">
                <h1 class="h3 fw-bold mb-2">Contact</h1>
                <p class="text-muted mb-0">
                    Une question, un souci, une remarque ? Écrivez-nous via ce formulaire.
                </p>
            </div>

            <!-- Message de confirmation -->
            <?php if (Yii::$app->session->hasFlash('contactFormSubmitted')): ?>
                <div class="alert alert-success">
                    Merci ! Votre message a bien été envoyé.
                </div>
            <?php endif; ?>

            <!-- Carte formulaire -->
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4 p-md-5">

                    <?php $form = ActiveForm::begin(['id' => 'contact-form']); ?>

                        <!-- Champs du formulaire -->
                        <div class="row g-3">

                            <!-- Nom -->
                            <div class="col-12 col-md-6">
                                <?= $form->field($model, 'name')->textInput([
                                    'autofocus' => true,
                                    'placeholder' => 'Votre nom'
                                ]) ?>
                            </div>

                            <!-- Email -->
                            <div class="col-12 col-md-6">
                                <?= $form->field($model, 'email')->textInput([
                                    'placeholder' => 'ex: nom@exemple.com'
                                ]) ?>
                            </div>

                            <!-- Sujet -->
                            <div class="col-12">
                                <?= $form->field($model, 'subject')->textInput([
                                    'placeholder' => 'Objet de votre message'
                                ]) ?>
                            </div>

                            <!-- Message -->
                            <div class="col-12">
                                <?= $form->field($model, 'body')->textarea([
                                    'rows' => 6,
                                    'placeholder' => 'Votre message...'
                                ]) ?>
                            </div>

                            <!-- Captcha (non utilisé) -->
                            <?php if ($model->getScenario() !== $model::SCENARIO_DEFAULT): ?>
                                <div class="col-12">
                                    <?= $form->field($model, 'verifyCode')->widget(Captcha::class, [
                                        'template' =>
                                            '<div class="row g-2 align-items-center">'
                                            . '<div class="col-auto">{image}</div>'
                                            . '<div class="col">{input}</div>'
                                            . '</div>',
                                    ]) ?>
                                </div>
                            <?php endif; ?>

                        </div>

                        <!-- Bouton envoyer -->
                        <div class="d-grid mt-3">
                            <?= Html::submitButton('Envoyer', [
                                'class' => 'btn btn-success btn-lg',
                                'name' => 'contact-button'
                            ]) ?>
                        </div>

                    <?php ActiveForm::end(); ?>

                </div>
            </div>

            <div class="text-center mt-3 text-muted small">
                Nous répondons dès que possible.
            </div>

        </div>
    </div>
</div>