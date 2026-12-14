<?php

/**
 * Indicateurs d'accessibilité : rang des intégrés rapporté aux inscrits du concours.
 *
 * Une seule définition, utilisée par la page « Accessibilité par filière » et par l'onglet
 * Admissions des fiches école :
 *   - rang médian des intégrés, avec le nombre d'inscrits et le pourcentage (rang médian / inscrits) ;
 *   - rang du dernier intégré, avec le même pourcentage, quand il est publié.
 * Plus le pourcentage est faible, plus l'entrée est difficile. Aucune correction n'est appliquée :
 * ces pourcentages ne se comparent exactement qu'entre écoles recrutant sur le même concours.
 *
 * Une école peut recruter par plusieurs concours ou formations : les lignes de Note sont agrégées,
 * pondérées par le nombre d'intégrés.
 */

// Part minimale d'admissibles classés : en dessous (Avenir Prépas, Banque CCINP, « autres écoles » E3A...),
// un « 6e sur 17 classés » n'a aucun rapport avec le nombre d'inscrits.
const PART_CLASSES_MINIMUM = 0.4;

// Le dernier intégré n'est affiché que s'il est publié pour au moins cette part des intégrés de
// l'école ; sinon il ne représenterait qu'une partie de ses concours (cas d'ESIX et d'ENSTA Bretagne).
const COUVERTURE_DERNIER_MINIMUM = 0.9;

// Intégrés minimum pour afficher une école : en dessous, la médiane est trop instable.
const INTEGRES_MINIMUM = 3;

// Mines-Ponts et Mines-Télécom partagent leurs écrits : la page propose de les réunir dans un même
// tableau. Les oraux et les classements restent distincts, chaque rang est rapporté à son concours.
const CHOIX_MINES = "Mines-Ponts + Mines-Télécom (écrits communs)";
const CONCOURS_MINES = ["Concours Commun MINES-PONTS", "Concours Mines - Télécom"];

/** Nombre écrit pour du SQL : toujours un point décimal, quelle que soit la locale. */
function nombreSql(float $valeur): string {
	$texte = rtrim(rtrim(number_format($valeur, 4, '.', ''), '0'), '.');
	return $texte === '' ? '0' : $texte;
}

/**
 * Conditions qui écartent les lignes de Note inutilisables (alias n = Note, ec = EcoleConcours) :
 * sans intégrés ou sans rang médian, rang médian supérieur aux inscrits, trop peu de classés parmi
 * les admissibles, concours inter-filières (rang porté sur toutes les filières à la fois),
 * concours ou formations réservés aux candidats étrangers.
 */
function sqlFiltresQualite(): string {
	return "
				AND ec.Ecole IS NOT NULL
				AND n.Integre > 0 AND n.RangMedian > 0 AND n.Inscrit > 0 AND n.RangMedian <= n.Inscrit
				AND (n.Admissible IS NULL OR n.Admissible = 0 OR n.Classe >= " . nombreSql(PART_CLASSES_MINIMUM) . " * n.Admissible)
				AND n.Concours NOT LIKE '%Inter-Fili_re%' AND n.Concours NOT LIKE '% Etr.%'
				AND n.EcoleConcours NOT LIKE '% Etr.%' AND n.EcoleConcours NOT LIKE '% Etranger%'";
}

/** Source des mesures : Note rattachée à l'école (DISTINCT : un rattachement en double ne compte pas deux fois). */
function sqlSourceAccessibilite(): string {
	return "FROM Note n
				INNER JOIN (SELECT DISTINCT Filiere, Concours, EcoleConcours, Ecole FROM EcoleConcours) ec
					ON ec.Filiere = n.Filiere AND ec.Concours = n.Concours AND ec.EcoleConcours = n.EcoleConcours";
}

