<?php
namespace app\models;

use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

/**
 * Class MarqueVehicule
 *
 * Représente une marque de véhicule (ex: Peugeot, Renault, etc.).
 * Cette classe est liée à la table `fredouil.marquevehicule` et
 * permet d’accéder aux voyages associés à une marque ainsi qu’à
 * une liste formatée pour les formulaires.
 *
 * @package app\models
 */
class MarqueVehicule extends ActiveRecord
{
    /**
     * Nom de la table associée au modèle.
     *
     * @return string
     */
    public static function tableName()
    {
        return 'fredouil.marquevehicule';
    }
    
    /**
     * Retourne tous les voyages qui seront effectués par cette marque de véhicule.
     *
     * Relation 1-N entre MarqueVehicule et Voyage.
     * Une marque peut être associée à plusieurs voyages.
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVoyages()
    {
        return $this->hasMany(Voyage::class, ['idmarquev' => 'id']);
    }

    /**
     * Retourne la liste des marques de véhicules.
     *
     * Méthode utilitaire utilisée principalement dans les formulaires
     * (dropDownList) pour afficher les marques par ordre alphabétique.
     *
     * Format retourné :
     *  [
     *      id => marquev,
     *      ...
     *  ]
     *
     * @return array Liste des marques indexées par leur identifiant
     */
    public static function getNomMarques()
    {
        return ArrayHelper::map(
            self::find()->orderBy(['marquev' => SORT_ASC])->all(),
            'id',
            'marquev'
        );
    }
}
?>