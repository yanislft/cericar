<?php
namespace app\models;

use yii\db\ActiveRecord;

/**
 * Classe Voyage
 *
 * Modèle ActiveRecord représentant un voyage proposé par un internaute.
 * Un voyage est associé à :
 * - un trajet
 * - un conducteur
 * - un type et une marque de véhicule
 * - plusieurs réservations
 *
 * Cette classe contient également des méthodes utilitaires permettant
 * de calculer le nombre de places réservées, disponibles et le prix du voyage.
 */
class Voyage extends ActiveRecord
{
    /**
     * Retourne le nom de la table associée au modèle.
     *
     * @return string Nom de la table en base de données
     */
    public static function tableName() {return 'fredouil.voyage';}
        
    /**
     * Retourne le trajet effectuer par le voyage
     *
     * Relation OneToOne vers la table Trajet.
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTrajet0() {return $this->hasOne(Trajet::class, ['id' => 'trajet']);}

    /**
     * Retourne le conducteur qui effectue le voyage
     *
     * Relation OneToOne vers la table Internaute.
     *
     * @return \yii\db\ActiveQuery
     */
    public function getConducteur0() {return $this->hasOne(Internaute::class, ['id' => 'conducteur']);}

    /**
     * Retourne toutes les réservations faites pour le voyage
     *
     * Relation OneToMany vers la table Reservation.
     *
     * @return \yii\db\ActiveQuery
     */
    public function getReservations() {return $this->hasMany(Reservation::class, ['voyage' => 'id']);}

    /**
     * Retourne le type du véhicule utilisé pour le voyage
     *
     * Relation OneToOne vers la table TypeVehicule.
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTypeVehicule() {return $this->hasOne(TypeVehicule::class, ['id' => 'idtypev']);}

    /**
     * Retourne la marque du véhicule utilisé pour le voyage
     *
     * Relation OneToOne vers la table MarqueVehicule.
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMarqueVehicule() {return $this->hasOne(MarqueVehicule::class, ['id' => 'idmarquev']);}

    /**
     * Retourne tous les voyages qui font le trajet recherché
     *
     * @param int $trajetId Identifiant du trajet
     * @return Voyage[] Liste des voyages correspondant au trajet
     */
    public static function getVoyageByTrajetId($trajetId): array
    {
        return self::find()->where(['trajet' => $trajetId])->all();
    }

    /**
     * Retourne le nombre de places réservées pour le trajet
     *
     * Calcule la somme des places réservées via les réservations associées.
     *
     * @return int Nombre de places réservées
     */
    public function getPlacesReservees(): int
    {
        return (int)($this->getReservations()->sum('nbplaceresa') ?? 0);
    }

    /**
     * Retourne le nombre de places disponibles pour le trajet
     *
     * Calcul : places disponibles = places totales - places réservées.
     * Le résultat est toujours positif ou nul.
     *
     * @return int Nombre de places encore disponibles
     */
    public function getPlacesDisponibles(): int
    {
        return max(0, (int)$this->nbplacedispo - $this->getPlacesReservees());
    }

    /**
     * Retourne le prix total du voyage
     *
     * Calculé à partir du tarif au kilomètre et de la distance du trajet.
     *
     * @return float Prix du voyage
     */
    public function getPrixVoyage()
    {
        return (double)$this->tarif * $this->trajet0->distance;
    }
}
?>