/** Colonnes de mesure, à placer dans un SELECT avec GROUP BY (agrégats pondérés par les intégrés). */
function sqlColonnesMesures(): string {
	$dernierValide = "n.Dernier > 0 AND n.Dernier >= n.RangMedian";
	$couverture = "SUM(CASE WHEN " . $dernierValide . " THEN n.Integre END) >= " . nombreSql(COUVERTURE_DERNIER_MINIMUM) . " * SUM(n.Integre)";
	return "SUM(n.Integre) AS Integres,
				COUNT(DISTINCT n.An) AS Annees,
				SUM(n.Integre * n.Inscrit) / SUM(n.Integre) AS InscritsMoyen,
				SUM(n.Integre * n.RangMedian) / SUM(n.Integre) AS RangMedianMoyen,
				100 * SUM(n.Integre * n.RangMedian / n.Inscrit) / SUM(n.Integre) AS RatioMedian,
				CASE WHEN " . $couverture . "
						THEN SUM(CASE WHEN " . $dernierValide . " THEN n.Integre * n.Dernier END)
							/ SUM(CASE WHEN " . $dernierValide . " THEN n.Integre END)
					END AS RangDernierMoyen,
				CASE WHEN " . $couverture . "
						THEN 100 * SUM(CASE WHEN " . $dernierValide . " THEN n.Integre * n.Dernier / n.Inscrit END)
							/ SUM(CASE WHEN " . $dernierValide . " THEN n.Integre END)
					END AS RatioDernier";
}

/** « 200e » : rang écrit en français. */
function formaterRang($rang): string {
	$rang = (int) round((float) $rang);
	return str_replace(' ', '&nbsp;', formater($rang, 0)) . ($rang === 1 ? '<sup>er</sup>' : '<sup>e</sup>');
}

/** Cellule « 200e sur 4 000 inscrits (5,0 %) » (ou vide si la valeur manque). */
function formaterRangSurInscrits($rang, $inscrits, $ratio): string {
	if ($rang === null || $ratio === null) return '';
	return "<strong>" . formaterRang($rang) . "</strong> sur " . str_replace(' ', '&nbsp;', formater(round((float) $inscrits), 0))
		. "&nbsp;<span class='text-secondary'>(" . formater((float) $ratio, 1) . "&nbsp;%)</span>";
}

/** Total sur plusieurs années ramené à une année. */
function moyenneParAn($total, $annees): int {
	return (int) round((float) $total / max(1, (int) $annees));
}

/**
 * Pour une école (nom canonique), une ligne par filière, toutes années confondues (moyenne
 * pondérée par les intégrés, plus stable qu'une année isolée), dans l'ordre habituel des filières.
 */
function comparerFilieresEcole(PDO $db, string $ecoleCanonique): array {
	$sql = "SELECT * FROM (SELECT n.Filiere, SUM(n.Place) AS Places,
				GROUP_CONCAT(DISTINCT n.Concours ORDER BY n.Concours SEPARATOR ' ; ') AS Concours,
				" . sqlColonnesMesures() . "
			" . sqlSourceAccessibilite() . "
			WHERE ec.Ecole = :ecole" . sqlFiltresQualite() . "
			GROUP BY n.Filiere) comparaison";
	$stmt = $db->prepare($sql);
	$stmt->execute([':ecole' => $ecoleCanonique]);
	$lignes = $stmt->fetchAll(PDO::FETCH_ASSOC);
	$ordre = array_flip(["mp", "mpi", "pc", "psi", "pt", "tsi", "bcpst", "tb", "tpc"]);
	usort($lignes, function ($a, $b) use ($ordre) {
		return ($ordre[strtolower($a['Filiere'])] ?? 99) <=> ($ordre[strtolower($b['Filiere'])] ?? 99);
	});
	return $lignes;
}

/**
 * Tableau « Comparer les filières » de l'onglet Admissions d'une fiche école. Sans classement ni
 * mise en avant d'une filière : les pourcentages de filières différentes reposent sur des listes
 * de candidats différentes et ne sont pas directement comparables.
 */
