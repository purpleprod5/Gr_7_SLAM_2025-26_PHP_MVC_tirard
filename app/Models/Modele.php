<?php
//acces au Modele parent pour l heritage
namespace App\Models;
use CodeIgniter\Database\Query;
use CodeIgniter\Model;

//=========================================================================================
//définition d'une classe Modele (meme nom que votre fichier Modele.php) 
//héritée de Modele et permettant d'utiliser les raccoucis et fonctions de CodeIgniter
//  Attention vos Fichiers et Classes Controleur et Modele doit commencer par une Majuscule 
//  et suivre par des minuscules
//=========================================================================================
class Modele extends Model
{

    //==========================
// Code du modele
//==========================

    //=========================================================================
// Fonction 1
//=========================================================================
    public function connexiondb($login, $password)
    {

        $bdd = db_connect();
        $requete = 'SELECT * FROM Visiteur WHERE login = ? AND mdp = ?';
        $data = $bdd->query($requete, [$login, $password]);
        $data = $data->getFirstRow("array");

        return $data;
    }

    public function gettableaux($id)
    {

        $bdd = db_connect();
        $requete = "SELECT mois, nbJustificatifs, montantValide, dateModif, idEtat FROM FicheFrais WHERE idVisiteur = ?";
        $tableaux_frais = $bdd->query($requete, [$id]);
        $tableaux_frais = $tableaux_frais->getFirstRow("array");

        return $tableaux_frais;

    }

    public function getmois($id)
    {
        $bdd = db_connect();

        $requete = 'SELECT mois, nbJustificatifs, montantValide, dateModif, idEtat FROM FicheFrais WHERE idVisiteur = ?';
        $reponse = $bdd->query($requete, $id);
        $nbrligne = $reponse->getNumRows();

        return $nbrligne;

    }

    public function getvaleurtableaux($id)
    {

        $bdd = db_connect();

        $requete = 'SELECT mois, nbJustificatifs, montantValide, dateModif, idEtat FROM FicheFrais WHERE idVisiteur = ?';
        $reponse = $bdd->query($requete, $id);
        $datafichefrais = $reponse->getResult();

        return $datafichefrais;
    }

    public function ajout_fiche_restaurant($id, $mois, $frais_restaurant)
    {
        // Connexion à la base de données
        $db = db_connect();

        // Vérification si une entrée existe déjà
        $existing = $db->table('LigneFraisForfait')
            ->where([
                'idVisiteur' => $id,
                'mois' => $mois,
                'idFraisForfait' => 'REP'
            ])
            ->get()
            ->getRowArray();

        if ($existing) {
            // Mise à jour : additionner la nouvelle quantité à l'existante
            $new_quantite = $existing['quantite'] + $frais_restaurant;
            $db->table('LigneFraisForfait')
                ->where([
                    'idVisiteur' => $id,
                    'mois' => $mois,
                    'idFraisForfait' => 'REP'
                ])
                ->update(['quantite' => $new_quantite]);

            return $db->affectedRows() > 0 ? "Mise à jour réussie" : "Échec de la mise à jour";
        } else {
            // Insertion d'une nouvelle entrée
            $data = [
                'idVisiteur' => $id,
                'mois' => $mois,
                'idFraisForfait' => 'REP',
                'quantite' => $frais_restaurant
            ];
            $db->table('LigneFraisForfait')->insert($data);

            return $db->affectedRows() > 0 ? "Insertion réussie" : "Échec de l'insertion";
        }
    }

    public function ajout_fiche_etape($id, $mois, $frais_etape)
    {
        // Connexion à la base de données
        $db = db_connect();

        // Vérification si une entrée existe déjà
        $existing = $db->table('LigneFraisForfait')
            ->where([
                'idVisiteur' => $id,
                'mois' => $mois,
                'idFraisForfait' => 'ETP'
            ])
            ->get()
            ->getRowArray();

        if ($existing) {
            // Mise à jour : additionner la nouvelle quantité à l'existante
            $new_quantite = $existing['quantite'] + $frais_etape;
            $db->table('LigneFraisForfait')
                ->where([
                    'idVisiteur' => $id,
                    'mois' => $mois,
                    'idFraisForfait' => 'ETP'
                ])
                ->update(['quantite' => $new_quantite]);

            return $db->affectedRows() > 0 ? "Mise à jour réussie" : "Échec de la mise à jour";
        } else {
            // Insertion d'une nouvelle entrée
            $data = [
                'idVisiteur' => $id,
                'mois' => $mois,
                'idFraisForfait' => 'ETP',
                'quantite' => $frais_etape
            ];
            $db->table('LigneFraisForfait')->insert($data);

            return $db->affectedRows() > 0 ? "Insertion réussie" : "Échec de l'insertion";
        }
    }

    public function ajout_fiche_kilometrique($id, $mois, $frais_kilometrique)
    {
        // Connexion à la base de données
        $db = db_connect();

        // Vérification si une entrée existe déjà
        $existing = $db->table('LigneFraisForfait')
            ->where([
                'idVisiteur' => $id,
                'mois' => $mois,
                'idFraisForfait' => 'KM'
            ])
            ->get()
            ->getRowArray();

        if ($existing) {
            // Mise à jour : additionner la nouvelle quantité à l'existante
            $new_quantite = $existing['quantite'] + $frais_kilometrique;
            $db->table('LigneFraisForfait')
                ->where([
                    'idVisiteur' => $id,
                    'mois' => $mois,
                    'idFraisForfait' => 'KM'
                ])
                ->update(['quantite' => $new_quantite]);

            return $db->affectedRows() > 0 ? "Mise à jour réussie" : "Échec de la mise à jour";
        } else {
            // Insertion d'une nouvelle entrée
            $data = [
                'idVisiteur' => $id,
                'mois' => $mois,
                'idFraisForfait' => 'KM',
                'quantite' => $frais_kilometrique
            ];
            $db->table('LigneFraisForfait')->insert($data);

            return $db->affectedRows() > 0 ? "Insertion réussie" : "Échec de l'insertion";
        }
    }

