<?php
namespace app\models;

use yii\db\ActiveRecord;

/**
 * Class Reservation
 *
 * Modèle ActiveRecord représentant une réservation de voyage.
 * Une réservation relie :
 *  - un internaute (voyageur)
 *  - un voyage
 *  - un nombre de places réservées
 *
 * Cette classe est directement liée à la table `fredouil.reservation`.
 *
 * @package app\models
 */
class Reservation extends ActiveRecord
{
    /**
     * Nom de la table associée au modèle.
     *
     * @return string
     */
    public static function tableName()
    {
        return 'fredouil.reservation';
    }
        
    /**
     * Retourne le voyage pour lequel la réservation a été faite.
     *
     * Relation : reservation → voyage (Many-to-One)
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVoyage0()
    {
        return $this->hasOne(Voyage::class, ['id' => 'voyage']);
    }

    /**
     * Retourne l'internaute qui a effectué la réservation.
     *
     * Relation : reservation → internaute (Many-to-One)
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInternaute()
    {
        return $this->hasOne(Internaute::class, ['id' => 'voyageur']);
    }

    /**
     * Retourne toutes les réservations associées à un voyage donné.
     *
     * Méthode utilitaire utilisée pour récupérer les réservations
     * liées à un identifiant de voyage.
     *
     * @param int $voyageId Identifiant du voyage
     * @return Reservation[] Liste des réservations
     */
    public static function getReservationByVoyageId(int $voyageId): array
    {
        return self::find()->where(['voyage' => $voyageId])->all;
    }
}