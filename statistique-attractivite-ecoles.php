<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Découvrez l'attractivité des écoles d'ingénieurs après prépa selon DAUR : un classement fondé sur les préférences des candidats.">
        <!-- Canonical fixe: tri géré côté client, une seule URL canonique. -->
        <link rel="canonical" href="https://loic.website/CPGE/statistique-attractivite-ecoles.php" />

    <?php
        include "php/favicon.php";
    ?>
    <title>Attractivité des écoles d'ingénieurs</title>
    <?php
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

    <?php
        include "php/controleParametre.php";
        include "php/fonctionConcours.php";
        $retourListe = urlPageNavigation(basename(__FILE__), $_GET);

        // récupération des données
        try {
            $db = openDatabase();

            $sql = "SELECT
                        Formation,
                        Effectif,
                        Attractivite,
                        Rang
                    FROM Attractivite";
            $result = $db->query($sql);
        } catch (PDOException $e) {
            // table missing or other error
            $msg = $e->getMessage();
            if (stripos($msg, 'attractivite') !== false && stripos($msg, 'doesn\'t exist') !== false) {
                echo "<div class='container alert alert-danger' style='margin-top:80px;'>";
                echo "Table <strong>Attractivite</strong> introuvable&nbsp;!<br/>";
                echo "Importez le fichier <code>data/Attractivité/Attractivite.sql</code> dans la base <code>cpge</code>.<br/>";
                echo "(utilisez phpMyAdmin ou la ligne de commande MySQL.)";
                echo "</div>";
                exit;
            }
            die('Erreur connexion base : ' . $e->getMessage());
        }
    ?>

    <nav class="container" style='margin-top:80px;' aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="statistique-admission-ecole-d-ingenieur-cpge-post-prepa.php">
                <i class="bi bi-house-door-fill"></i>
            </a>
        </li>
        <li class="breadcrumb-item">Palmarès</li>
        <li class="breadcrumb-item active" aria-current="page">Attractivité</li>
      </ol>
    </nav>

    <header class="container">
        <h1 class="h3"><i class="bi bi-clipboard2-heart"></i>&nbsp;&nbsp;&nbsp;Attractivité des écoles d'ingénieurs post prépa<br><small>(du site <a href="https://www.daur-rankings.com" target="_blank" rel="noopener">DAUR</a>)</small></h1>
        <br/>
    
		<p>
		  <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#detail" onclick="changerTexte(this)">
			+  Voir l'explication
		  </button>
		</p>
		
		<div class="collapse" id="detail" style="margin-left:20px;">
			<p>
                Pour établir le score d'attractivité, le site DAUR a analysé les désistements de 385 formations dans 177 écoles. Les données anlysées sont celles des concours 2024.<br>
                Le score d’attractivité représente la préférence entre paires d’écoles. Ce qui est analysé n’est pas la sélectivité brute d’une école, mais le fait que, lorsqu’un étudiant a le choix entre deux écoles, il choisit l’une plutôt que l’autre.
                Les explications détaillées de la méthodologie et des résultats sont disponibles dans le très bon article de DAUR : <a href="https://www.daur-rankings.com/blog/attractivity-engineering-2025" target="_blank" rel="noopener">https://www.daur-rankings.com/blog/attractivity-engineering-2025</a><br> 
            </p>
			<br>
		</div>
    </header>

    <main class="container">
        <table id="tableau-attractivite">
            <caption style='caption-side:top;'><small>Double cliquer &nbsp;<i class='bi bi-cursor-fill' aria-hidden='true'></i>&nbsp; sur une ligne pour voir le détail de cette école.
            <br>Cliquer sur le bouton pour télécharger le tableau au format CSV : </small><button type="button" class="btn btn-secondary btn-sm" onclick="tableToCSV('#tableau-attractivite','rang;formation;effectif;attractivité')"><i class="bi bi-download"></i> csv</button></caption>
            <thead class="text-center">
                <tr>
                    <th>&nbsp;Rang&nbsp;
                        <br><i class='bi bi-info-circle-fill' data-bs-toggle='tooltip' data-bs-html='true' title='Les formations qui ont le même score d&apos;attractivité on le même rang.'></i>
                    </th>
                    <th>&nbsp;<button id="ecole" type="button" class="btn btn-secondary btn-sm" title="Trier par école" onclick="triEcole()">&darr;</button>&nbsp;&nbsp;Formation&nbsp;
                        <br><i class='bi bi-info-circle-fill' data-bs-toggle='tooltip' data-bs-html='true' title='Une même école peut offrir plusieurs formations, par exemple en statut étudiant ou en apprentissage. Ce sont les formations qui sont évaluées et non pas seulement l&apos;école.'></i>
                    </th>
                    <th>&nbsp;<button id="effectif" type="button" class="btn btn-secondary btn-sm" title="Trier par effectif" onclick="triEffectif()">&darr;</button>&nbsp;&nbsp;Effectif&nbsp;
                        <br><i class='bi bi-info-circle-fill' data-bs-toggle='tooltip' data-bs-html='true' title='Les effectifs sont ceux aux concours 2024.'></i>
                    </th>
                    <th>&nbsp;<button id="attr" type="button" class="btn btn-secondary btn-sm" title="Trier par attractivité" onclick="triAttractivite()">&darr;</button>&nbsp;&nbsp;Attractivité&nbsp;
                        <br><i class='bi bi-info-circle-fill' data-bs-toggle='tooltip' data-bs-html='true' title='Le score d’attractivité mesure la préférence relative entre écoles en observant laquelle est choisie lorsqu’un étudiant est admis dans plusieurs, plutôt que leur sélectivité intrinsèque.'></i>
                    </th>
                </tr>
            </thead>
            <tbody>
            <?php
                while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                    extract($row);
                    // utiliser la fonction qui extrait le nom d'école adapté pour la recherche
                    echo '<tr ondblclick="zoom(&apos;'.supprimerApostrophe(extraireNomEcolePourRecherche($Formation)).'&apos;)" title="Double-cliquer sur la ligne pour afficher le détail">';
                    echo "<td style='text-align:center'>" . escapeHtml($Rang) . "</td>";
                    echo "<td style='padding-left:10px'><a href='detail-resultat-admission-par-ecole.php?origine=attractivite&amp;retour=" . rawurlencode($retourListe) . "&amp;ecole=" . rawurlencode(extraireNomEcolePourRecherche($Formation)) . "'><strong>" . escapeHtml($Formation) . "</strong></a></td>";
                    echo "<td style='text-align:center'>" . escapeHtml($Effectif) . "</td>";
                    echo "<td style='text-align:center'>" . escapeHtml($Attractivite) . "</td>";
                    echo "</tr>";
                }
            ?>
            </tbody>
        </table>
        <div class="text-center mt-2">
            <br>
            <a href="#hautdepage" class="btn btn-primary btn-sm"><i class="bi bi-arrow-up"></i> Haut de page</a>
        </div>
    </main>

    <footer style='margin-top:40px; margin-bottom:80px;'>&nbsp;</footer>

    <?php
        include "php/librairie.php";
    ?>

