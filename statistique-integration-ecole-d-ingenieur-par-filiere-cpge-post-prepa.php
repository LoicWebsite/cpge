<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Critères pour les statistiques SCEI d'admissions par filière aux écoles d'ingénieurs post prépa CPGE">
		<!-- Canonical fixe: page de formulaire/critères. -->
		<link rel="canonical" href="https://loic.website/CPGE/statistique-integration-ecole-d-ingenieur-par-filiere-cpge-post-prepa.php" />

	<?php
		// favicons générés par https://realfavicongenerator.net
		include "php/favicon.php";
	?>
    
    <title>Admissions en écoles d'ingénieurs : recherche par filière</title>
    
	<?php
		// styles nécessaires à l'application (bootstrap + fontawasome + ECN)
		include "php/style.php";
	?>
	
  </head>
  <body id="hautdepage">

	<?php
		include "php/menu.php";
	?>

	<?php
		// récupération-contrôle des paramètres
		include "php/controleParametre.php";
		
		// fonctions communes du site
		include "php/fonctionConcours.php";
	?>

	<nav class="container" style='margin-top:80px;' aria-label="breadcrumb">
	  <ol class="breadcrumb">
		<li class="breadcrumb-item">
			<a href="statistique-admission-ecole-d-ingenieur-cpge-post-prepa.php">
				<i class="bi bi-house-door-fill"></i>
			</a>
		</li>
		<li class="breadcrumb-item active" aria-current="page">Filière</li>
	  </ol>
	</nav>

	<header class="container">
		<h1 class="h3">
			<i class="bi bi-bank2"></i>
			&nbsp;&nbsp;&nbsp;Statistiques par filière et concours
		</h1>
		<br/>
	</header>

	<main id="questionnaire" class="container">

		<!-- formulaire -->
		<form name="critere" action="resultat-d-integration-ecole-d-ingenieur-par-filiere-cpge-post-prepa.php" method="GET" onsubmit="return controleSaisie();" onreset="return viderSelect();">

			<!-- critères -->
			<div class="border  bg-light p-2">
				<h2 class="h4" style="text-align:left;">1 - Saisissez vos critères de choix</h2>
				<br/>
		
				<!-- rang visé -->
<!-- 
				<div class="row">
					<div class="col-md-1">
					</div>
					<div class="col-md-3">
						<label for="rang" class="form-label">
							Rang visé :
							<i class="bi bi-info-circle-fill" data-bs-toggle="tooltip" data-bs-html="true" title="Le <strong>Rang visé</strong> sert à mettre en évidence les écoles dont le rang d'admission est supérieur à celui-ci.<br/>Pour les années 2018 à 2021 la comparaison est effectuée avec le <strong>Rang médian</strong>.<br/>Pour les années 2017 et 2016 la comparaison est effectuée avec le <strong>Rang du dernier appelé</strong>.<br/>Cette saisie est facultative."></i>
						</label>
					</div>
					<div class="col-md-7">
						<input id="rang" name="rang" type="number" min="0" max="5000" class="form-control" placeholder="indifférent">
					</div>
					<div class="col-md-1">
					</div>
				</div>
 -->

				<!-- année des statistiques -->
