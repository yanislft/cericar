<?php
namespace app\models;

use yii\base\Model;

/**
 * Class RechercheVoyageForm
 *
 * Modèle de formulaire utilisé pour la recherche de voyages.
 * Il permet de valider les critères saisis par l’utilisateur
 * avant l’exécution de la recherche côté contrôleur.
 *
 * Ce modèle ne correspond pas à une table en base de données.
 *
 * @package app\models
 */
class RechercheVoyageForm extends Model
{
    /**
     * @var string Ville de départ
     */
    public $depart;

    /**
     * @var string Ville d’arrivée
     */
    public $arrivee;

    /**
     * @var int Nombre de places souhaité
     */
    public $nbPlaces;

    /**
     * Règles de validation du formulaire de recherche.
     *
     * - Les villes de départ et d’arrivée sont obligatoires
     * - Leur longueur est limitée
     * - Le nombre de places doit être un entier positif
     *
     * @return array
     */
    public function rules()
    {
        return [
            [['depart', 'arrivee'], 'required'],
            [['depart', 'arrivee'], 'string', 'max' => 50],
            ['nbPlaces', 'integer', 'min' => 1],
        ];
    }

    /**
     * Libellés des attributs.
     *
     * Utilisés pour l’affichage des labels dans les formulaires.
     *
     * @return array
     */
    public function attributeLabels()
    {
        return [
            'depart'   => 'Ville de départ',
            'arrivee'  => "Ville d’arrivée",
            'nbPlaces' => 'Nombre de places souhaité',
        ];
    }
}