function afficherComparaisonFilieres(PDO $db, string $ecoleCanonique): void {
	try {
		$lignes = comparerFilieresEcole($db, $ecoleCanonique);
	} catch (PDOException $erreur) {
		error_log('Comparaison des filières : ' . $erreur->getMessage());
		return;
	}
	// une comparaison n'a de sens qu'avec au moins deux filières
	if (count($lignes) < 2) return;

	echo "<section class='comparaison-filieres card card-body shadow-sm mb-5' aria-labelledby='titre-comparaison-filieres'>";
	echo "<h2 class='h6 text-center' id='titre-comparaison-filieres'>Par quelles filières l'école recrute-t-elle ?</h2>";
	// pas de classe Bootstrap « table » : elle efface le fond violet des en-têtes écrits en blanc
	echo "<div class='table-responsive mb-2'><table class='table-filiere'>";
	echo "<thead class='text-center'><tr><th>Filière</th>"
		. "<th>Rang médian des intégrés&nbsp;<i class='bi bi-info-circle-fill' tabindex='0' aria-label='Explication du rang médian des intégrés' data-bs-toggle='tooltip' data-bs-placement='top' title='Moyenne des rangs médians de toutes les années et formations, pondérée par le nombre d&apos;intégrés. Le pourcentage est calculé pour chaque formation, concours et année, puis moyenné de la même façon.'></i></th>"
		. "<th>Dernier intégré&nbsp;<i class='bi bi-info-circle-fill' tabindex='0' aria-label='Explication du rang du dernier intégré' data-bs-toggle='tooltip' data-bs-placement='top' title='Moyenne des rangs du dernier intégré disponibles et cohérents, pondérée par le nombre d&apos;intégrés. Affichée si ces données couvrent au moins 90 % des intégrés retenus. Le pourcentage est calculé pour chaque formation, concours et année, puis moyenné de la même façon.'></i></th>"
		. "<th>Places par an&nbsp;<i class='bi bi-info-circle-fill' tabindex='0' aria-label='Explication du nombre de places par an' data-bs-toggle='tooltip' data-bs-placement='top' title='Total des places de toutes les formations et tous les statuts, divisé par le nombre d&apos;années retenues.'></i></th>"
		. "<th>Intégrés par an&nbsp;<i class='bi bi-info-circle-fill' tabindex='0' aria-label='Explication du nombre d’intégrés par an' data-bs-toggle='tooltip' data-bs-placement='top' title='Total des intégrés de toutes les formations et tous les statuts, divisé par le nombre d&apos;années retenues.'></i></th></tr></thead><tbody>";
	foreach ($lignes as $ligne) {
		$peu = ((int) $ligne['Integres'] < INTEGRES_MINIMUM);
		echo "<tr" . ($peu ? " class='text-secondary'" : "") . ">";
		echo "<td><strong>" . escapeHtml(strtoupper($ligne['Filiere'])) . "</strong><br><small class='text-secondary'>" . escapeHtml(str_replace(' ; ', ' · ', (string) $ligne['Concours'])) . "</small>"
			. ($peu ? " <i class='bi bi-exclamation-triangle' title='Moins de " . INTEGRES_MINIMUM . " intégrés : valeur peu représentative.'></i>" : "") . "</td>";
		echo "<td style='text-align:right'>" . formaterRangSurInscrits($ligne['RangMedianMoyen'], $ligne['InscritsMoyen'], $ligne['RatioMedian']) . "</td>";
		echo "<td style='text-align:right'>" . formaterRangSurInscrits($ligne['RangDernierMoyen'], $ligne['InscritsMoyen'], $ligne['RatioDernier']) . "</td>";
		echo "<td style='text-align:center'>" . moyenneParAn($ligne['Places'], $ligne['Annees']) . "</td>";
		echo "<td style='text-align:center'>" . moyenneParAn($ligne['Integres'], $ligne['Annees']) . "</td>";
		echo "</tr>";
	}
	echo "</tbody></table></div>";
	echo "<p class='small text-secondary mb-0'>Moyennes sur toutes les années publiées (rangs pondérés par les intégrés). Places et intégrés sont ramenés à une moyenne par année. Les données sans rang médian sont exclues. "
		. "<strong>Ces pourcentages ne sont pas directement comparables d'une filière à l'autre</strong> : les candidats et les concours diffèrent, "
		. "et le nombre d'inscrits aussi. Ils indiquent où se situent les intégrés dans la liste de leur concours, pas une probabilité d'admission.</p>";
	echo "</section>";
}
