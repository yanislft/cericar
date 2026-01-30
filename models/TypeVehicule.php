<?php
namespace app\models;

use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

/**
 * Class TypeVehicule
 *
 * Modèle ActiveRecord représentant un type de véhicule.
 * Cette classe est liée à la table `fredouil.typevehicule`.
 *
 * Un type de véhicule peut être par exemple :
 *  - Voiture
 *  - Moto
 *  - Utilitaire
 *
 * Chaque type de véhicule peut être associé à plusieurs voyages.
 *
 * @package app\models
 */
class TypeVehicule extends ActiveRecord
{
    /**
     * Nom de la table associée au modèle.
     *
     * @return string
     */
    public static function tableName()
    {
        return 'fredouil.typevehicule';
    }
        
    //Retourne tous les voyages qui seront effectués par ce type de véhicule

    /**
     * Relation ActiveRecord : voyages associés à ce type de véhicule.
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVoyages()
    {
        return $this->hasMany(Voyage::class, ['idtypev' => 'id']);
    }

    /**
     * Retourne la liste des types de véhicules sous forme de tableau clé/valeur.
     * Utilisé principalement pour les listes déroulantes (DropDownList).
     *
     * Format retourné :
     *  [
     *      id => nom_du_type
     *  ]
     *
     * @return array
     */
    public static function getNomTypes()
    {
        return ArrayHelper::map(
            self::find()->orderBy(['typev' => SORT_ASC])->all(),
            'id',
            'typev'
        );
    }
}
?>