<!-- activation tooltip Bootstrap 5 -->
   	<script>
			var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
			var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
				return new bootstrap.Tooltip(tooltipTriggerEl)
			})		
	</script>

    <script>
        let etatTri = {
            colonne: null,
            direction: 'desc'
        };

        function majIndicateursTri(colonneActive, direction) {
            const correspondance = {
                ecole: 'ecole',
                effectif: 'effectif',
                attractivite: 'attr'
            };

            Object.values(correspondance).forEach(idBouton => {
                const bouton = document.getElementById(idBouton);
                if (!bouton) return;

                bouton.textContent = '↓';
                bouton.classList.remove('btn-primary');
                bouton.classList.add('btn-secondary');
            });

            const idActif = correspondance[colonneActive];
            const boutonActif = idActif ? document.getElementById(idActif) : null;
            if (!boutonActif) return;

            boutonActif.textContent = direction === 'asc' ? '↑' : '↓';
            boutonActif.classList.remove('btn-secondary');
            boutonActif.classList.add('btn-primary');
        }

        // pour zoomer sur une école
        function zoom(ecole) {
            <?php
                    echo "window.location.href=NavigationRetour.urlDestination('detail-resultat-admission-par-ecole.php?origine=attractivite&ecole=' + encodeURIComponent(ecole));";
            ?>
        }

        // Tri local du tableau sans rechargement de page
        function trierTableau(colonne) {
            const tbody = document.querySelector('#tableau-attractivite tbody');
            const lignes = Array.from(tbody.querySelectorAll('tr'));

			let direction;
			if (etatTri.colonne === colonne) {
				direction = etatTri.direction === 'asc' ? 'desc' : 'asc';
			} else {
				direction = (colonne === 'ecole') ? 'asc' : 'desc';
			}
			etatTri = {
				colonne: colonne,
				direction: direction
			};
			majIndicateursTri(colonne, direction);

            lignes.sort((a, b) => {
                let valeurA, valeurB;

                if (colonne === 'ecole') {
                    valeurA = a.cells[1].textContent.trim();
                    valeurB = b.cells[1].textContent.trim();
					const comparaison = valeurA.localeCompare(valeurB, 'fr');
					return direction === 'asc' ? comparaison : -comparaison;
                } else if (colonne === 'effectif') {
                    valeurA = parseInt(a.cells[2].textContent) || 0;
                    valeurB = parseInt(b.cells[2].textContent) || 0;
					return direction === 'asc' ? (valeurA - valeurB) : (valeurB - valeurA);
                } else if (colonne === 'attractivite') {
                    valeurA = parseFloat(a.cells[3].textContent) || 0;
                    valeurB = parseFloat(b.cells[3].textContent) || 0;
					return direction === 'asc' ? (valeurA - valeurB) : (valeurB - valeurA);
                }
            });

            lignes.forEach(ligne => tbody.appendChild(ligne));
        }

        function triEcole() {
            trierTableau('ecole');
        }
        function triEffectif() {
            trierTableau('effectif');
        }
        function triAttractivite() {
            trierTableau('attractivite');
        }

        document.addEventListener('DOMContentLoaded', () => {
            var parametres = new URLSearchParams(window.location.search);
            var colonne = parametres.get('tri');
            if (!['ecole', 'effectif', 'attractivite'].includes(colonne)) colonne = 'attractivite';
            var direction = parametres.get('direction') === 'asc' ? 'asc' : 'desc';
            etatTri = {
                colonne: colonne,
                direction: direction === 'asc' ? 'desc' : 'asc'
            };
            trierTableau(colonne);
        });
        NavigationRetour.configurer(function () {
            return { tri: etatTri.colonne, direction: etatTri.direction };
        });

  		// pour changer le texte et le symbole du bouton détail
		function changerTexte(bouton) {
			if (bouton.innerText.indexOf("Voir") == -1) {
				bouton.innerText = "+  Voir l'explication";
			} else {
				bouton.innerText = "-  Masquer l'explication";
			}
		}
    </script>

    <script src="js/tableToCSV.js"></script>

  </body>
</html>