    public function ajout_fiche_nuitee($id, $mois, $frais_nuitee)
    {
        // Connexion à la base de données
        $db = db_connect();

        // Vérification si une entrée existe déjà
        $existing = $db->table('LigneFraisForfait')
            ->where([
                'idVisiteur' => $id,
                'mois' => $mois,
                'idFraisForfait' => 'NUI'
            ])
            ->get()
            ->getRowArray();

        if ($existing) {
            // Mise à jour : additionner la nouvelle quantité à l'existante
            $new_quantite = $existing['quantite'] + $frais_nuitee;
            $db->table('LigneFraisForfait')
                ->where([
                    'idVisiteur' => $id,
                    'mois' => $mois,
                    'idFraisForfait' => 'NUI'
                ])
                ->update(['quantite' => $new_quantite]);

            return $db->affectedRows() > 0 ? "Mise à jour réussie" : "Échec de la mise à jour";
        } else {
            // Insertion d'une nouvelle entrée
            $data = [
                'idVisiteur' => $id,
                'mois' => $mois,
                'idFraisForfait' => 'NUI',
                'quantite' => $frais_nuitee
            ];
            $db->table('LigneFraisForfait')->insert($data);

            return $db->affectedRows() > 0 ? "Insertion réussie" : "Échec de l'insertion";
        }
    }
    public function gettableaux_hors_frais($id)
    {
        // Connexion à la base de données
        $db = db_connect();

        // Vérification de la validité de l'ID
        if (empty($id)) {
            return [];
        }

        // Requête avec le Query Builder
        $result = $db->table('LigneFraisHorsForfait')
                     ->select('mois, libelle, date, montant')
                     ->where('idVisiteur', $id)
                     ->get()
                     ->getRowArray();

        // Retourner un tableau vide si aucune donnée n'est trouvée
        return $result ?: [];
    }

    public function getmois_hors_frais($id)
    {
        // Connexion à la base de données
        $db = db_connect();

        // Vérification de la validité de l'ID
        if (empty($id)) {
            return 0;
        }

        // Compter le nombre de lignes
        $count = $db->table('LigneFraisHorsForfait')
                    ->where('idVisiteur', $id)
                    ->countAllResults();

        return $count;
    }

    public function getvaleurtableaux_hors_frais($id)
    {
        // Connexion à la base de données
        $db = db_connect();

        // Vérification de la validité de l'ID
        if (empty($id)) {
            return [];
        }

        // Requête avec le Query Builder
        $result = $db->table('LigneFraisHorsForfait')
                     ->select('mois, libelle, date, montant')
                     ->where('idVisiteur', $id)
                     ->get()
                     ->getResultArray();

        // Retourner un tableau vide si aucune donnée n'est trouvée
        return $result ?: [];
    }
    public function getfrais_forfait($id) {

        $db = db_connect();

        if (empty($id)) {
            return [];
        }

        $result = $db->table('LigneFraisForfait')
                     ->select('mois, idFraisForfait, quantite')
                     ->where('idVisiteur', $id)
                     ->get()
                     ->getResultArray();

        // Retourner un tableau vide si aucune donnée n'est trouvée
        return $result ?: [];
    }
    public function getprix_forfait($id) {
        $db = db_connect();
        if (empty($id)) {
            return [];
        }

        $result = $db->table('FraisForfait')
                     ->select('id, libelle, montant')
                     ->get()
                     ->getResultArray();

        return $result ?: [];
    }
    public function getFraisByUser($id)
    {
        // Connexion à la base de données
        $db = db_connect();

        // Vérification de la validité de l'ID
        if (empty($id)) {
            return [];
        }

        // Requête avec le Query Builder
        $result = $db->table('LigneFraisHorsForfait')
                    ->select('id, mois, libelle, date, montant')
                    ->where('idVisiteur', $id)
                    ->get()
                    ->getResultArray();

        // Retourner un tableau vide si aucune donnée n'est trouvée
        return $result ?: [];
    }

    public function insertFrais($id)
    {
        // Connexion à la base de données
        $db = db_connect();

        // Insertion d'une nouvelle entrée
        $db->table('LigneFraisHorsForfait')
            ->insert( )
            ->where('idVisiteur', $id)
            ->get( )
            ->getResultArray( );

        return $db->affectedRows() > 0 ? "Insertion réussie" : "Échec de l'insertion";
    }

    public function updateFrais($id)
    {
        // Connexion à la base de données
        $db = db_connect();

        // Mise à jour de l'entrée existante
        $db->table('LigneFraisHorsForfait')
            ->where('id', $id)
            ->update( )
            ->where('idVisiteur', $id)
            ->get()
            ->getResultArray();

        return $db->affectedRows() > 0 ? "Mise à jour réussie" : "Échec de la mise à jour";
    }
}


?>