<!-- 				<br/> -->
				<div class="row">
					<div class="col-md-1">
					</div>
					<div class="col-md-3">
						Année de référence : 
						<i class="bi bi-info-circle-fill" data-bs-toggle="tooltip" data-bs-html="true" title="L'année de référence sert à afficher les résultats d'une année particulière.<br/><strong>'toutes'</strong> permet d'afficher toutes les années. C'est la valeur par défaut."></i>
					</div>
					<div class="col-md-7">	
						<div class="form-check form-check-inline">
							<input type="radio" id="all" name="reference" class="form-check-input" value="toutes" checked onchange="listerConcours(this.value,'','')">
							<label class="form-check-label" for="all">toutes</label>
						</div>
						<div class="form-check form-check-inline">
							<input type="radio" id="an2026" name="reference" class="form-check-input" value="2026" onchange="listerConcours(this.value,'','')">
							<label class="form-check-label" for="an2026">2026</label>
						</div>
						<div class="form-check form-check-inline">
							<input type="radio" id="an2025" name="reference" class="form-check-input" value="2025" onchange="listerConcours(this.value,'','')">
							<label class="form-check-label" for="an2025">2025</label>
						</div>
						<div class="form-check form-check-inline">
							<input type="radio" id="an2024" name="reference" class="form-check-input" value="2024" onchange="listerConcours(this.value,'','')">
							<label class="form-check-label" for="an2024">2024</label>
						</div>
						<div class="form-check form-check-inline">
							<input type="radio" id="an2023" name="reference" class="form-check-input" value="2023" onchange="listerConcours(this.value,'','')">
							<label class="form-check-label" for="an2023">2023</label>
						</div>
						<div class="form-check form-check-inline">
							<input type="radio" id="an2022" name="reference" class="form-check-input" value="2022" onchange="listerConcours(this.value,'','')">
							<label class="form-check-label" for="an2022">2022</label>
						</div>
						<div class="form-check form-check-inline">
							<input type="radio" id="an2021" name="reference" class="form-check-input" value="2021" onchange="listerConcours(this.value,'','')">
							<label class="form-check-label" for="an2021">2021</label>
						</div>
						<div class="form-check form-check-inline">
							<input type="radio" id="an2020" name="reference" class="form-check-input" value="2020" onchange="listerConcours(this.value,'','')">
							<label class="form-check-label" for="an2020">2020</label>
						</div>
						<div class="form-check form-check-inline">
							<input type="radio" id="an2019" name="reference" class="form-check-input" value="2019" onchange="listerConcours(this.value,'','')">
							<label class="form-check-label" for="an2019">2019</label>
						</div>
						<div class="form-check form-check-inline">
							<input type="radio" id="an2018" name="reference" class="form-check-input" value="2018" onchange="listerConcours(this.value,'','')">
							<label class="form-check-label" for="an2018">2018</label>
						</div>
						<div class="form-check form-check-inline">
							<input type="radio" id="an2017" name="reference" class="form-check-input" value="2017" onchange="listerConcours(this.value,'','')">
							<label class="form-check-label" for="an2017">2017</label>
						</div>
						<div class="form-check form-check-inline">
							<input type="radio" id="an2016" name="reference" class="form-check-input" value="2016" onchange="listerConcours(this.value,'','')">
							<label class="form-check-label" for="an2016">2016</label>
						</div>
					</div>
					<div class="col-md-1">
					</div>
				</div>

				<!-- filière -->
				<br/>
				<div class="row">
					<div class="col-md-1">
					</div>
					<div class="col-md-3">
						<label for="filiere" class="form-label">Filière<sup>*</sup> :</label>
					</div>
					<div class="col-md-7">
						<select class="form-select" id="filiere" name="filiere" onchange="listerConcours('',this.value,'');" required="required">
							<option id="toutes" value="" disabled selected hidden>sélectionner une filière</option>
							<?php
								// conexion à la base concours cpge
								try {
									$db = openDatabase();
								}
								catch(PDOException $erreur)	{
									die('Erreur connexion base : ' . $erreur->getMessage());
								}

								$sql = "SELECT Filiere FROM Filiere ORDER BY Filiere ASC";
								if ($debug) echo "SQL = " . $sql ."<br/>";
								try {
									$result = $db->prepare($sql);
									$result->execute();
									while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
										extract($row);
										echo "<option id='".escapeHtml($Filiere)."' value='".escapeHtml($Filiere)."'>".escapeHtml(strtoupper($Filiere))."</option>";
									}
								}
								catch(PDOException $erreur)	{
									echo "Erreur SELECT Filiere : " . $erreur->getMessage();
								}
								// fermeture de la base
								if (isset($result)) {$result->closeCursor();}
								$db = null;
							?>
						</select>
					</div>
					<div class="col-md-1">
					</div>
				</div>

				<!-- concours -->
				<br/>
				<div class="row">
					<div class="col-md-1">
					</div>
					<div class="col-md-3">
						<label for="concours" class="form-label">Concours :</label>
					</div>
					<div class="col-md-7">
						<select class="form-select" id="concours" name="concours" onchange="listerEcole('',this.value,'');">
						</select>
					</div>
					<div class="col-md-1">
					</div>
				</div>

				<!-- écoles -->
				<br/>
				<div class="row">
					<div class="col-md-1">
					</div>
					<div class="col-md-3">
						<label for="ecole" class="form-label">Ecole :</label>
					</div>
					<div class="col-md-7">
						<select class="form-select" id="ecole" name="ecole">
						</select>
					</div>
					<div class="col-md-1">
					</div>
				</div>
				<br/>

				<span style='font-style:italic;'><sup>*</sup><small>la sélection de la filière est obligatoire.</small></span>
			</div>

			<!-- validation du formulaire -->
			<br/><br/>
			<nav class="border bg-light p-2">
				<h2 class="h4" style="text-align:left;">2 - Visualiser les statistiques d'admissions</h2>

				<div class="text-center">
					<div class="d-flex flex-wrap justify-content-center gap-3 mt-1 mb-3">
						<div>
							<button type="submit" class="btn btn-primary">
								<i class="bi bi-table"></i>&nbsp; Voir les statistiques
							</button>
							<div><small class="text-muted">Tableau comparatif année par année</small></div>
						</div>
						<div>
							<button type="button" id="ficheEcole" class="btn btn-primary" disabled>
								<i class="bi bi-bank2"></i>&nbsp; Voir la fiche de l'école
							</button>
							<div><small class="text-muted">Classements, filières et spécialités<sup>*</sup></small></div>
						</div>
					</div>
				</div>
				<div class="text-center">
					<em>Effacer tous les critères pour recommencer une nouvelle recherche</em>
					<br/><button name="reset" type="reset" class="btn btn-info mt-1 mb-5">Effacer les critères</button>
				</div>
				<span style='font-style:italic;'><sup>*</sup><small>la sélection d'une école précise est obligatoire pour accéder à sa fiche.</small></span>
			</nav>
		</form>

	</main>

	<footer style='margin-top:40px; margin-bottom:80px;'>
		&nbsp;
	</footer>

	<?php
		// librairies javascript nécessaires à l'application (popper + bootstrap)
		include "php/librairie.php";
	?>

	<script>

 		window.onload = function () {
 		
 		// positionnement des select et radio à partir des paramètres passés à l'URL
 		<?php
//  			if (($rang <> "") and ($rang <> "0") and ($rang <> "aucun")) {echo "document.getElementById('rang').value = '" . $rang . "';\n";}
			if (($reference <> "") and ($reference <> "toutes")) {
				echo 'document.getElementById(' . encodeJs('an' . $reference) . ').checked = true;' . "\n";
			}

 			if (($filiere <> "") and ($filiere <> "toutes")) {
				echo 'document.getElementById(' . encodeJs($filiere) . ').selected = true;' . "\n";
				echo 'listerConcours(' 
					. encodeJs($reference) . ','
					. encodeJs($filiere) . ','
					. encodeJs($concours) . ','
					. encodeJs($ecole)
					. ');' . "\n";
 			}
 
 		?>
 		}
	</script>
	
	<!-- requêtes AJAX pour charger les concours et les écoles -->	
	<script>

		// chargement des concours pour l'année et la filière sélectionnée en appelant un script sur le serveur via AJAX
		function listerConcours(anChoisi, filiereChoisi, concoursChoisi, ecoleChoisi) {

			// récupérer la filière si pas passée en paramètre
			if (!filiereChoisi) filiereChoisi = document.getElementById('filiere').value || '';

			// récupérer l'année si pas passée en paramètre
			if (!anChoisi) {
				const radios = document.getElementsByName('reference');
				for (let radio of radios) {
					if (radio.checked) {
						anChoisi = radio.value;
						break;
					}
				}
				if (!anChoisi) anChoisi = 'toutes';
			}

			// si aucune filière sélectionnée → pas d'appel AJAX
			if (!filiereChoisi) return;

			// remise à blanc du message d'erreur
			const filiereSelect = document.getElementById('filiere');
			filiereSelect.setCustomValidity('');
			filiereSelect.reportValidity();

			const httpRequest = new XMLHttpRequest();
			if (!httpRequest) {
				alert('Impossible de créer une instance de XMLHTTP');
				return;
			}

			httpRequest.onreadystatechange = function() {
				if (httpRequest.readyState === 4) {
					if (httpRequest.status === 200) {
						const listeConcours = document.getElementById('concours');
						const listeEcole = document.getElementById('ecole');

						listeConcours.options.length = 0;
						listeEcole.options.length = 0;

						try {
							// parser JSON
							let lesConcours = JSON.parse(httpRequest.responseText);

							if (!lesConcours.options) return;

							let indexConcours = 0;
							lesConcours.options.forEach((option, i) => {
								listeConcours.add(new Option(option.text, option.value), null);
								if (concoursChoisi && option.text === concoursChoisi) indexConcours = i;
							});

							listeConcours.options[indexConcours].selected = true;
							listerEcole(anChoisi, listeConcours.options[indexConcours].value, ecoleChoisi || '');

						} catch (erreur) {
							console.error('Erreur parsing JSON', erreur, httpRequest.responseText);
						}

					} else {
						console.error('Erreur AJAX', httpRequest.status, httpRequest.statusText);
					}
				}
			};

			//console.log(`requête=php/lireConcours.php?filiere=${encodeURIComponent(filiereChoisi)}&an=${encodeURIComponent(anChoisi)}`);
			httpRequest.open("GET", `php/lireConcours.php?filiere=${encodeURIComponent(filiereChoisi)}&an=${encodeURIComponent(anChoisi)}`, true);
			httpRequest.send();
		}

		// chargement des écoles pour le concours sélectionné en appelant un script sur le serveur via AJAX
		function listerEcole(anChoisi, concoursChoisi, ecoleChoisi) {
			// récupération de la filière sélectionnée
			let filiereChoisi = document.getElementById('filiere').value || '';

			// si aucune filière sélectionnée, on ne fait rien
			if (!filiereChoisi || filiereChoisi === 'toutes') {
				//console.log("Aucune filière sélectionnée → pas d’appel au script PHP.");
				return;
			}

			// récupération de l'année si elle n'est pas passée en paramètre
			if (!anChoisi) {
				let radios = document.getElementsByName('reference');
				for (let i = 0; i < radios.length; i++) {
					if (radios[i].checked) {
						anChoisi = radios[i].value;
						break;
					}
				}
				if (!anChoisi) anChoisi = 'toutes';
			}

			// valeur par défaut pour concoursChoisi
			if (!concoursChoisi) concoursChoisi = 'tous';

			// création de la requête AJAX
			const httpRequest = new XMLHttpRequest();
			if (!httpRequest) {
				alert('Abandon :( Impossible de créer une instance de XMLHTTP pour les écoles');
				return false;
			}

			httpRequest.onreadystatechange = function() {
				// requête terminée et réussie
				if (httpRequest.readyState === 4) {
					if (httpRequest.status === 200) {
						const listeEcole = document.getElementById('ecole');
						listeEcole.options.length = 0; // on vide la liste

						try {
							const ecoles = JSON.parse(httpRequest.responseText);

							// vérifier que le JSON contient bien un tableau d'options
							if (!ecoles || !Array.isArray(ecoles.options)) {
								console.warn("Réponse JSON inattendue :", httpRequest.responseText);
								return;
							}

							let indexEcole = 0;
							ecoles.options.forEach((option, index) => {
								listeEcole.add(new Option(option.text, option.value), null);
								if (option.text === ecoleChoisi) {
									indexEcole = index;
								}
							});

							listeEcole.options[indexEcole].selected = true;

						} catch (erreur) {
							console.error("Erreur JSON parse :", erreur, httpRequest.responseText);
						}

					} else {
						console.error("Erreur AJAX : statut HTTP " + httpRequest.status);
					}
				}
			};

			const url = "php/lireEcole.php?filiere=" + encodeURIComponent(filiereChoisi)
					  + "&concours=" + encodeURIComponent(concoursChoisi)
					  + "&an=" + encodeURIComponent(anChoisi);

			//console.log("Requête =", url);
			httpRequest.open("GET", url, true);
			httpRequest.send();
		}

	</script>
	
	<!-- activation tooltip Bootstrap 5 -->
	<script>
			var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
			var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
				return new bootstrap.Tooltip(tooltipTriggerEl)
			})		
	</script>

    <script>

		//contrôle de saisie avant envoi du formulaire : au moins un des 2 champ renseigné
        function controleSaisie() {
            if (critere.filiere.value == 'toutes') {
                critere.filiere.setCustomValidity('Veuillez sélectionner une filière.');
				critere.filiere.reportValidity();
                return false;  // on bloque l'envoi du formulaire
            }
            else {
                critere.filiere.setCustomValidity('');
				critere.filiere.reportValidity();
				return true;  // on autorise l'envoi du formulaire
			}
        }

		// vider les select au reset du formulaire
        function viderSelect() {
			critere.concours.length = 0;
			critere.ecole.length = 0;
			return true;
		}
    </script>	

	<!-- accès direct à la fiche d'une école, seulement si une école précise est sélectionnée -->
	<script>
		(function () {
			var champEcole = document.getElementById('ecole');
			var bouton = document.getElementById('ficheEcole');

			function ecoleChoisie() {
				var valeur = champEcole.value;
				return valeur !== '' && valeur !== 'toutes';
			}

			function actualiser() {
				bouton.disabled = !ecoleChoisie();
			}

			champEcole.addEventListener('change', actualiser);

			// la liste des écoles est alimentée en AJAX après le choix de la filière et du concours
			new MutationObserver(actualiser).observe(champEcole, { childList: true });

			document.querySelector('button[name="reset"]').addEventListener('click', function () {
				setTimeout(actualiser, 0);
			});

			bouton.addEventListener('click', function () {
				if (!ecoleChoisie()) { return; }
				var url = 'detail-resultat-admission-par-ecole.php?ecole=' + encodeURIComponent(champEcole.value);
				var filiere = document.getElementById('filiere').value;
				if (filiere !== '' && filiere !== 'toutes') {
					url += '&filiere=' + encodeURIComponent(filiere);
				}
				window.location.href = NavigationRetour.urlDestination(url);
			});

			actualiser();
		})();
	</script>

  </body>
</html>