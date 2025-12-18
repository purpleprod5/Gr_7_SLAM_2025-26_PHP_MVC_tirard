<?php
//acces au controller parent pour l heritage
namespace App\Controllers;
use CodeIgniter\Controller;

require_once(APPPATH . "/Config/App.php");
require_once(APPPATH . "/Models/Modele.php");

//=========================================================================================
//définition d'une classe Controleur (meme nom que votre fichier Controleur.php) 
//héritée de Controller et permettant d'utiliser les raccoucis et fonctions de CodeIgniter
//  Attention vos Fichiers et Classes Controleur et Modele doit commencer par une Majuscule 
//  et suivre par des minuscules
//=========================================================================================

function logs($msg)
{
	echo "<script>console.log('" . $msg . "');</script>";
}

class Controleur extends BaseController
{

	public function index()
	{
		session_start();
		$baseURL = (new \Config\App())->baseURL;
		$Modele = new \App\Models\Modele();

		if (!isset($_SESSION["id"])) {
			return redirect()->to($baseURL . "/connexion");
		}

        $data['datafichefrais'] = $Modele->getvaleurtableaux($_SESSION['id']);

        $data['datafiche_hors_frais'] = $Modele->getvaleurtableaux_hors_frais($_SESSION['id']);

        // Charger la vue avec les données
        return view('index', $data);
	}

	public function connexion()
	{
		session_start();
		$Modele = new \App\Models\Modele();


		if (isset($_POST['login']) && isset($_POST['password'])) {
			try {
				logs($_POST["login"] . " " . $_POST["password"]);

				$data = $Modele->connexiondb($_POST["login"], $_POST["password"]);

				if ($data) {
					$_SESSION['login'] = $data['login'];
					$_SESSION['id'] = $data['id'];
					$_SESSION['nom'] = $data['nom'];
					echo "Connexion réussie ! Bienvenue, " . $data['login'];
					return redirect()->to("/");
				}

			} finally {

			}
		}

		echo view("connexion");
	}
	public function fiche_frais()
	{
		session_start();
		$baseURL = (new \Config\App())->baseURL;
		$Modele = new \App\Models\Modele();

		if (!isset($_SESSION["id"])) {
			return redirect()->to($baseURL . "/connexion");
		}

		$datafichefrais = $Modele->getvaleurtableaux($_SESSION["id"]);

		$data['datafichefrais'] = $datafichefrais;

	if (!empty($_POST['repas-restaurant'])) {
    	$repas_restaurant = $_POST['repas-restaurant'];
    	$mois = $_POST['mois'];
    	$fiche_restaurant = $Modele->ajout_fiche_restaurant($_SESSION['id'], $mois, $repas_restaurant);
	}

	if (!empty($_POST['forfait-etape'])) {
    	$forfait_etape = $_POST['forfait-etape'];
    	$mois = $_POST['mois'];
    	$fiche_etape = $Modele->ajout_fiche_etape($_SESSION['id'], $mois, $forfait_etape);
	}

	if (!empty($_POST['frais-kilometrique'])) {
    	$frais_kilometrique = $_POST['frais-kilometrique'];
    	$mois = $_POST['mois'];
    	$fiche_kilometrique = $Modele->ajout_fiche_kilometrique($_SESSION['id'], $mois, $frais_kilometrique);
	}

	if (!empty($_POST['nuitee-hotel'])) {
    	$nuitee_hotel = $_POST['nuitee-hotel'];
    	$mois = $_POST['mois'];
    	$fiche_nuitee = $Modele->ajout_fiche_nuitee($_SESSION['id'], $mois, $nuitee_hotel);
	}

		echo view("fiche_frais", $data );
	}

	public function fiche_note_frais() {

		session_start();
		$baseURL = (new \Config\App())->baseURL;
		$Modele = new \App\Models\Modele();

		if (!isset($_SESSION["id"])) {
			return redirect()->to($baseURL . "/connexion");
		}


        $data['datafiche_hors_frais'] = $Modele->getvaleurtableaux_hors_frais($_SESSION['id']);

		echo view("fiche-note-frais", $data);
	}
	public function frais_forfait() {

		session_start();
		$baseURL = (new \Config\App())->baseURL;
		$Modele = new \App\Models\Modele();

		if (!isset($_SESSION["id"])) {
			return redirect()->to($baseURL . "/connexion");
		}

		$data['ligne_forfatiser'] = $Modele->getfrais_forfait($_SESSION['id']);
		$data['FraisForfait'] = $Modele->getprix_forfait($_SESSION['id']);


		echo view("frais-forfait", $data);
	}
	public function fiche_frais_for_frait() {

		session_start();
		$baseURL = (new \Config\App())->baseURL;
		$Modele = new \App\Models\Modele();

		if (!isset($_SESSION["id"])) {
			return redirect()->to($baseURL . "/connexion");
		}
		
		$data['getFraisByUser'] = $Modele->getFraisByUser($_SESSION['id']);

		$data['dateActuelle'] = date('Y-m-d'); // Format AAAA-MM-JJ
		$data['moisActuel'] = date('Y-m');


		echo view("fiche-frais-for-frait", $data);
	}


}



?>