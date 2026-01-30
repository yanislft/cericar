<?php
namespace app\models;

use yii\db\ActiveRecord;

/**
 * Class Internaute
 *
 * Représente un internaute (utilisateur métier) de l’application.
 * Cette classe est liée à la table `fredouil.internaute` et permet
 * d’accéder aux réservations effectuées et aux voyages proposés
 * par l’utilisateur.
 *
 * @package app\models
 */
class Internaute extends ActiveRecord
{
    /**
     * Nom de la table associée au modèle.
     *
     * @return string
     */
    public static function tableName()
    {
        return 'fredouil.internaute';
    }

    /**
     * Retourne les réservations faites par un internaute.
     *
     * Relation 1-N entre Internaute et Reservation.
     * Un internaute peut effectuer plusieurs réservations.
     *
     * @return \yii\db\ActiveQuery
     */
    public function getReservations()
    {
        return $this->hasMany(Reservation::class, ['voyageur' => 'id']);
    }

    /**
     * Retourne les voyages proposés par un internaute.
     *
     * Relation 1-N entre Internaute et Voyage.
     * Un internaute peut proposer plusieurs voyages.
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVoyagesProposes()
    {
        return $this->hasMany(Voyage::class, ['conducteur' => 'id']);
    }

    /**
     * Retourne un internaute trouvé par son pseudo.
     *
     * Méthode utilitaire permettant de rechercher un internaute
     * à partir de son pseudo.
     *
     * @param string $pseudo Pseudo de l'internaute recherché
     * @return self|null L'internaute trouvé ou null s'il n'existe pas
     */
    public static function getInternauteByPseudo(string $pseudo): ?self
    {
        return self::find()->where(['pseudo' => $pseudo])->one();
    }
}
?>