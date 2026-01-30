<?php
header('Content-Type: text/plain; charset=utf-8');

echo "--- Internaute ---";
echo "Prénom : {$user->prenom} ";
echo "Nom : {$user->nom}, "; 
echo "Pseudo : {$user->pseudo}, ";
echo "Email : {$user->mail}, ";        
echo "Permis : " . ($user->permis ?: "-") . "";
echo "Photo : " . ($user->photo ?? "—") . "";

echo "--- Voyages proposés ---";

if (empty($voyagesProposes)) 
{
    echo "Aucun voyage proposé.";
} 

else 
{
    foreach ($voyagesProposes as $v)     
    {
        $t   = $v->trajet0;        
        $mar = $v->marqueVehicule;
        $typ = $v->typeVehicule;  

        //  Trajet 
        if ($t !== null) {echo "- Trajet : {$t->depart} -> {$t->arrivee} ({$t->distance} km)";} 
        else {echo "- Trajet : [inconnu] (id trajet = {$v->trajet})";}

        //  Places / tarif 
        echo "  Places max : {$v->nbplacedispo}";
        echo "  Places réservées : {$v->getPlacesReservees()}";
        echo "  Tarif : {$v->tarif} €/km/voyageur";

        //  Véhicule 
        echo "  Véhicule : ";
        if ($typ !== null) {echo $typ->typev . " ";}
        if ($mar !== null) {echo $mar->marquev;}
        echo "";

        //  Contraintes 
        echo "  Contraintes : {$v->contraintes}";
    }
}

echo "--- Réservations ---";

if (empty($reservations)) 
{
    echo "Aucune réservation.";
} 

else 
{
    foreach ($reservations as $r) 
    {
        $v = $r->voyage0;

        //  Voyage inexistant 
        if (!$v) 
        {
            echo "- Réservation sans voyage (idvoyage = {$r->idvoyage})";
            continue; 
        }

        //  Relations voyage 
        $t = $v->trajet0 ?? null;
        $c = $v->conducteur0 ?? null;

        echo "- Voyage : ";
        if ($t) {echo "{$t->depart} -> {$t->arrivee} ({$t->distance} km)";} 
        else {echo "[trajet inconnu]";}

        echo "  Conducteur : ";
        if ($c) {echo "{$c->prenom} {$c->nom}";} 
        else {echo "[inconnu]";}

        echo "  Places réservées : {$r->nbplaceresa}";
    }
}
