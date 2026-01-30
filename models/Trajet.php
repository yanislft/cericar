<?php
namespace app\models;

use yii\db\ActiveRecord;

/**
 * Class Trajet
 *
 * Modèle ActiveRecord représentant un trajet entre deux villes.
 * Cette classe est directement liée à la table `fredouil.trajet`.
 *
 * Un trajet correspond à :
 *  - une ville de départ
 *  - une ville d'arrivée
 *
 * Il peut être associé à plusieurs voyages proposés par différents conducteurs.
 *
 * @package app\models
 */
class Trajet extends ActiveRecord
{
    /**
     * Nom de la table associée au modèle.
     *
     * @return string
     */
    public static function tableName()
    {
        return 'fredouil.trajet';
    }
        
    //Retourne tous les voyages qui effectuent ce trajet

    /**
     * Relation ActiveRecord : voyages associés à ce trajet.
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVoyages()
    {
        return $this->hasMany(Voyage::class, ['trajet' => 'id']);
    }

    //Retourne un trajet que l'on recherche par sa ville de départ et d'arrivée 

    /**
     * Recherche un trajet à partir d'une ville de départ et d'une ville d'arrivée.
     *
     * @param string $villeDepart  Ville de départ
     * @param string $villeArrivee Ville d'arrivée
     *
     * @return self|null Le trajet correspondant ou null s'il n'existe pas
     */
    public static function getTrajetByCity(string $villeDepart, string $villeArrivee): ?self
    {
        return self::find()
            ->where([
                'depart'  => $villeDepart,
                'arrivee' => $villeArrivee,
            ])
            ->one();
    }
}
?>