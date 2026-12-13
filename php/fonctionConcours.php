<?php 

require_once __DIR__ . '/navigationRetour.php';

// ouvre la base de données
function openDatabase() {
    static $db = null; // Pour éviter de recréer la connexion à chaque appel
    if ($db === null) {
        $cheminConfig = __DIR__ . '/config.local.php';
        if (!is_file($cheminConfig)) {
            throw new PDOException('Configuration MySQL manquante : créez php/config.local.php à partir de php/config.example.php.');
        }
        $config = require $cheminConfig;
        if (!is_array($config) || !isset($config['dsn'], $config['user'], $config['password'])
            || !is_string($config['dsn']) || !is_string($config['user']) || !is_string($config['password'])) {
            throw new PDOException('Configuration MySQL invalide dans php/config.local.php.');
        }
        $db = new PDO($config['dsn'], $config['user'], $config['password']);

		// passege au mode exception pour les erreurs
		$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
    return $db;
}

// echappe une valeur pour un affichage HTML sans execution de code.
// A utiliser pour tout texte dynamique affiche dans le HTML.
// Exemples:
// - entree:  l'apprentissage
//   sortie:  l&#039;apprentissage
// - entree:  <script>alert(1)</script>
//   sortie:  &lt;script&gt;alert(1)&lt;/script&gt;
// - entree:  "Ecole" & Co
//   sortie:  &quot;Ecole&quot; &amp; Co
function escapeHtml($value) {
	return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// encode une valeur pour une injection sure dans du JavaScript inline.
// A utiliser pour les valeurs dynamiques affichees dans une balise <script>
// ou un attribut d'evenement JS.
// Exemples:
// - entree:  l'apprentissage
//   sortie:  "l\u0027apprentissage"
// - entree:  <script>alert(1)</script>
//   sortie:  "\u003Cscript\u003Ealert(1)\u003C\/script\u003E"
function encodeJs($value) {
	return json_encode($value, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
}

// encode le nom de l'école dans le cas où il y a un apostrophe '
// sinon la requête SQL plante
// on change ' par \'
// suppression également du & (exemple Polytechnique P&SI) car l'école est passaée en paramèrte de l'URL et le & ne passe pas
function supprimerApostrophe ($nom) {
	
	$libelle = str_replace("'","\'",$nom);
	$libelle = str_replace("&","%26",$libelle);

	return $libelle;
}

// on remet le & à la place du %26 (une fois passer par l'URL pour pouvoir effectuer une requête)
function remettreEsperluete ($nom) {
	
	$libelle = str_replace("%26","&",$nom);

	return $libelle;
}

// nombre formaté que si différent de vide (sinon pas de différence entre zéro et vide)
function formater ($nombre, $decimal) {
	
	if ($nombre == "") {
		$libelle = "";
	} else {
		$libelle = number_format($nombre, $decimal, ',', ' ');
	}

	return $libelle;
}

// enlève le retour chariot d'un string et tous les autres caractères spéciaux en début et fin de chaîne
// enlève également les liens "<a href=.../a>"
// et enlève le caractère blanc exprimé comme &nbsp;
function supprimerRetour ($chaine) {

	// suppression du caractère html &nbsp;
	$libelle = str_replace("&nbsp;"," ",$chaine);

	// remplacezment &amp; par &
	$libelle = str_replace("&amp;","&",$libelle);

	// suppression des caractères pséciaux
	$libelle = trim($libelle);

	// suppression d'un éventuel lien "<a href= ... </a>"
	if ((strpos($libelle,"a  href")) or (strpos($libelle,"a href"))) {
		$posDebut = strpos($libelle,"<a");
		$libelle = substr($libelle,0, $posDebut);
	}

	return $libelle;
}

// extrait le nom de l'école à utiliser pour la recherche/routing
// règles :
// - on considère comme séparateur uniquement " - " (espace tiret espace)
// - si la chaîne ne contient pas ce séparateur, on renvoie la chaîne complète
// - sinon on renvoie la première partie sauf si la première partie contient "INP"
//   dans ce cas on renvoie la concaténation des deux premières parties
function extraireNomEcolePourRecherche($formation) {
	$f = trim($formation);
	// split uniquement sur ' - ' (espace tiret espace)
	$parts = preg_split('/\s-\s/', $f);
	if (count($parts) === 1) {
		$out = $f;
	} else {
		$first = $parts[0];
		if (stripos($first, 'INP') !== false) {
			if (isset($parts[1])) {
				$out = $parts[0] . ' - ' . $parts[1];
			} else {
				$out = $parts[0];
			}
		} else {
			$out = $parts[0];
		}
	}

	// retirer tout contenu entre parenthèses, garder les autres caractères
	// et normaliser les espaces
	$out = preg_replace('/\\s*\\(.*?\\)\\s*/u', ' ', $out);
	$out = trim(preg_replace('/\\s+/', ' ', $out));

	// retirer un article "L'" / "L’" en tête (apostrophe droite ou typographique) :
	// certaines écoles sont nommées tantôt avec, tantôt sans cet article selon la source.
	$out = preg_replace('/^L[\'’]\s*/iu', '', $out);

	return $out;
}

?>