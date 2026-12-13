# Statistiques d'admission aux écoles d'ingénieurs après une CPGE scientifique

Ce dépôt présente le projet et son fonctionnement :

**https://loic.website/CPGE/statistique-admission-ecole-d-ingenieur-cpge-post-prepa.php**

Ce site aide les étudiants des classes préparatoires scientifiques à comparer les écoles d'ingénieurs accessibles après les concours.

L'objectif est de rassembler dans une même interface des données provenant de différentes sources afin de permettre aux étudiants d'explorer les possibilités d'admission en fonction de leur filière de CPGE, de leur spécialité et de leur rang.

---

## Contenu du site

Le site permet notamment de consulter :

- les statistiques d'admission aux écoles d'ingénieurs,
- les rangs des derniers intégrés lorsque cette information est disponible,
- les données par année,
- les résultats selon la filière de CPGE,
- les spécialités proposées par les écoles,
- différents classements d'écoles,
- des statistiques permettant de comparer les écoles et les spécialités,
- les salaires des diplômés des écoles d'ingénieurs entre 12 et 30 mois après l'obtention de leur diplôme.

Les données d'admission actuellement disponibles couvrent les années **2016 à 2025**.

---

## Sources des données

Les données présentées sur le site sont recueillies auprès de différentes sources publiques.

### Données d'admission

Les statistiques d'admission proviennent principalement du **Service des Concours des Écoles d'Ingénieurs (SCEI)**.

Elles sont complétées, lorsque cela est possible, par les rapports et documents publiés par les différents concours, notamment :

- Concours Polytechnique,
- Concours CentraleSupélec,
- Concours Mines-Ponts,
- Concours Mines-Télécom,
- Concours Agro-Veto-Bio.

### Classements

Le site peut également utiliser des données provenant de différents classements publiés dans la presse ou par des organismes spécialisés.

Ces classements sont utilisés comme indicateurs complémentaires et ne constituent pas des données d'admission.

### Données sur les écoles

Les informations relatives aux écoles et à leurs spécialités sont recueillies à partir des informations publiques disponibles sur les sites Web des écoles.

