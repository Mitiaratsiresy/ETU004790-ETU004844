## Règles de gestion 
- **Affectation moto / livreur** : Un livreur peut changer de moto d'un jour à
  l'autre, mais jamais en cours de tournée (une tournée est associée à un
  seul livreur et une seule moto du début à la fin).
- **Trajet et horaires d'une tournée**: Une tournée correspond au départ d'un
  dépôt vers une zone de livraison (aller) suivi du retour au dépôt. La date
  et l'heure de fin doivent être strictement postérieures à la date et l'heure
  de début.
- **Distances et coûts** : La distance en kilomètres (aller) est connue à
  l'avance pour chaque couple (dépôt, zone). Chaque tournée enregistre la
  recette encaissée et le montant du carburant consommé, tous deux positifs
  ou nuls.
- **Pannes et disponibilité** : Une moto en panne sur une période donnée est
  indisponible sur cette période. Une panne peut avoir une date de fin
  connue ou être encore en cours (date_fin NULL). Le taux de panne mensuel
  est calculé sur une base de 25 jours travaillés par mois.
- **Salaire journalier et historique** : Le versement journalier correspond au
  total des recettes générées par la moto sur la journée. Le livreur perçoit
  un pourcentage haut si le versement est supérieur ou égal au versement
  minimum de la moto, ou un pourcentage bas s'il est inférieur. L'historique
  des versements minimums et des pourcentages est conservé avec une date
  d'application afin que les calculs passés restent inchangés après une mise
  à jour.