<?php

namespace app\models;

use yii\base\Model;

/**
 * Class ProposerVoyageForm
 *
 * Modèle de formulaire utilisé pour la proposition d’un voyage.
 * Cette classe ne correspond pas directement à une table en base,
 * mais sert à valider et transporter les données saisies par
 * l’utilisateur avant la création d’un objet Voyage.
 *
 * @package app\models
 */
class ProposerVoyageForm extends Model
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
     * @var string Heure de départ du voyage (format libre, ex: HH:MM)
     */
    public $heuredepart;

    /**
     * @var int Nombre de places disponibles
     */
    public $nbplacedispo;

    /**
     * @var float Tarif du voyage (€/km)
     */
    public $tarif;

    /**
     * @var string|null Contraintes du voyage (optionnel)
     */
    public $contraintes;

    /**
     * @var int Identifiant du type de véhicule
     */
    public $idtype;

    /**
     * @var int Identifiant de la marque du véhicule
     */
    public $idmarque;

    /**
     * Règles de validation du formulaire.
     *
     * Définit les champs obligatoires, les types attendus
     * et les contraintes numériques.
     *
     * @return array
     */
    public function rules()
    {
        return [
            [['depart', 'arrivee', 'heuredepart', 'nbplacedispo', 'tarif', 'idtype', 'idmarque'], 'required'],
            [['nbplacedispo'], 'integer', 'min' => 1],
            [['tarif'], 'number'],
            [['idtype', 'idmarque'], 'integer'],
            [['contraintes'], 'string'],
        ];
    }

    /**
     * Libellés des attributs.
     *
     * Utilisés dans les formulaires pour afficher
     * des labels lisibles par l’utilisateur.
     *
     * @return array
     */
    public function attributeLabels()
    {
        return [
            'depart' => 'Ville de départ',
            'arrivee' => 'Ville d’arrivée',
            'heuredepart' => 'Heure de départ',
            'nbplacedispo' => 'Places disponibles',
            'idtype' => 'Type de véhicule',
            'idmarque' => 'Marque',
            'tarif' => 'Tarif (€ / km)',
            'contraintes' => 'Contraintes',
        ];
    }
}