Certaines données sur les écoles et leurs diplômes sont issues des données certifiées de la CTI (Commission des Titres d'Ingénieur).

### Données d'insertion et de salaire

Les données relatives au salaire des diplômés proviennent du dispositif **InserSup** du Ministère de l'Enseignement Supérieur. Elles permettent de consulter les salaires observés entre 12 et 30 mois après l'obtention du diplôme.

Toutes ces données sont présentées comme des indicateurs statistiques : elles peuvent varier selon l'année, la formation, la situation des diplômés et le périmètre de la source.

---

## Traitement des données

Les données provenant des différentes sources ne sont pas toujours présentées sous une forme homogène.

Elles sont donc :

1. collectées,
2. vérifiées,
3. normalisées lorsque cela est nécessaire (notamment le nom du concours et de l'école),
4. intégrées dans une base de données MySQL,
5. utilisées par les scripts PHP du site pour produire les tableaux, statistiques et outils de recherche.

**Le site n'est pas un site officiel de SCEI, des concours ou des écoles.**

---

## Mise à jour

Les données sont mises à jour chaque année après la publication des résultats des concours et des informations nécessaires à leur exploitation.

Les nouvelles données sont ensuite intégrées à la base MySQL et publiées sur le site.

La date de mise à jour peut varier selon la disponibilité des différentes sources.

---

## Organisation du dépôt

```text
.
├── css/                    # Feuilles de style
├── image/                  # Images utilisées par le site
├── icon/                   # Icônes
├── js/                     # JavaScript
├── mySQL/                  # Structure et données de la base MySQL
├── php/                    # Scripts PHP
├── *.php                   # Pages principales du site
├── README.md
└── LICENSE.md
```

### `mySQL/`

Ce répertoire contient les éléments nécessaires à la constitution de la base de données utilisée par le site.

Les données y sont organisées par tables et/ou fichiers d'importation SQL.

### `php/`

Ce répertoire contient les scripts PHP utilisés pour accéder aux données et générer les différentes fonctionnalités du site.

---

## Technologies utilisées

Le site repose principalement sur :

- **PHP**
- **MySQL**
- **HTML / CSS**
- **JavaScript**
- **Bootstrap**

Bootstrap est utilisé pour la mise en page et les composants d'interface. Certaines fonctionnalités dynamiques utilisent des appels AJAX en JavaScript afin de charger les données sans recharger toute la page.

---

## Installation

Le site a été développé pour fonctionner avec un serveur web disposant de PHP et d'un serveur MySQL. Les versions utilisées pour la production sont PHP 8.3 et MySQL 5.5 ou supérieur.

Pour reproduire le site :

1. installer un serveur web avec PHP ;
2. installer MySQL ;
3. créer une base de données, par exemple `cpge` ;
4. importer `mySQL/cpge - tables.sql` ;
5. importer les fichiers `*- data.sql` présents dans `mySQL/` ;
6. importer `mySQL/cpge - views.sql` en dernier ;
7. placer les fichiers du site dans le répertoire utilisé par le serveur web ;
8. copier `php/config.example.php` vers `php/config.local.php` et renseigner les paramètres de connexion à MySQL.

Dans `php/config.local.php`, renseignez le DSN (hôte, nom de la base et jeu de caractères), l'utilisateur et le mot de passe MySQL. Ce fichier est ignoré par Git : ne le commitez pas et ne renseignez jamais d'identifiants réels dans `php/config.example.php`. Chaque environnement dispose de son propre fichier de configuration.

L'utilisateur MySQL doit disposer des droits nécessaires sur la base installée. Si la base ne s'appelle pas `cpge`, adaptez le DSN et les commandes d'importation. Pour MAMP, indiquez si nécessaire l'adresse et le port MySQL configurés dans MAMP (par exemple `host=127.0.0.1;port=8889`). Avant de déployer le code, créez aussi `php/config.local.php` sur le serveur avec ses propres identifiants. Le compte exécutant PHP doit pouvoir lire ce fichier, sans que son contenu soit accessible aux visiteurs.

Pour activer Google Analytics, renseignez `google_analytics_id` dans ce même fichier. Laissez cette valeur vide pour désactiver Analytics, par exemple en local. L'identifiant configuré est visible par les visiteurs dans le code de la page : ce n'est pas un secret.

Cette configuration est utilisée par `openDatabase()` pour le site. Les scripts de maintenance `php/loadInserSup.php`, `php/loadSalaire.php` et `php/miseAJourSiteEcole.php` ont leur propre connexion et leur propre configuration.

La vue SQL utilise `USER` comme `DEFINER`. Cet utilisateur doit donc exister au moment de l'import de `mySQL/cpge - views.sql`, ou la clause `DEFINER` doit être adaptée à l'utilisateur choisi.

---

## Données et responsabilité

Ce projet est un outil indépendant.

Les données présentées sont issues de sources publiques et peuvent contenir des erreurs, des changements de définition ou des différences de méthode entre les années et les sources.

En cas de divergence, les publications officielles de l'organisme ayant produit la donnée doivent être considérées comme la référence.

Le site ne constitue pas une garantie sur les possibilités d'admission d'un candidat.

Les statistiques historiques permettent d'éclairer une décision d'orientation, mais ne permettent pas de prévoir avec certitude les résultats d'un futur concours.

---

## Code source

Le code source et les données nécessaires au fonctionnement du site sont publiés sur GitHub dans un souci de transparence et de reproductibilité.

Le dépôt permet notamment de consulter :

- le code PHP ;
- la structure de la base MySQL ;
- les données utilisées par le site ;
- les fichiers nécessaires à leur intégration.

---

## Licence

Voir le fichier [`LICENSE.md`](LICENSE.md).

Les données provenant de sources tierces restent soumises aux conditions et droits applicables à leurs sources respectives.

---

## Auteur

Projet personnel réalisé et maintenu bénévolement par Loïc.

Site :

https://loic.website/CPGE/statistique-admission-ecole-d-ingenieur-cpge-post-prepa.php
