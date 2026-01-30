<?php

namespace app\controllers;

use Yii;

use yii\filters\AccessControl;

use yii\web\Controller;
use yii\web\Response;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\web\BadRequestHttpException;

use yii\filters\VerbFilter;

use app\models\LoginForm;
use app\models\ContactForm;
use app\models\Internaute;
use app\models\Voyage;
use app\models\Reservation;
use app\models\Trajet;
use app\models\TypeVehicule;
use app\models\MarqueVehicule;
use app\models\RechercheVoyageForm;
use app\models\SignUpForm;
use app\models\User;
use app\models\ProposerVoyageForm;

/**
 * Class SiteController
 *
 * Contrôleur principal du site.
 * Gère l'affichage des pages (index, about, contact, mentions légales),
 * l'authentification (login/logout/signup) et les fonctionnalités métier
 * liées aux voyages (recherche, réservation, proposition) ainsi que le profil.
 *
 * @package app\controllers
 */
class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'profil'],
                'rules' => [
                    [
                        'actions' => ['logout','profil'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                    'reserver-voyage' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * Login action.
     *
     * Affiche le formulaire de connexion et tente de connecter l'utilisateur.
     * Si l'utilisateur est déjà connecté, redirige vers l'accueil.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * Déconnecte l'utilisateur courant puis redirige vers l'accueil.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * Affiche le formulaire de contact et envoie un mail si le formulaire est valide.
     *
     * @return Response|string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }

    /**
     * Displays Mentions légales page.
     *
     * @return string
     */
    public function actionLegals()
    {
        return $this->render('legals');
    }

    /**
     * Cherche un internaute par son pseudo.
     *
     * Affiche une page de test avec les informations de l'internaute, ses voyages proposés
     * et ses réservations.
     *
     * @param string $pseudo Pseudo recherché (valeur par défaut "Loup")
     * @return string Vue rendue (test-internaute)
     */
    public function actionTestInternaute($pseudo = 'Loup')
    {
        $user = Internaute::getInternauteByPseudo($pseudo);

        //Renvoie des informations nulles + un message d'erreur si l'internaute n'est pas trouvé
        if ($user === null) 
        {
            return $this->render('test-internaute', [
                'message'          => "Internaute inconnu : $pseudo",
                'user'             => null,
                'voyagesProposes'  => [],
                'reservations'     => [],
            ]);
        }

        //Renvoie l'internaute et les informations correspondantes s'il existe

        $voyagesProposes = $user->voyagesProposes;
        $reservations    = $user->reservations;

        return $this->render('test-internaute', [
            'message'          => null,
            'user'             => $user,
            'voyagesProposes'  => $voyagesProposes,
            'reservations'     => $reservations,
        ]);
    }

    /**
     * Recherche les voyages à partir d'une requête
     *
     * Gère à la fois l'affichage initial de la page (GET) et la soumission du formulaire (POST).
     * - En POST : recherche un trajet puis récupère les voyages associés et filtre selon le nb de places.
     * - En AJAX (POST) : renvoie une réponse JSON contenant le HTML partiel des résultats.
     *
     * @return string|array
     * - string : rendu de la vue "recherche-voyage" (navigation classique)
     * - array  : JSON (status/message/html) si requête AJAX
     */
    public function actionRechercheVoyage()
    {
        $form = new RechercheVoyageForm();
        $req  = Yii::$app->request;

        $trajet   = null;
        $voyages  = [];
        $resultat = [];
        $message  = null;
        $status   = null;

        // Traitement du formulaire
        if ($form->load($req->post()) && $form->validate()) 
        {
            // Recherche du voyage 
            $trajet = Trajet::getTrajetByCity($form->depart, $form->arrivee);

            if ($trajet == null) 
            {
                $message = "Aucun trajet trouvé entre {$form->depart} et {$form->arrivee}.";
                $status  = 'warning';
            } 
            
            else 
            {
                $voyages = Voyage::getVoyageByTrajetId($trajet->id);

                // Vérifier la compatibilité avec le bombre de place 
                foreach ($voyages as $v) 
                {
                    if ($v->nbplacedispo >= $form->nbPlaces) { $resultat[] = $v; }
                }

                if (empty($voyages)) 
                {
                    $message = "Aucun voyage ne contient suffisamment de places.";
                    $status  = 'warning';
                } 
                
                else 
                {
                    $message = count($voyages) . " voyage(s) trouvé(s).";
                    $status  = 'success';
                }
            }

        } 
        
        else if ($req->isPost) 
        {
            $message = "Le formulaire contient des erreurs.";
            $status  = 'danger';
        }

        // Partie Ajax
        if ($req->isAjax && $req->isPost) 
        {
            Yii::$app->response->format = Response::FORMAT_JSON;

            $htmlResult = $this->renderPartial('resultats-voyages', [
                'voyages'  => $resultat ?? [],
                'trajet'   => $trajet ?? null,
                'message'  => $message ?? null,
                'nbPlaces' => $form->nbPlaces ?? null,
            ]);

            return [
                'status'  => $status,
                'message' => $message,
                'html'    => $htmlResult,
            ];
        }

        return $this->render('recherche-voyage', [
            'model'   => $form,
            'voyages' => $voyages,
            'trajet'  => $trajet,
            'message' => $message,
        ]);
    }

    /**
     * Inscription d'un nouvel utilisateur.
     *
     * Charge le formulaire d'inscription, crée l'utilisateur via SignUpForm::signup(),
     * connecte automatiquement l'utilisateur si création réussie puis redirige.
     *
     * @return Response|string
     * - Response : redirection vers recherche-voyage si inscription réussie
     * - string   : rendu de la vue signup sinon
     */
    public function actionSignup()
    {
        $model = new SignUpForm();

        if ($model->load(Yii::$app->request->post())) 
        {
            $user = $model->signup();

            if ($user) 
            {
                Yii::$app->user->login(User::findByUsername($user->pseudo));
                return $this->redirect(['site/recherche-voyage']);
            }
        }

        return $this->render('signup', [
            'model' => $model,
        ]);
    }

    /**
     * Réservation d'un voyage.
     *
     * Crée une réservation pour l'utilisateur connecté, après vérifications :
     * - utilisateur connecté
     * - voyage valide et existant
     * - nombre de places demandé valide
     * - places disponibles suffisantes
     *
     * En AJAX : renvoie un JSON (status/message/html éventuellement).
     * En classique : pose un flash et redirige (profil ou recherche).
     *
     * @return Response|array
     * - array    : réponse JSON si requête AJAX
     * - Response : redirection si navigation classique
     */
    public function actionReserverVoyage()
    {
        $req = Yii::$app->request;

        // Vérifie que l'utilisateur est connecté 
        if (Yii::$app->user->isGuest) 
        {
            if ($req->isAjax) 
            {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'status'  => 'error',
                    'message' => 'Vous devez être connecté.',
                    'html'    => ''
                ];
            }

            return $this->redirect(['site/login']);
        }

        // Vérifie que le voyage existe bien dans le formulaire
        $id = (int)$req->post('id');

        if ($id <= 0) 
        {
            if ($req->isAjax) 
            {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'status'  => 'error',
                    'message' => "Voyage invalide.",
                    'html'    => ''
                ];
            }
        }

        // Récupération du voyage
        $voyage = Voyage::findOne($id);

        if (!$voyage) 
        {
            if ($req->isAjax) 
            {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'status'  => 'error',
                    'message' => "Voyage introuvable.",
                    'html'    => ''
                ];
            }
        }

        // Véfication nombre de places formulaire
        $nbPlaces = (int)$req->post('nbPlaces', 1);

        if ($nbPlaces < 1)
        {
            if ($req->isAjax) 
            {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'status'  => 'error',
                    'message' => "Voyage introuvable.",
                    'html'    => ''
                ];
            }
        }

        // Vérification disponibilité des places
        if ($voyage->getPlacesDisponibles() < $nbPlaces) 
        {
            $msg = "Pas assez de places disponibles ($voyage->getPlacesDisponibles() restantes).";

            if ($req->isAjax) 
            {
                Yii::$app->response->format = Response::FORMAT_JSON;

                $html = $this->renderPartial('resultats-voyages', [
                    'voyages'  => Voyage::getVoyageByTrajetId($voyage->trajet),
                    'trajet'   => $voyage->trajet0 ?? null,
                    'message'  => $msg,
                    'nbPlaces' => $nbPlaces,
                ]);

                return [
                    'status'  => 'warning',
                    'message' => $msg,
                    'html'    => $html,
                    'redirect'=> null
                ];
            }

            // Si pas ajax
            Yii::$app->session->setFlash('error', $msg);
            return $this->redirect(['site/recherche-voyage']);
        }

        // Création réservation
        $reservation = new Reservation();
        $reservation->voyage      = $voyage->id;
        $reservation->voyageur    = Yii::$app->user->id;
        $reservation->nbplaceresa = $nbPlaces;

        if ($reservation->save()) 
        {
            $msg = "Réservation efectuée avec succès ! ($nbPlaces place(s)).";
            $status = 'success';
        } 
        
        else 
        {
            $msg = "Erreur lors de la réservation.";
            $status = 'error';
            $redirectUrl = null;
        }

        // Réponse AJAX
        if ($req->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            return [
                'status'   => $status,
                'message'  => $msg,
            ];
        }

        // Réponse classique (non AJAX)
        Yii::$app->session->setFlash($status, $msg);

        if ($status == 'success') 
        {
            return $this->redirect(['site/profil']);
        }

        return $this->redirect(['site/recherche-voyage']);
    }

    /**
     * Page profil utilisateur.
     *
     * Accessible uniquement si l'utilisateur est connecté.
     * Récupère l'identité Yii, puis l'Internaute correspondant et ses relations :
     * - voyagesProposes
     * - reservations
     *
     * @return Response|string
     * - Response : redirection vers login si non connecté
     * - string   : rendu de la vue profil sinon
     */
    public function actionProfil()
    {
        if (Yii::$app->user->isGuest) 
        {
            return $this->redirect(['site/login']);
        }

        //Récupère l'objet IdentityInterface 
        $identity = Yii::$app->user->identity;

        $user = Internaute::findOne($identity->id);

        if ($user == null && isset($identity->pseudo)) 
        {
            $user = Internaute::find()->where(['pseudo' => $identity->pseudo])->one();
        }

        if ($user === null) {return;}

        $voyagesProposes = $user->voyagesProposes ?? [];
        $reservations    = $user->reservations ?? [];

        return $this->render('profil', [
            'user' => $user,
            'voyagesProposes' => $voyagesProposes,
            'reservations' => $reservations,
        ]);
    }

    /**
     * Proposition d'un nouveau voyage.
     *
     * Accessible uniquement aux utilisateurs connectés.
     * Charge et valide ProposerVoyageForm, récupère le trajet correspondant,
     * crée un nouvel enregistrement Voyage et renvoie :
     * - en AJAX : JSON (status/message)
     * - en classique : redirection (profil ou proposer-voyage)
     *
     * @return Response|string|array
     * - string : rendu de la vue proposer-voyage (GET / formulaire)
     * - array  : JSON (status/message) si requête AJAX
     * - Response : redirection si navigation classique
     */
    public function actionProposerVoyage()
    {
        $req = Yii::$app->request;

        if (Yii::$app->user->isGuest) 
        {
            if ($req->isAjax) 
            {
                Yii::$app->response->format = Response::FORMAT_JSON;

                return [
                    'status'   => 'error',
                    'message'  => 'Vous devez être connecté.',
                    'redirect' => null,
                ];
            }

            return $this->redirect(['site/login']);
        }

        $model = new \app\models\ProposerVoyageForm();

        if ($model->load($req->post()) && $model->validate()) {

            // Récupère le trajet
            $trajet = Trajet::getTrajetByCity($model->depart, $model->arrivee);
            
            if (!$trajet) 
            {
                $msg = 'Trajet introuvable.';
                $status = 'error';

                if ($req->isAjax) 
                {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return [
                        'status'   => $status,
                        'message'  => $msg,
                    ];
                }

                return $this->redirect(['site/proposer-voyage']);
            }

            // Création du voyage
            $voyage = new \app\models\Voyage();
            $voyage->conducteur    = Yii::$app->user->id;
            $voyage->trajet        = $trajet->id;
            $voyage->idtypev       = $model->idtype;
            $voyage->idmarquev     = $model->idmarque;
            $voyage->tarif         = $model->tarif;
            $voyage->nbplacedispo  = $model->nbplacedispo;
            $voyage->heuredepart   = $model->heuredepart;
            $voyage->contraintes   = $model->contraintes ?? null;

            if ($voyage->save()) 
            {
                $msg = 'Voyage publié avec succès !';
                $status = 'success';
            }
            
            else 
            {
                $msg = "Erreur lors de l’enregistrement.";
                $status = 'error';
            }

            // Réponse AJAX
            if ($req->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'status'   => $status,
                    'message'  => $msg,
                ];
            }

            if ($status == 'success') 
            {
                return $this->redirect(['site/profil']);
            }

            return $this->redirect(['site/proposer-voyage']);
        }

        return $this->render('proposer-voyage', [
            'model' => $model,
        ]);
    }
}