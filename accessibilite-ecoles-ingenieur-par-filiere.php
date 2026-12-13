<!doctype html>

<?php
	/**
	 * ============================================================================
	 * Page : Accessibilité des écoles d'ingénieurs, pour une filière de CPGE
	 * ============================================================================
	 *
	 * Pour une filière et un concours, les écoles qui y recrutent avec le rang médian et le rang
	 * du dernier intégré, rapportés aux inscrits du concours (définition dans php/accessibilite.php).
	 *
	 * Un pourcentage n'est comparable exactement qu'entre écoles d'un même concours (même liste de
	 * candidats) : la page n'affiche donc qu'un concours à la fois, sans classement général ni
	 * correction entre concours.
	 */

	// récupération-contrôle des paramètres ($filiere, $an, $concours)
	include "php/controleParametre.php";

	// fonctions communes du site
	include "php/fonctionConcours.php";

	// définition de l'accessibilité (seuils, SQL commun avec la fiche école)
	require_once "php/accessibilite.php";

	// les ENS ont un astérisque : les classés portent sur les candidats fonctionnarisables
	function estEns(string $nomEcole): bool {
		return (bool) preg_match('/^(ENS\b|[ÉE]cole normale)/iu', $nomEcole);
	}

	// filière par défaut : MP (la plus représentée)
	if ($filiere === "") {
		$filiere = "mp";
	}
	$filiere = strtolower($filiere);
	$libelleFiliere = strtoupper($filiere);
	$anneeLibelle = ($an === "toutes") ? "toutes les années (2016-2026)" : $an;

	// filtre par spécialité : seules les écoles qui proposent une spécialité du domaine choisi
	// (un domaine parent reprend ses domaines enfants, comme sur le Panorama des spécialités)
	$domaineChoisi = (isset($_GET['domaine']) && ctype_digit((string) $_GET['domaine'])) ? (int) $_GET['domaine'] : 0;
	$nomDomaine = "";
	$listeDomaines = [];
	try {
		$listeDomaines = openDatabase()->query("SELECT IdDomaine, IdParent, Domaine FROM SpecialiteDomaine
				WHERE Actif = 1 ORDER BY COALESCE(IdParent, IdDomaine), (IdParent IS NOT NULL), IdDomaine")->fetchAll(PDO::FETCH_ASSOC);
	} catch (PDOException $erreur) {
		$listeDomaines = [];
	}
	foreach ($listeDomaines as $ligneDomaine) {
		if ((int) $ligneDomaine['IdDomaine'] === $domaineChoisi) $nomDomaine = $ligneDomaine['Domaine'];
	}
	if ($nomDomaine === "") $domaineChoisi = 0;

	// Concours proposés pour cette filière et cette année, du plus gros au plus petit (inscrits).
	// Un seul est affiché à la fois : le plus gros par défaut.
	$optionsConcours = [];
	try {
		$sqlConcours = "SELECT n.Concours, MAX(n.Inscrit) AS Inscrits
				" . sqlSourceAccessibilite() . "
				WHERE n.Filiere = :filiere" . ($an !== "toutes" ? " AND n.An = :an" : "") . sqlFiltresQualite() . "
				GROUP BY n.Concours
				ORDER BY Inscrits DESC, n.Concours ASC";
		$paramsConcours = [':filiere' => $filiere];
		if ($an !== "toutes") $paramsConcours[':an'] = $an;
		$stmtConcours = openDatabase()->prepare($sqlConcours);
		$stmtConcours->execute($paramsConcours);
		foreach ($stmtConcours->fetchAll(PDO::FETCH_ASSOC) as $ligneConcours) {
			$optionsConcours[$ligneConcours['Concours']] = (int) $ligneConcours['Inscrits'];
		}
	} catch (PDOException $erreur) {
		$optionsConcours = [];
	}
	// choix réunissant les deux concours, proposé s'ils ont tous deux des résultats (en fin de liste :
	// le concours affiché par défaut reste un concours unique)
	if (count(array_intersect(CONCOURS_MINES, array_keys($optionsConcours))) === count(CONCOURS_MINES)) {
		$optionsConcours[CHOIX_MINES] = max($optionsConcours[CONCOURS_MINES[0]], $optionsConcours[CONCOURS_MINES[1]]);
	}
	$concoursDemande = trim((string) $concours);
	$concoursChoisi = isset($optionsConcours[$concoursDemande]) ? $concoursDemande : (string) (array_key_first($optionsConcours) ?? "");
	// concours demandé mais sans résultat pour cette filière et cette année : on affiche le plus gros, avec un message
	$concoursIntrouvable = ($concoursDemande !== "" && $concoursDemande !== $concoursChoisi) ? $concoursDemande : "";
	$minesReunies = ($concoursChoisi === CHOIX_MINES);
	$membresConcours = $minesReunies ? CONCOURS_MINES : [$concoursChoisi];

	// URL canonique : on garde uniquement les paramètres qui modifient le contenu
	$criteresPage = ['filiere' => $filiere, 'an' => $an];
	if ($domaineChoisi > 0) $criteresPage['domaine'] = $domaineChoisi;
	if ($concoursChoisi !== "") $criteresPage['concours'] = $concoursChoisi;
	$canonicalUrl = 'https://loic.website/CPGE/accessibilite-ecoles-ingenieur-par-filiere.php?'
		. http_build_query($criteresPage, '', '&', PHP_QUERY_RFC3986);
	$retourListe = urlPageNavigation(basename(__FILE__), $criteresPage);
?>

<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Accessibilité des écoles d'ingénieurs selon la filière de CPGE et le concours : rang médian et dernier intégré rapportés aux inscrits (MP, MPI, PC, PSI, PT, TSI, BCPST...)">
		<link rel="canonical" href="<?php echo escapeHtml($canonicalUrl); ?>" />

	<?php
		// favicons générés par https://realfavicongenerator.net
		include "php/favicon.php";
	?>

    <title>Accessibilité des écoles d'ingénieurs par filière</title>

	<?php
		// styles nécessaires à l'application (bootstrap + fontawasome + ECN)
		include "php/style.php";
	?>

	<style>
		th, td {font-size:100%}
	</style>
  </head>
  <body id="hautdepage">

	<?php
		include "php/menu.php";
	?>
	<nav id="chemin" class="container">
		<div class="row" style='margin-top:80px;'>
			<div class="col-sm" aria-label="breadcrumb">
			      <ol class="breadcrumb">
					<li class="breadcrumb-item">
					<a href="statistique-admission-ecole-d-ingenieur-cpge-post-prepa.php">
						<i class="bi bi-house-door-fill"></i>
					</a>
					</li>
					<li class="breadcrumb-item">Palmarès</li>
					<li class="breadcrumb-item active" aria-current="page">Accessibilité</li>
				</ol>
			</div>
		</div>
	</nav>

	<header class='container'>
		<h1 class='h3'><i class="bi bi-funnel"></i>&nbsp;&nbsp;&nbsp;Accessibilité des écoles d'ingénieurs par filière</h1><br>

		<p>
		  <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#detail" onclick="changerTexte(this)">
			+  Comment lire ce tableau ?
		  </button>
		</p>

		<div class="collapse" id="detail" style="margin-left:20px;">
			<p>Cette page répond à une question : <strong>dans ma filière et pour un concours donné, où se situent les candidats intégrés dans le classement ?</strong> Le pourcentage est calculé à partir du rang et du nombre d'inscrits au concours. Il situe le rang dans cette liste (ce n'est ni une probabilité individuelle d'admission ni une mesure de la qualité de l'école).</p>

			<h2 class="h6 mt-3">1. Lire le tableau</h2>
			<ul>
				<li><strong>Rang médian des intégrés</strong> : le rang médian des candidats intégrés, affiché avec le nombre d'inscrits et le pourcentage (rang ÷ inscrits × 100). Pour une seule année et une seule formation, « 200<sup>e</sup> sur 4&nbsp;000 (5&nbsp;%) » signifie que le rang médian est le 200<sup>e</sup> : environ la moitié des intégrés ont un rang meilleur ou égal. <strong>Plus le pourcentage est bas, plus l'école est difficile d'accès.</strong></li>
				<li><strong>Dernier intégré</strong> : le rang du dernier candidat intégré, sensible aux désistements. Pour l'afficher, on additionne le nombre d'intégrés des données où ce rang est publié et cohérent (au moins égal au rang médian) : ce total doit représenter au moins 90&nbsp;% de tous les intégrés retenus. Par exemple, sur 100 intégrés, les données valides doivent en compter au moins 90. Ce seuil ne concerne pas le rang rapporté au nombre d'inscrits. Si plusieurs années ou formations sont regroupées, le rang et le pourcentage du dernier intégré sont calculés uniquement avec ces données valides. Le nombre d'inscrits affiché, lui, reste la moyenne pondérée de toutes les données retenues. Si le seuil n'est pas atteint, l'école reste affichée, mais sans rang du dernier intégré.</li>
				<li><strong>Tri</strong> : le tri initial utilise le dernier intégré si au moins une école a cette valeur. Sinon, il utilise le rang médian. Le plus petit pourcentage apparaît en premier. Les boutons permettent de choisir le critère et d'inverser l'ordre. Les valeurs égales partagent le même rang. Les écoles sans valeur pour le critère choisi restent en fin de tableau, sans rang.</li>
				<li><strong>Intégrés</strong> : pour une année choisie, le nombre total d'intégrés sur les formations retenues. Pour toutes les années, la moyenne annuelle sur les années avec données retenues. Une école doit compter au moins <?php echo INTEGRES_MINIMUM; ?> intégrés au total sur la période sélectionnée pour apparaître. Les résultats correspondant à moins de 5 intégrés au total sont grisés, car peu représentatifs.</li>
				<li><strong>Regroupements</strong> : quand plusieurs années ou formations d'une même école et d'un même concours sont regroupées, les rangs, le nombre d'inscrits et les pourcentages sont des moyennes pondérées par le nombre d'intégrés. Les pourcentages sont d'abord calculés pour chaque ligne de données puis moyennés : ils peuvent donc différer du quotient des deux valeurs moyennes affichées. Le rang affiché n'est alors pas la médiane recalculée sur l'ensemble des candidats regroupés.</li>
				<li><strong>Astérisque</strong> (*) : pour les ENS, les classés portent sur les candidats fonctionnarisables alors que les inscrits portent sur tous les candidats. Le pourcentage est à interpréter avec prudence.</li>
			</ul>

			<h2 class="h6 mt-3">2. Ne comparer que des écoles du même concours</h2>
			<p>Un pourcentage se rapporte à la liste des inscrits du concours : une même place n'a donc pas la même signification d'un concours à l'autre. Un seul concours est affiché à la fois, sauf le choix commun Mines-Ponts et Mines-Télécom. Ces deux concours partagent leurs écrits, mais pas leurs oraux ni leurs classements. Chaque rang reste rapporté aux inscrits de son propre concours et leur comparaison est approximative. Même dans un concours, <strong>les écoles voisines se chevauchent</strong> : un petit écart ne signifie pas une différence de valeur entre les élèves.</p>

			<h2 class="h6 mt-3">3. Les filtres</h2>
			<ul>
				<li><strong>Filière</strong> et <strong>Concours</strong> : seuls les concours avec des données utilisables pour la filière et la période choisies sont proposés. Ils sont classés selon le nombre maximal d'inscrits observé sur cette période. Ce nombre figure entre parenthèses.</li>
				<li><strong>Année du concours</strong> : une année ou toutes les années. Dans ce dernier cas, les mesures sont agrégées par moyenne pondérée par les intégrés. Le nombre d'intégrés est affiché en moyenne par année.</li>
				<li><strong>Spécialité</strong> : ne conserve que les écoles ayant au moins une spécialité référencée dans le domaine choisi ou l'un de ses sous-domaines. Les indicateurs restent calculés sur le recrutement de l'école dans la filière et le concours choisis, pas sur la spécialité. Les écoles dont les spécialités ne sont pas référencées n'apparaissent pas.</li>
			</ul>

			<h2 class="h6 mt-3">4. Ce qui est écarté</h2>
			<ul>
				<li>Les données sans école rattachée, sans intégrés, sans rang médian ou sans nombre d'inscrits, ainsi que celles dont le rang médian dépasse le nombre d'inscrits.</li>
				<li>Les concours <strong>Inter-Filière</strong> (par exemple Polytech), dont le rang porte sur plusieurs filières, et les concours ou formations réservés aux candidats étrangers.</li>
				<li>Quand le nombre d'admissibles est renseigné, les données où moins de <?php echo (int) round(PART_CLASSES_MINIMUM * 100); ?> % des admissibles sont classés (Avenir Prépas, Banque CCINP, « autres écoles » E3A...) : un « 6<sup>e</sup> sur 17 classés » n'est pas comparable à un rang parmi tous les inscrits.</li>
			</ul>
			<p>Un dernier rang absent, nul ou meilleur que le rang médian est ignoré pour le calcul du dernier intégré, mais n'exclut pas les autres données de l'école.</p>

			<h2 class="h6 mt-3">5. Pour comparer les filières d'une même école</h2>
			<p>Partez de la fiche de l'école (double-clic sur une ligne), onglet <em>Admissions</em> : elle montre par quelles filières l'école recrute et les résultats de chacune. Les pourcentages de filières différentes ne sont pas directement comparables, car les candidats et les concours diffèrent.</p>
			<br>
		</div>

		<!-- choix de la filière, du concours, de l'année et de la spécialité -->
		<div class="border bg-light p-2 mb-3">
			<h2 class="h4 text-start">Critères de recherche</h2>
			<form method="get" aria-label="Choix de la filière, du concours, de l'année et de la spécialité">
				<div class="row align-items-center">
					<div class="col-lg-1"></div>
					<div class="col-md-3 col-lg-2">
						<label for="filiere" class="form-label mb-0">Filière :</label>
					</div>
					<div class="col-md-9 col-lg-8">
						<select id="filiere" name="filiere" class="form-select" onchange="this.form.submit()">
							<?php
								$filieresAffichees = ["mp" => "MP", "mpi" => "MPI", "pc" => "PC", "psi" => "PSI", "pt" => "PT", "tsi" => "TSI", "bcpst" => "BCPST", "tb" => "TB", "tpc" => "TPC"];
								foreach ($filieresAffichees as $code => $libelle) {
									echo "<option value='" . $code . "'" . ($code === $filiere ? " selected" : "") . ">" . $libelle . "</option>";
								}
							?>
						</select>
					</div>
					<div class="col-lg-1"></div>
				</div>
				<div class="row align-items-center mt-2">
					<div class="col-lg-1"></div>
					<div class="col-md-3 col-lg-2">
						<label for="concours" class="form-label mb-0">Concours :</label>
					</div>
					<div class="col-md-9 col-lg-8">
						<select id="concours" name="concours" class="form-select" onchange="this.form.submit()">
							<?php
								foreach ($optionsConcours as $nomOption => $inscritsOption) {
									echo "<option value='" . escapeHtml($nomOption) . "'" . ($nomOption === $concoursChoisi ? " selected" : "") . ">"
										. escapeHtml($nomOption) . " (" . ($an === "toutes" ? "jusqu'à " : "") . formater($inscritsOption, 0) . " inscrits)</option>";
								}
							?>
						</select>
					</div>
					<div class="col-lg-1"></div>
				</div>
				<div class="row align-items-center mt-2">
					<div class="col-lg-1"></div>
					<div class="col-md-3 col-lg-2">
						<label for="an" class="form-label mb-0">Année du concours :</label>
					</div>
					<div class="col-md-9 col-lg-8">
						<select id="an" name="an" class="form-select" onchange="this.form.submit()">
							<?php
								foreach ($allowed_years as $annee) {
									$texte = ($annee === "toutes") ? "Toutes les années" : $annee;
									echo "<option value='" . $annee . "'" . ($annee === $an ? " selected" : "") . ">" . $texte . "</option>";
								}
							?>
						</select>
					</div>
					<div class="col-lg-1"></div>
				</div>
				<div class="row align-items-center mt-2">
					<div class="col-lg-1"></div>
					<div class="col-md-3 col-lg-2">
						<label for="domaine" class="form-label mb-0">Spécialité :</label>
					</div>
					<div class="col-md-9 col-lg-8">
						<select id="domaine" name="domaine" class="form-select" onchange="this.form.submit()">
							<option value="0">&mdash; Toutes les spécialités &mdash;</option>
							<?php
								foreach ($listeDomaines as $ligneDomaine) {
									$estEnfant = !empty($ligneDomaine['IdParent']);
									echo "<option value='" . (int) $ligneDomaine['IdDomaine'] . "'" . ((int) $ligneDomaine['IdDomaine'] === $domaineChoisi ? " selected" : "") . ">"
										. ($estEnfant ? "&nbsp;&nbsp;&nbsp;&rarr; " : "") . escapeHtml($ligneDomaine['Domaine']) . "</option>";
								}
							?>
						</select>
					</div>
					<div class="col-lg-1"></div>
				</div>
				<noscript><div class="row"><div class="col-12 text-center mt-3"><button type="submit" class="btn btn-primary">Afficher</button></div></div></noscript>
			</form>
			<?php if ($concoursChoisi !== "" && !$minesReunies): ?>
				<p class="small text-secondary mt-3 mb-0">Rangs rapportés aux inscrits du concours « <?php echo escapeHtml($concoursChoisi); ?> ». Ces pourcentages ne se comparent qu'entre écoles de ce concours, et ne sont pas une probabilité d'admission. Les écoles voisines se chevauchent : un petit écart n'est pas significatif.</p>
			<?php endif; ?>
		</div>
	</header>

	<br/>
	<main class='container'>
	<?php
		try {
			$db = openDatabase();
		}
		catch(PDOException $erreur)	{
			die('Erreur connexion base : ' . escapeHtml($erreur->getMessage()));
		}

		if ($concoursIntrouvable !== "") {
			echo "<div class='alert alert-warning py-2'>Le concours « " . escapeHtml($concoursIntrouvable) . " » n'a pas de résultat pour cette filière et cette année : le plus gros concours est affiché à la place.</div>";
		}

		$lignes = [];
		if ($concoursChoisi !== "") {
			// Agrégation par école. Le tri se fait dans une requête englobante : MySQL refuse un alias
			// d'agrégat dans une expression de ORDER BY (erreur 1247), même s'il l'accepte seul.
			$params = [':filiere' => $filiere, ':minimum' => INTEGRES_MINIMUM];
			$marqueurs = [];
			foreach ($membresConcours as $i => $nomMembre) {
				$marqueurs[] = ":concours" . $i;
				$params[":concours" . $i] = $nomMembre;
			}
			if ($an !== "toutes") $params[':an'] = $an;
			// Filtre par spécialité : écoles ayant au moins une spécialité retenue (Decision = inclure)
			// dans le domaine choisi ou dans l'un de ses domaines enfants.
			$filtreDomaine = "";
			if ($domaineChoisi > 0) {
				$filtreDomaine = " AND ec.Ecole IN (SELECT e.Ecole
						FROM SpecialiteDomaineAffectation sa
						INNER JOIN SpecialiteDomaine sd ON sd.IdDomaine = sa.IdDomaine
						INNER JOIN Specialite sp ON sp.IdSpecialite = sa.IdSpecialite
						INNER JOIN Diplome di ON di.IdDiplome = sp.IdDiplome
						INNER JOIN Ecole e ON e.IdEcole = di.IdEcole
						WHERE sa.Decision = 'inclure' AND sd.Actif = 1
							AND (sd.IdDomaine = :domaine1 OR sd.IdParent = :domaine2))";
				$params[':domaine1'] = $domaineChoisi;
				$params[':domaine2'] = $domaineChoisi;
			}
			// une ligne par école et par concours : chaque rang reste rapporté aux inscrits de son concours
			$sql = "SELECT * FROM (SELECT ec.Ecole, n.Concours, " . sqlColonnesMesures() . "
					" . sqlSourceAccessibilite() . "
					WHERE n.Filiere = :filiere AND n.Concours IN (" . implode(", ", $marqueurs) . ")" . ($an !== "toutes" ? " AND n.An = :an" : "") . $filtreDomaine . sqlFiltresQualite() . "
					GROUP BY ec.Ecole, n.Concours
					HAVING SUM(n.Integre) >= :minimum) classement
					ORDER BY (RatioDernier IS NULL), RatioDernier ASC, RatioMedian ASC, Ecole ASC";
			if ($debug) echo "SQL = " . escapeHtml($sql) . "<br>";

			try {
				$stmt = $db->prepare($sql);
				$stmt->execute($params);
				$lignes = $stmt->fetchAll(PDO::FETCH_ASSOC);
			}
			catch(PDOException $erreur)	{
				echo "<div class='alert alert-warning'>Erreur SELECT accessibilité : " . escapeHtml($erreur->getMessage()) . "</div>";
				$lignes = [];
			}
		}

		echo "<div class='border bg-white p-2 mb-3'>";
		if (empty($lignes)) {
			echo "<div class='alert alert-info'>Aucune école n'a au moins " . INTEGRES_MINIMUM . " intégrés avec un rang médian publié en " . escapeHtml($libelleFiliere)
				. ($concoursChoisi !== "" ? " pour « " . escapeHtml($concoursChoisi) . " »" : "")
				. ($domaineChoisi > 0 ? ", spécialité " . escapeHtml($nomDomaine) : "") . " (" . escapeHtml($anneeLibelle) . ").</div>";
		} else {
			// Le dernier intégré n'est pas publié par tous les concours : sans lui, le classement porte sur le rang médian.
			$triDefaut = 'mediane';
			foreach ($lignes as $ligne) {
				if ($ligne['RatioDernier'] !== null) { $triDefaut = 'dernier'; break; }
			}
			if ($triDefaut === 'mediane') {
				usort($lignes, function ($a, $b) {
					return [(float) $a['RatioMedian'], $a['Ecole']] <=> [(float) $b['RatioMedian'], $b['Ecole']];
				});
			}
			$cleTri = ($triDefaut === 'dernier') ? 'RatioDernier' : 'RatioMedian';
			// sur toutes les années, les intégrés sont ramenés à une moyenne par an
			$libelleIntegres = ($an === "toutes") ? "Intégrés par an" : "Intégrés";
			$idTableau = '"#tableau-accessibilite","rang;école;' . ($minesReunies ? "concours;" : "") . 'rang médian des intégrés;dernier intégré;' . ($an === "toutes" ? "intégrés par an" : "intégrés") . '"';

			if ($minesReunies) {
				echo "<div class='alert alert-warning py-2'>Mines-Ponts et Mines-Télécom partagent les <strong>mêmes écrits</strong>, mais <strong>pas les oraux ni le classement</strong> : chaque rang est rapporté aux inscrits de son propre concours, sans aucune correction. "
					. "D'un concours à l'autre, les pourcentages ne se comparent donc <strong>qu'approximativement</strong>. Ce ne sont pas des probabilités d'admission.</div>";
			}
			echo "<h2 class='h5'>" . count($lignes) . " écoles en " . escapeHtml($libelleFiliere) . " &ndash; " . escapeHtml($concoursChoisi) . " &ndash; concours " . escapeHtml($anneeLibelle)
				. ($domaineChoisi > 0 ? " &ndash; spécialité " . escapeHtml($nomDomaine) : "") . "</h2>";
			echo "<table id='tableau-accessibilite' data-direction='asc' data-tri-defaut='" . $triDefaut . "'>";
			echo "<caption style='caption-side:top;'><small>Double cliquer &nbsp;<i class='bi bi-cursor-fill' aria-hidden='true'></i>&nbsp; sur une école pour voir ses statistiques d'admissions.";
			echo "<br>Cliquer sur le bouton pour télécharger le tableau au format CSV : </small><button type='button' class='btn btn-secondary btn-sm' onclick='tableToCSV(" . $idTableau . ")'><i class='bi bi-download'></i> csv</button></caption>";
			echo "<thead class='text-center'><tr>";
			echo "<th>&nbsp;Rang&nbsp;<br><i class='bi bi-info-circle-fill' data-bs-toggle='tooltip' data-bs-html='true' title='Classement sur le critère dont le bouton &darr; est en bleu. Les valeurs égales partagent le même rang. Les écoles sans valeur sont en fin de tableau, sans rang.'></i></th>";
			echo "<th>&nbsp;Ecole&nbsp;</th>";
			if ($minesReunies) echo "<th>&nbsp;Concours&nbsp;</th>";
			echo "<th>&nbsp;<button type='button' class='btn btn-secondary btn-sm' data-tri='mediane' title='Trier par rang médian' onclick='trierAccessibilite(this)'>&darr;</button>&nbsp;&nbsp;Rang médian des intégrés&nbsp;<br><i class='bi bi-info-circle-fill' data-bs-toggle='tooltip' data-bs-html='true' title='Rang du candidat médian parmi les intégrés, nombre d&apos;inscrits du concours et pourcentage. Plus le pourcentage est bas, plus l&apos;école est difficile d&apos;accès.'></i></th>";
			echo "<th>&nbsp;<button type='button' class='btn btn-secondary btn-sm' data-tri='dernier' title='Trier par dernier intégré' onclick='trierAccessibilite(this)'>&darr;</button>&nbsp;&nbsp;Dernier intégré&nbsp;<br><i class='bi bi-info-circle-fill' data-bs-toggle='tooltip' data-bs-html='true' title='Rang du dernier candidat admis, même présentation. Indique jusqu&apos;où l&apos;on peut descendre pour entrer, mais il est sensible aux désistements. Vide s&apos;il n&apos;est pas publié pour au moins 90 % des intégrés.'></i></th>";
			echo "<th>&nbsp;" . $libelleIntegres . "&nbsp;<br><i class='bi bi-info-circle-fill' data-bs-toggle='tooltip' data-bs-html='true' title='Nombre d&apos;intégrés (moyenne par année sur toutes les années). Sur la période, moins de " . INTEGRES_MINIMUM . " : l&apos;école n&apos;est pas affichée. Moins de 5 : valeur fragile.'></i></th>";
			echo "</tr></thead><tbody>";

			$rang = 0;
			$position = 0;
			$valeurPrecedente = null;
			foreach ($lignes as $ligne) {
				$position++;
				$valeurTri = ($ligne[$cleTri] === null) ? null : round((float) $ligne[$cleTri], 1);
				// égalité sur la valeur affichée : même rang
				if ($valeurTri !== null && $valeurTri !== $valeurPrecedente) {
					$rang = $position;
					$valeurPrecedente = $valeurTri;
				}
				$nomEcole = $ligne['Ecole'];
				$urlDetail = 'detail-resultat-admission-par-ecole.php?origine=accessibilite&amp;retour=' . rawurlencode($retourListe)
					. '&amp;ecole=' . rawurlencode($nomEcole) . '&amp;filiere=' . rawurlencode($filiere);
				$fragile = ((int) $ligne['Integres'] < 5);

				echo "<tr ondblclick='zoom(" . encodeJs($nomEcole) . ")' data-mediane='" . number_format((float) $ligne['RatioMedian'], 1, '.', '') . "' data-dernier='"
					. ($ligne['RatioDernier'] !== null ? number_format((float) $ligne['RatioDernier'], 1, '.', '') : '') . "'>";
				echo "<td style='text-align:center'>" . ($valeurTri === null ? "&ndash;" : $rang) . "</td>";
				echo "<td style='padding-left:10px'><a href='" . $urlDetail . "'><strong>" . escapeHtml($nomEcole) . "</strong></a>" . (estEns($nomEcole) ? " *" : "") . "</td>";
				if ($minesReunies) echo "<td style='padding-left:6px; white-space:nowrap'>" . escapeHtml($ligne['Concours'] === CONCOURS_MINES[0] ? "Mines-Ponts" : "Mines-Télécom") . "</td>";
				echo "<td style='text-align:right; white-space:nowrap'>" . formaterRangSurInscrits($ligne['RangMedianMoyen'], $ligne['InscritsMoyen'], $ligne['RatioMedian']) . "&nbsp;</td>";
				echo "<td style='text-align:right; white-space:nowrap'>" . formaterRangSurInscrits($ligne['RangDernierMoyen'], $ligne['InscritsMoyen'], $ligne['RatioDernier']) . "&nbsp;</td>";
				echo "<td style='text-align:center" . ($fragile ? "; color:#888" : "") . "'>" . moyenneParAn($ligne['Integres'], $ligne['Annees']) . "</td>";
				echo "</tr>";
			}
			echo "</tbody></table>";
		}
		echo "</div>";

		$db = null;
	?>
	</main>

	<!-- bas de page -->
	<footer class="container" style='margin-top:40px; margin-bottom:80px;'>
		<br>
		<div class='d-flex justify-content-center'>
			<a class="btn btn-primary" href="#">&uarr; Haut de liste</a>
		</div>
	</footer>

	<?php
		// librairies javascript nécessaires à l'application (popper + bootstrap)
		include "php/librairie.php";
	?>

	<!-- activation tooltip Bootstrap 5 -->
	<script>
		var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
		var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
			return new bootstrap.Tooltip(tooltipTriggerEl)
		})
	</script>

	<!-- navigation -->
	<script>
		// pour zoomer sur une école (fiche école, onglet admissions de la filière choisie)
		function zoom(ecole) {
			<?php
				echo 'window.location.href = NavigationRetour.urlDestination(' . encodeJs('detail-resultat-admission-par-ecole.php?origine=accessibilite&filiere=' . $filiere) . ' + "&ecole=" + encodeURIComponent(ecole));';
			?>
		}

		// Tri local du tableau sans rechargement de page (comme la page attractivité).
		// Premier clic : ordre par défaut du tableau ; second clic : ordre inverse.
		// Les lignes sans valeur (dernier intégré non publié) restent toujours en fin de tableau.
		var etatTri = {colonne: <?php echo encodeJs(isset($triDefaut) ? $triDefaut : 'dernier'); ?>, direction: null};

		function trierAccessibilite(bouton) {
			appliquerTri(bouton.closest('table'), bouton.dataset.tri, null);
		}

		function appliquerTri(table, colonne, directionImposee) {
			var defaut = table.dataset.direction;
			var direction = directionImposee;
			if (!direction) {
				if (etatTri.colonne === colonne) {
					direction = (etatTri.direction || defaut) === 'asc' ? 'desc' : 'asc';
				} else {
					direction = defaut;
				}
			}
			etatTri = {colonne: colonne, direction: direction};

			var tbody = table.tBodies[0];
			var lignes = Array.from(tbody.rows);
			var valeur = function (ligne) {
				var v = parseFloat(ligne.dataset[colonne]);
				return isNaN(v) ? null : v;
			};
			// tri stable : l'ordre initial du tableau départage les égalités
			var ordreInitial = new Map(lignes.map(function (l, i) { return [l, i]; }));
			lignes.sort(function (a, b) {
				var va = valeur(a), vb = valeur(b);
				if (va === null && vb === null) return ordreInitial.get(a) - ordreInitial.get(b);
				if (va === null) return 1;
				if (vb === null) return -1;
				if (va === vb) return ordreInitial.get(a) - ordreInitial.get(b);
				return direction === 'asc' ? va - vb : vb - va;
			});
			lignes.forEach(function (l) { tbody.appendChild(l); });

			// numérotation du classement : égalité sur la valeur affichée = même rang
			var rang = 0, precedente = null;
			lignes.forEach(function (l, i) {
				var v = valeur(l);
				if (v !== null && v !== precedente) { rang = i + 1; precedente = v; }
				l.cells[0].textContent = (v === null) ? '–' : rang;
			});

			majBoutons(table, colonne, direction);
		}

		// boutons : actif en bleu avec le sens du tri
		function majBoutons(table, colonne, direction) {
			table.querySelectorAll('button[data-tri]').forEach(function (b) {
				var actif = (b.dataset.tri === colonne);
				b.textContent = (actif && direction === 'asc') ? '↑' : '↓';
				b.classList.toggle('btn-primary', actif);
				b.classList.toggle('btn-secondary', !actif);
			});
		}

		// tri par défaut déjà appliqué par le serveur ; restauration du tri choisi au retour depuis une fiche école
		document.addEventListener('DOMContentLoaded', function () {
			var parametres = new URLSearchParams(window.location.search);
			var table = document.getElementById('tableau-accessibilite');
			if (!table) return;
			var defaut = table.dataset.direction;
			var colonneDefaut = table.dataset.triDefaut;
			var colonne = (parametres.get('tri') === 'mediane' || parametres.get('tri') === 'dernier') ? parametres.get('tri') : colonneDefaut;
			var direction = parametres.get('direction');
			if (direction !== 'asc' && direction !== 'desc') direction = defaut;
			if (colonne === colonneDefaut && direction === defaut) {
				etatTri = {colonne: colonneDefaut, direction: defaut};
				majBoutons(table, colonneDefaut, defaut);
			} else {
				appliquerTri(table, colonne, direction);
			}
		});
		NavigationRetour.configurer(function () {
			return {tri: etatTri.colonne, direction: etatTri.direction};
		});

		// pour changer le texte et le symbole du bouton détail
		function changerTexte(bouton) {
			if (bouton.innerText.indexOf("Masquer") == -1) {
				bouton.innerText = "-  Masquer l'explication";
			} else {
				bouton.innerText = "+  Comment lire ce tableau ?";
			}
		}
	</script>

	<script>
	<?php
		// fonction d'export des tableaux HTML en CSV
		include "js/tableToCSV.js";
	?>
	</script>

  </body>
</html>
