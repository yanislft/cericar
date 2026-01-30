<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * Class SignupForm
 *
 * Modèle de formulaire utilisé pour l'inscription d'un nouvel internaute.
 * Cette classe :
 *  - valide les données saisies par l'utilisateur
 *  - vérifie l'unicité du pseudo
 *  - crée un nouvel enregistrement dans la table `internaute`
 *
 * Elle n'est pas liée directement à une table SQL (ce n’est pas un ActiveRecord),
 * mais sert d'intermédiaire entre la vue d'inscription et le modèle Internaute.
 *
 * @package app\models
 */
class SignupForm extends Model
{
    /** @var string Pseudo choisi par l'utilisateur */
    public $pseudo;

    /** @var string Mot de passe en clair (sera hashé avant sauvegarde) */
    public $pass;

    /** @var string Nom de l'utilisateur */
    public $nom;

    /** @var string Prénom de l'utilisateur */
    public $prenom;

    /** @var string Adresse email */
    public $mail;

    /** @var string|null URL de la photo de profil (optionnelle) */
    public $photo;

    /** @var string|null Numéro de permis (optionnel) */
    public $permis;

    /**
     * Règles de validation du formulaire d'inscription.
     *
     * @return array
     */
    public function rules()
    {
        return [
            [['pseudo', 'pass', 'nom', 'prenom', 'mail'], 'required'],
            ['mail', 'email'],
            ['pseudo', 'string', 'min' => 3, 'max' => 50],
            ['pass', 'string', 'min' => 4],

            ['photo', 'string', 'max' => 255],
            ['permis', 'string', 'max' => 50],

            // pseudo unique
            ['pseudo', 'validatePseudoUnique'],
        ];
    }

    /**
     * Vérifie que le pseudo n'est pas déjà utilisé.
     *
     * Cette méthode est appelée automatiquement par Yii
     * lors de la validation du formulaire.
     *
     * @param string $pseudo Nom de l'attribut à valider
     * @return void
     */
    public function validatePseudoUnique($pseudo)
    {
        if (Internaute::find()->where(['pseudo' => $this->pseudo])->exists()) {
            $this->addError($pseudo, 'Ce pseudo est déjà utilisé.');
        }
    }

    /**
     * Crée un nouvel internaute à partir des données du formulaire.
     *
     * - Valide le formulaire
     * - Hash le mot de passe
     * - Initialise les champs optionnels si absents
     * - Sauvegarde l'internaute en base
     *
     * @return Internaute|null L'internaute créé ou null en cas d'erreur
     */
    public function signup()
    {
        if (!$this->validate()) {
            return null;
        }

        $user = new Internaute();
        $user->pseudo = $this->pseudo;

        // Hash simple du mot de passe
        $user->pass = sha1($this->pass);

        $user->nom = $this->nom;
        $user->prenom = $this->prenom;
        $user->mail = $this->mail;

        // Champs optionnels
        $user->photo  = $this->photo ?: '0';
        $user->permis = $this->permis ?: '0';

        return $user->save(false) ? $user : null;
    }
}