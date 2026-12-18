<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Choisissez votre école d'ingénieurs après une prépa : comparez les admissions SCEI, les spécialités, les classements et les salaires.">
		<link rel="canonical" href="https://loic.website/CPGE/statistique-admission-ecole-d-ingenieur-cpge-post-prepa.php" />

	<?php
		// favicons générés par https://realfavicongenerator.net
		include "php/favicon.php";
	?>
 
	<!-- Open Graph / Facebook / Discord / WhatsApp -->
	<meta property="og:type" content="website" />
	<meta property="og:url" content="https://loic.website/CPGE/statistique-admission-ecole-d-ingenieur-cpge-post-prepa.php" />
	<meta property="og:title" content="Choisir son école d'ingénieurs après une prépa (CPGE) | Statistiques SCEI" />
	<meta property="og:description" content="Comparez les statistiques d'admission (2016-2026), rangs du dernier admis, spécialités, classements, attractivité et salaires des écoles d'ingénieurs post-CPGE." />
	<meta property="og:locale" content="fr_FR" />
	<!-- Remplacez l'URL ci-dessous par une vraie image (format idéal : 1200x630 px) -->
	<meta property="og:image" content="https://loic.website/CPGE/image/cpge.jpg" />

	<!-- Twitter / X -->
	<meta name="twitter:card" content="summary_large_image" />
	<meta name="twitter:title" content="Choisir son école d'ingénieurs après une prépa (CPGE)" />
	<meta name="twitter:description" content="Comparez les admissions, classements, spécialités et salaires des écoles d'ingénieurs accessibles après une CPGE scientifique." />
	<meta name="twitter:image" content="https://loic.website/CPGE/image/cpge.jpg" />

	<!-- Schema.org JSON-LD -->
	<script type="application/ld+json">
	{
	"@context": "https://schema.org",
	"@graph": [
		{
		"@type": "WebSite",
		"@id": "https://loic.website/CPGE/#website",
		"url": "https://loic.website/CPGE/",
		"name": "Statistiques admissions en écoles d'ingénieurs (CPGE)",
		"description": "Outil gratuit et bénévole pour aider les étudiants en prépa scientifique à choisir leur école d'ingénieurs et préparer leurs vœux SCEI : statistiques d'admission, spécialités, classements, attractivité et salaires.",
		"inLanguage": "fr-FR",
		"author": {
			"@type": "Person",
			"name": "Loïc"
		}
		},
		{
		"@type": "Dataset",
		"@id": "https://loic.website/CPGE/#dataset",
		"name": "Statistiques d'admissions en écoles d'ingénieurs post-CPGE (2016-2026)",
		"description": "Données d'admission, rangs des derniers admis, spécialités, classements, attractivité, accessibilité et salaires des diplômés des écoles d'ingénieurs accessibles après une prépa scientifique (MP, PC, PSI, MPI, TSI, BCPST). Sources : SCEI, CTI et rapports des concours.",
		"url": "https://loic.website/CPGE/",
		"license": "https://creativecommons.org/licenses/by-nc-sa/4.0/",
		"inLanguage": "fr-FR",
		"temporalCoverage": "2016/2026",
		"isAccessibleForFree": true,
		"creator": {
			"@type": "Person",
			"name": "Loïc"
		},
		"keywords": [
			"CPGE",
			"prépa scientifique",
			"écoles d'ingénieurs",
			"SCEI",
			"statistiques d'admission",
			"rang du dernier admis",
			"classement écoles d'ingénieurs",
			"salaires ingénieurs"
		]
		}
	]
	}
	</script>

 	<style>
		ul {list-style-type: none;}
		.accueil-question {transition: border-color .2s, box-shadow .2s;}
		.accueil-question h3 {color: #483d8b;}
		.accueil-question p::before {content: "→ ";}
		.accueil-question p {text-align: left;}
		.accueil-question:hover, .accueil-question:focus-visible {
			border-color: #483d8b !important;
			box-shadow: 0 .25rem .75rem rgba(72, 61, 139, .15);
		}
 	</style>
    
    <title>Statistiques admissions en écoles d'ingénieurs</title>
    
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

	<header class="container" style='margin-top:90px;'>
		<h1>Choisir son école d'ingénieurs après une prépa scientifique</h1>
		<p class="lead text-center">Comparez les admissions, classements, spécialités et salaires des écoles d'ingénieurs.</p>
		<br/>
	</header>

	<main class="container">

		<section class="mb-5" aria-labelledby="titre-questions">
			<h2 id="titre-questions" class="h4 text-center mb-4">Que cherchez-vous ?</h2>
			<div class="row g-3 justify-content-center">
				<div class="col-md-6">
					<a class="accueil-question d-block h-100 p-3 p-md-4 border rounded bg-light text-dark text-decoration-none" href="statistique-integration-ecole-d-ingenieur-par-ecole-cpge-post-prepa.php">
						<h3 class="h5"><i class="bi bi-mortarboard-fill" aria-hidden="true"></i>&nbsp; Vous avez déjà une école en tête ?</h3>
						<p class="mb-0">Retrouvez ses admissions, ses spécialités et son accessibilité.</p>
					</a>
				</div>
				<div class="col-md-6">
					<a class="accueil-question d-block h-100 p-3 p-md-4 border rounded bg-light text-dark text-decoration-none" href="statistique-integration-ecole-d-ingenieur-par-specialite-cpge-post-prepa.php">
						<h3 class="h5"><i class="bi bi-diagram-3" aria-hidden="true"></i>&nbsp; Quelles écoles proposent la spécialité qui vous intéresse ?</h3>
						<p class="mb-0">Recherchez une école par spécialité ou domaine d'intérêt.</p>
					</a>
				</div>
				<div class="col-md-6">
					<a class="accueil-question d-block h-100 p-3 p-md-4 border rounded bg-light text-dark text-decoration-none" href="statistique-integration-ecole-d-ingenieur-par-filiere-cpge-post-prepa.php">
						<h3 class="h5"><i class="bi bi-bank2" aria-hidden="true"></i>&nbsp; Quels résultats pour votre filière et votre concours ?</h3>
						<p class="mb-0">Explorez les statistiques d'admission par filière, concours et année.</p>
					</a>
				</div>
				<div class="col-md-6">
					<a class="accueil-question d-block h-100 p-3 p-md-4 border rounded bg-light text-dark text-decoration-none" href="accessibilite-ecoles-ingenieur-par-filiere.php">
						<h3 class="h5"><i class="bi bi-funnel" aria-hidden="true"></i>&nbsp; Quelle est l'accessibilité des écoles dans un concours ?</h3>
						<p class="mb-0">Comparez les rangs des intégrés pour une filière et un concours.</p>
					</a>
				</div>
				<div class="col-md-6">
					<a class="accueil-question d-block h-100 p-3 p-md-4 border rounded bg-light text-dark text-decoration-none" href="paysage-specialites-ecoles-ingenieur.php">
						<h3 class="h5"><i class="bi bi-diagram-3" aria-hidden="true"></i>&nbsp; Quelles spécialités existent en école d'ingénieurs ?</h3>
						<p class="mb-0">Découvrez le panorama des domaines et des spécialités.</p>
					</a>
				</div>
				<div class="col-md-6">
					<a class="accueil-question d-block h-100 p-3 p-md-4 border rounded bg-light text-dark text-decoration-none" href="classement-ecole-d-ingenieur.php">
						<h3 class="h5"><i class="bi bi-clipboard-data" aria-hidden="true"></i>&nbsp; Vous souhaitez consulter les classements ?</h3>
						<p class="mb-0">Découvrez les classements des écoles d'ingénieurs.</p>
					</a>
				</div>
				<div class="col-md-6">
					<a class="accueil-question d-block h-100 p-3 p-md-4 border rounded bg-light text-dark text-decoration-none" href="statistique-attractivite-ecoles.php">
						<h3 class="h5"><i class="bi bi-clipboard2-heart" aria-hidden="true"></i>&nbsp; Quelles écoles les candidats préfèrent-ils ?</h3>
						<p class="mb-0">Découvrez l'attractivité des formations selon les choix des candidats admis dans plusieurs écoles (données 2024).</p>
					</a>
				</div>
				<div class="col-md-6">
					<a class="accueil-question d-block h-100 p-3 p-md-4 border rounded bg-light text-dark text-decoration-none" href="salaire-ingenieur-cpge-post-prepa.php">
						<h3 class="h5"><i class="bi bi-cash-stack" aria-hidden="true"></i>&nbsp; Quels salaires après une école d'ingénieurs ?</h3>
						<p class="mb-0">Consultez les salaires des diplômés en début de carrière.</p>
					</a>
				</div>
			</div>
		</section>

		<div id="actualite" class="container ancre mt-4 mb-5">
			<div class="border rounded bg-light p-3 p-md-4 mx-auto" style="max-width:800px;">
				<h2 class="h5 mb-3"><i class="bi bi-stars"></i>&nbsp;&nbsp;Nouveautés</h2>
				<ul class="mb-0 ps-4" style="list-style-type:disc;">
					<li class="mb-3">
						<strong>Accessibilité des écoles</strong><br/>
						Comparez l'<a href="accessibilite-ecoles-ingenieur-par-filiere.php">accessibilité des écoles par filière et concours</a>, puis consultez la fiche d'une école pour retrouver ses résultats détaillés.
					</li>
					<li class="mb-3">
						<strong>Recherche par spécialité</strong><br/>
						Trouvez les écoles d'ingénieurs <a href="statistique-integration-ecole-d-ingenieur-par-specialite-cpge-post-prepa.php">par spécialité ou domaine d'intérêt</a>. Essayez par exemple informatique, robotique, énergie, matériaux, data ou cybersécurité.
					</li>
					<li>
						<strong>Rang du dernier admis estimé</strong><br/>
						Pour les écoles et les concours qui ne le publient pas, le rang du dernier admis est désormais <a href="estimation-rang-dernier-integre-ecole-d-ingenieur.php">estimé de manière prudentielle</a>.
					</li>
				</ul>
			</div>
		</div>

		<section>

			<h2 class="h4">À quoi sert ce site ?</h2>
			<br/>
			<div>
				<p>Ce site vous aide à explorer les écoles d'ingénieurs accessibles après une CPGE et à préparer vos choix de vœux.</p>
				<p>Il rassemble les statistiques d'admission, les spécialités, les classements et les salaires des diplômés. Certains rangs du dernier admis sont estimés lorsqu'ils ne sont pas publiés.</p>
				<p>Les chiffres sont des repères pour vous informer, <strong>pas une garantie d'admission</strong>.</p>
			</div>
			<br/>
		</section>

		<section id="propos">
			<br/><br/>
			<h2 class='h4'>A propos</h2>
			<p>Je suis le père d'un étudiant en prépa. A force de discuter avec lui du classement de ses voeux dans SCEI, j'ai senti le besoin d'afficher les statistiques d'admissions de façon plus simple et plus accessible, en particulier depuis un smartphone.</p>
			<p>C'est l'objet de ce petit site que je partage maintenant de façon bénévole. En souhaitant qu'il aide (un peu) les préparationnaires à se renseigner sur les écoles possibles, et surtout à <strong>ne pas se censurer dans l'établissement des voeux SCEI</strong>. N'oubliez pas de faire : 
			<ul class="list-group">
				<li><span class="badge bg-primary rounded-pill">1</span>&nbsp;&nbsp;des voeux de <strong>rêves</strong> (il faut rêver et avoir de l'ambition),</li>
				<li><span class="badge bg-primary rounded-pill">2</span>&nbsp;&nbsp;des voeux <strong>réalistes</strong> (vos professeurs vous conseilleront bien),</li>
				<li><span class="badge bg-primary rounded-pill">3</span>&nbsp;&nbsp;et aussi des voeux de <strong>secours</strong> (on ne sait jamais, ce sont des concours).</li>
			</ul>
			<br/>
		</section>	

		<section id="sources">
			<br/>
			<h2 class='h4'>Sources des données et code source</h2>
			<p>Ce site est un projet personnel et bénévole. Dans un souci de transparence, le code source ainsi que les données utilisées pour construire les statistiques sont accessibles publiquement sur GitHub.</p>
			<p><a href="https://github.com/LoicWebsite/cpge/blob/main/README.md" target="_blank" rel="noopener noreferrer"><i class="bi bi-github"></i>&nbsp;&nbsp;Voir le code source et les données du site sur GitHub</a></p>
			<p>Les données proviennent notamment du SCEI, de la CTI, des rapports des concours et des publications des organismes de classement. Elles sont intégrées et mises en forme dans une base de données afin de permettre leur exploration sur le site.</p>
			<p>Les données d'admission couvrent les années 2016 à 2026. Les rangs des derniers admis sont complétés à partir des rapports des concours, mais leur disponibilité varie :</p>
			<ul class="ps-4" style="list-style-type:disc;">
				<li><strong>CentraleSupélec</strong> : le rang est connu de 2019 à 2022 pour les filières MP, PC, PSI et TSI. Il n'est plus publié dans le rapport du jury depuis 2023.</li>
				<li><strong>Mines-Ponts</strong> : le rang est connu depuis 2022 pour MP, PC et PSI, et depuis 2023 pour MPI.</li>
				<li><strong>Polytechnique et Mines-Télécom</strong> : le rang est connu pour toutes les filières.</li>
				<li><strong>BCPST (G2E, A ENV, A BIO et A PC BIO)</strong> : le rang est connu pour toutes les années.</li>
			</ul>
			<p>Pour les années 2016 et 2017, le SCEI publiait le rang du dernier candidat appelé. Pour certains concours, les rangs récents non publiés peuvent être <a href="estimation-rang-dernier-integre-ecole-d-ingenieur.php">estimés</a>.</p>
			<p>Les spécialités ont été recensées en 2026 à partir des sites des écoles.</p>
			<p>Les données sont mises à jour chaque année après la publication des résultats des concours, des rapports des jurys et des nouveaux classements.</p>
			<p>Merci à Marceau pour sa contribution sur l’accessibilité des écoles.</p>
			<br/>
		</section>

		<section id="contact">
			<br/>
			<h2 class='h4'>Contact</h2>
			<p>N'hésitez pas à me contacter par mail pour me faire part de vos remarques, suggestions, demandes d'évolution ou bug rencontré. Je m'efforcerai de traiter votre demande dans la mesure de mon temps disponible. Je vous remercie par avance.</p>
			<p><a href="mailto:contact@loic.website?subject=Demande&nbsp;d&apos;information&nbsp;concours&nbsp;CPGE"><i class="bi bi-envelope-fill">&nbsp;&nbsp;</i>Contactez-moi par email</a></p>
			<br/>
		</section>	
	
	</main>

	<footer style='margin-top:40px; margin-bottom:80px;'>
		&nbsp;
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

  </body>
</html>