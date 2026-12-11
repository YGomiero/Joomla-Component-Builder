# Joomla Component Builder (JCB) — contribution française

![Bannière Joomla Component Builder](https://raw.githubusercontent.com/joomengine/Joomla-Component-Builder/refs/heads/5.x/admin/assets/images/jcb-banner.jpg)

Ce fork de **Yann Gomiero** accueille la contribution communautaire française à [Joomla Component Builder](https://www.joomlacomponentbuilder.com). Le projet et les versions officielles restent maintenus par **Llewellyn van der Merwe / Vast Development Method**.

## Branche de développement : JCB 6.3.0-alpha1

**Préversion réservée aux essais.** Pour JCB stable et son pack français, consulter la branche [`6.x`](https://github.com/YGomiero/Joomla-Component-Builder/tree/6.x).

**[Télécharger le complément FR expérimental pour JCB 6.3.0-alpha1](https://github.com/YGomiero/Joomla-Component-Builder/releases/tag/fr-6.3.0.1-alpha1)**

**Limite constatée en intégration :** sans le plugin français, le chargement natif sélectionne bien le dossier français, mais une réponse GitHub `404: Not Found` non vide empêche ici le repli anglais. Le pack charge le document français existant du fork ; il ne corrige pas ce défaut du moteur amont.

La préversion `6.3.0.1-alpha1` du pack français est réservée exactement à JCB `6.3.0-alpha1`. Les prérequis, étapes d’installation et limites du pack stable ci-dessous restent applicables en choisissant le ZIP correspondant à l’alpha.

## Pack pour la version stable

Cette branche de développement contient **le code complet de JCB 6.3.0-alpha1**, synchronisé avec le commit officiel `dac8ea21d6969e706863026d3decd5a2746127c4`. Le README français et les sources du complément de traduction sont les ajouts communautaires de ce fork.

**[Télécharger le pack français pour JCB 6.2.1](https://github.com/YGomiero/Joomla-Component-Builder/releases/tag/fr-6.2.1.1-beta1)**

Le pack FR est une **bêta communautaire** pour une version stable de JCB. Il complète le composant officiel ; il ne le remplace pas. Il nécessite Joomla 6, JCB **6.2.1 exactement** et la langue française de l’administration.

1. Sauvegarder les fichiers et la base du site.
2. Installer JCB officiel 6.2.1 et le français pour l’administration Joomla.
3. Installer **`pkg-JCB-fr-FR-6.2.1.1-beta1.zip`** dans le gestionnaire d’extensions.
4. Vérifier le plugin de documentation française, les Documents d’aide et les onglets du tableau de bord.

Les archives « Source code » automatiques de GitHub contiennent les sources du tag ; le fichier `pkg-JCB-fr-FR…zip` joint à la release est le complément de traduction installable.

Le pack contient 40 fichiers de langue, les onze aides contextuelles standard, le Lisez-moi français et les titres d’onglets. Le tableau de bord charge la documentation du fork français. Les fiches personnalisées sont conservées. Les aides traduites en base ne sont pas multilingues. Les vidéos et le contenu du tableau d’annonces restent dans leur langue d’origine.

Traduction assistée et relecture partielle : certains textes codés directement dans JCB peuvent rester en anglais et les procédures historiques doivent être vérifiées selon leur version. Aucun serveur de mises à jour automatique du pack français n’est configuré. Consulter les notes de version pour les tests réalisés et les limites.

### Développement : JCB 6.3 alpha

La branche [`dev`](https://github.com/YGomiero/Joomla-Component-Builder/tree/dev) suit **JCB 6.3.0-alpha1** et inclut le chargement natif de la documentation selon la langue de l’administration. Une alpha reste une préversion, distincte de la stable 6.2.1. Utiliser uniquement le pack correspondant exactement à la version installée ; ne pas installer le pack 6.2.1 sur la 6.3 alpha.

Le [pack historique pour JCB 6.2.0](https://github.com/YGomiero/Joomla-Component-Builder/releases/tag/fr-6.2.0.4-beta4) reste disponible pour cette ancienne version.

- [Documentation française communautaire](https://github.com/YGomiero/jcb-documentation/tree/french-docs/french).
- [Proposition documentaire en amont](https://github.com/joomengine/jcb-documentation/pull/36).
- [Contribution au chargement multilingue](https://git.vdm.dev/joomla/Component-Builder/pulls/1333).
- [Versions officielles de JCB](https://git.vdm.dev/joomla/pkg-component-builder/releases).
- [Signaler un problème propre au pack français](https://github.com/YGomiero/Joomla-Component-Builder/issues).

## Présentation de JCB

JCB est un [composant pour Joomla](https://extensions.joomla.org/extension/component-builder/) destiné à créer et maintenir des extensions Joomla complètes. Il est lui-même construit avec JCB.

[Voir la démonstration historique « Hello World »](https://www.youtube.com/watch?v=IQfsLYIeblk&list=PLQRGFI8XZ_wtGvPQZWBfDzzlERLQgpMRE&index=45) : le projet existe depuis plus de dix ans.

JCB génère des composants, plugins et modules natifs, avec une compilation adaptée à la version Joomla ciblée. Le README amont de cette branche présente les cibles Joomla 3, 4 et 5 et la préparation à Joomla 6 ; consulter les versions officielles et leur documentation pour connaître les possibilités de la version utilisée. La compilation, les modèles de projets et la synchronisation Git forment une chaîne de développement et de maintenance des extensions.

Les [versions officielles et leurs sources](https://git.vdm.dev/joomla/pkg-component-builder/releases) sont publiées par le projet amont. Les mises à jour officielles utilisent le mécanisme de mise à jour des extensions Joomla. **Ce mécanisme est distinct de celui du pack français.**

## Principales fonctionnalités

- **Synchronisation avec l'éditeur de code** : récupérer la logique personnalisée d'un projet compilé et la réintégrer lors d'une nouvelle compilation.
- **Composants, plugins et modules** : générer des extensions natives et indépendantes.
- **Super Powers** : gérer visuellement des classes PHP avec espaces de noms, interfaces, classes abstraites et traits.
- **Joomla Powers** : référencer les classes Joomla au moyen de marqueurs dynamiques JPK adaptés à la version ciblée.
- **Modèles de projets** : démarrer à partir de composants de démonstration réutilisables et personnalisables.
- **Développement avec réintégration** : conserver les modifications grâce aux balises d'insertion et de remplacement.
- **Types de champs** : définir des champs Joomla réutilisables avec leurs contraintes, leur structure de stockage, leur sécurité et leur logique.
- **Vues d'administration, vues d'administration personnalisées et vues du site** : concevoir des interfaces structurées ou dynamiques.
- **Dynamic GET** : construire visuellement des requêtes SQL avec jointures et filtres.
- **Snippets, agencements, modèles et bibliothèques** : réutiliser des éléments HTML, CSS, JavaScript et PHP liés à l'interface.
- **Code personnalisé** : écrire une logique réutilisable avec marqueurs HTML/PHP et suivi de son intégration.
- **Compilation par version** : produire du code pour la cible choisie.
- **Gestion des packages** : importer et exporter des définitions, suivre les versions, synchroniser avec Git et distribuer les extensions.
- **Ligne de commande** : compiler avec les commandes natives exécutées par Joomla.
- **Serveurs de mise à jour** : préparer le mécanisme de mise à jour des extensions distribuées.

<details>
<summary>Afficher les fonctionnalités avancées présentées par le projet amont</summary>

### Architecture et logique

- Classes PHP avec espaces de noms : interfaces, traits, classes abstraites et finales, gérés dans l'interface.
- Résolution dynamique des classes Joomla via les marqueurs JPK selon la version.
- Compilation de composants, plugins et modules dans un processus commun.
- Prise en charge de plusieurs versions Joomla avec compilation spécifique à chaque cible.
- Injection conditionnelle de logique dans les modèles, vues et contrôleurs.
- Réutilisation des vues d'administration entre plusieurs composants.
- Construction visuelle de requêtes entre plusieurs tables avec Dynamic GET.
- Réintégration du code par insertion ou remplacement entre fichiers et base de données.
- Vues d'administration personnalisées permettant de définir la logique MVC.
- Vues du site pour l'affichage public et la logique personnalisée.
- Liaison des modèles entre les vues à l'aide de sous-formulaires et de sélecteurs dynamiques.
- Réutilisation des champs entre vues et composants.
- Conditions de visibilité des champs liées aux permissions.
- Distribution indépendante de vues et de leur logique pour réutilisation.

### Gestion des fichiers et du code

- Balises d'insertion et de remplacement pour conserver les personnalisations.
- Injection de code PHP et HTML par marqueurs.
- Synchronisation automatique des fichiers lors de la recompilation.
- Analyse inverse des constantes de langue pour retrouver leur texte.
- Suivi des lignes pour retrouver l'origine du code compilé.
- Export automatique des chaînes de langue des modèles et des vues.
- Classes d'aide et utilitaires statiques inclus par défaut.

### Réutilisation et modèles de projets

- Définitions de composants de démonstration pour le prototypage.
- Import et export des définitions au format JSON et via des dépôts Git.
- Types de champs partagés servant de modèles.
- Scripts propres à chaque champ lors de la lecture ou de l'enregistrement.
- Adaptation du type d'affichage d'un champ entre administration et configuration.

### Intégration à Joomla

- Permissions ACL par vue, champ et élément.
- Génération de la configuration Joomla à partir des champs.
- Prise en charge des catégories, étiquettes et champs personnalisés Joomla.
- Composants utilisables en ligne de commande.
- Intégration des serveurs de mise à jour Joomla.
- Compilation des chaînes de langue adaptée à la version.
- Publication distante vers des dépôts et flux de mise à jour personnalisés.

### Interface visuelle

- Construction d'agencements et réutilisation de mises en page.
- Construction de modèles avec personnalisations.
- Interface de gestion des snippets liés aux modèles et agencements.
- Points d'injection des champs dans les snippets de modèles et d'agencements.
- Rechargement dynamique lors d'un changement de sélection en JavaScript.
- Aide intégrée issue de la configuration.
- Menus d'administration personnalisés et menus du tableau de bord.

### Internationalisation

- Import et export Excel des chaînes de langue.
- Contrôle de la langue au niveau des champs.
- Indexation automatique des chaînes.
- Reconstitution des textes à partir des constantes de langue.
- Correspondance des clés de langue selon la version Joomla.
- Interface de modification du contexte des chaînes de langue.

### Packages et distribution

- Envoi d'un composant vers un dépôt Git.
- Compilation et création automatiques de tags pour les packages.
- Génération d'un journal des modifications à partir des commits.
- Définition des URL de mise à jour dans l'interface.
- Attribution d'identifiants de compilation selon les versions.

### Moteur de compilation

- Compilation rapide ; le README amont annonce moins de trente secondes pour de grands composants, sans garantie pour chaque environnement.
- Construction d'archives ZIP avec optimisation de la mémoire.
- Rapport récapitulatif après compilation.

### Code personnalisé

- Blocs réutilisables, insérables par leur clé.
- Détection des modifications et comparaison visuelle du code réutilisé.
- Association du code à plusieurs contextes.
- Injection dynamique de variables par marqueurs.
- Imbrication de code personnalisé.
- Points d'extension de compilation pour chaque bloc.
- Suivi des balises de réintégration dans le PHP et le HTML.

### Types de champs

- Règles définies dans l'interface : obligatoire, unique et valeur NULL autorisée.
- Génération du schéma de base de données à partir des paramètres des champs.
- Configuration du rendu selon le contexte : liste ou édition.

### Dynamic GET : requêtes SQL visuelles

- Conception de jointures complexes dans l'interface.
- Jeux de requêtes réutilisables.
- Conditions, regroupements et tris.
- Sélection d'un élément ou d'une liste.
- Génération de requêtes avec le constructeur natif de Joomla.

### Snippets, modèles, agencements et bibliothèques

- Snippets : blocs HTML réutilisables.
- Agencements : rendus PHP réutilisables.
- Modèles : vues de page associées aux vues du site ou d'administration personnalisées.
- Bibliothèques : ressources JavaScript/CSS associées aux vues.
- Choix entre diffusion locale et CDN.
- Envoi, récupération et réinitialisation via les dépôts.
- Initialisation des snippets, agencements et modèles depuis l'interface.

### Documentation et métadonnées

- Markdown et blocs de documentation PHPDoc.
- Historique des versions par entité.
- Documentation automatique de la structure d'un composant.

### Indicateurs

- Dernière compilation, taille, nombre de lignes et de champs.
- Compteurs de fichiers, dossiers et lignes.

</details>

## Démarrer avec le projet officiel

- **Téléchargements officiels** : [Versions publiées](https://git.vdm.dev/joomla/pkg-component-builder/releases) · [Développement J6](https://git.vdm.dev/joomla/pkg-component-builder/archive/6.x.zip) · [Développement J5](https://git.vdm.dev/joomla/pkg-component-builder/archive/5.x.zip) · [Développement J4](https://git.vdm.dev/joomla/pkg-component-builder/archive/4.x.zip).
- **Installation** : utiliser le gestionnaire d'extensions Joomla.
- **Docker** : utiliser les [images Docker officielles JCB](https://hub.docker.com/r/octoleo/joomengine).
- **Apprentissage** : [Prise en main officielle en anglais](https://github.com/joomengine/jcb-documentation/blob/master/english/README.md) · [Index officiel](https://github.com/joomengine/jcb-documentation/blob/master/english/index.md) · [Documentation française communautaire](https://github.com/YGomiero/jcb-documentation/tree/french-docs/french).

## Aide et communauté

- [Discussions GitHub](https://github.com/orgs/joomengine/discussions).
- [Signaler un problème dans JCB officiel](https://git.vdm.dev/joomla/Component-Builder/issues).
- [Documentation officielle](https://github.com/joomengine/jcb-documentation/blob/master/english/README.md).
- [Chaîne vidéo officielle](https://www.youtube.com/@OctoYou).
- [Ancienne chaîne vidéo — contenu historique](https://www.youtube.com/@Joomlamount).
- [Groupe Telegram](https://t.me/jcb_group) · [Annonces](https://t.me/Joomla_component_builder).
- [État des services](https://status.vdm.dev/status/jcb).
- [Signaler une vulnérabilité](https://www.vdm.io/report-security-issues).

## Pourquoi JCB est gratuit

JCB est développé par des développeurs pour des développeurs. Le projet vise à rendre le développement Joomla accessible aux indépendants comme aux grandes équipes, avec un code maintenable, évolutif et suivi en versions. Il fournit une plateforme de conception et de maintenance d'extensions complètes.

## Informations sur le composant

- **Organisation** : [Vast Development Method](https://dev.vdm.io).
- **Auteur** : [Llewellyn van der Merwe](mailto:joomla@vdm.io).
- **Composant et dépôt officiel** : [Component Builder](https://git.vdm.dev/joomla/Component-Builder).
- **Création** : 30 avril 2015.
- **Version de cette branche** : JCB 6.3.0-alpha1 ; compilation officielle du 25 novembre 2026. La version et la maturité du pack français sont indiquées séparément.
- **Licence** : GNU General Public License version 2 ou ultérieure ; voir LICENSE.txt.
- **Droits d'auteur** : Copyright (C) 2015 Vast Development Method. Tous droits réservés.

Créé avec [Joomla Component Builder](https://www.joomlacomponentbuilder.com).

## Contributeurs et soutien au projet

Ce projet existe grâce aux personnes qui contribuent au [projet Joomla Component Builder](https://github.com/joomengine/Joomla-Component-Builder).

[![Contributeurs](https://opencollective.com/Joomla-Component-Builder/contributors.svg?width=890&button=false)](https://github.com/joomengine/Joomla-Component-Builder/graphs/contributors)

### Soutiens financiers

Merci à toutes les personnes qui soutiennent le projet ! [Devenir soutien](https://opencollective.com/Joomla-Component-Builder#backer).

[![Soutiens sur Open Collective](https://opencollective.com/Joomla-Component-Builder/backers.svg?width=890)](https://opencollective.com/Joomla-Component-Builder#backers)

### Sponsors

Soutenez le projet en devenant sponsor. Votre logo pourra apparaître ici avec un lien vers votre site. [Devenir sponsor](https://opencollective.com/Joomla-Component-Builder#sponsor).

[![Sponsor](https://opencollective.com/Joomla-Component-Builder/sponsor/0/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/0/website)

[![Sponsor](https://opencollective.com/Joomla-Component-Builder/sponsor/1/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/1/website)

[![Sponsor](https://opencollective.com/Joomla-Component-Builder/sponsor/2/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/2/website)

[![Sponsor](https://opencollective.com/Joomla-Component-Builder/sponsor/3/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/3/website)

[![Sponsor](https://opencollective.com/Joomla-Component-Builder/sponsor/4/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/4/website)

[![Sponsor](https://opencollective.com/Joomla-Component-Builder/sponsor/5/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/5/website)

[![Sponsor](https://opencollective.com/Joomla-Component-Builder/sponsor/6/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/6/website)

[![Sponsor](https://opencollective.com/Joomla-Component-Builder/sponsor/7/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/7/website)

[![Sponsor](https://opencollective.com/Joomla-Component-Builder/sponsor/8/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/8/website)

[![Sponsor](https://opencollective.com/Joomla-Component-Builder/sponsor/9/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/9/website)

[![Sponsor](https://opencollective.com/Joomla-Component-Builder/sponsor/10/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/10/website)

[![Sponsor](https://opencollective.com/Joomla-Component-Builder/sponsor/11/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/11/website)

[![Sponsor](https://opencollective.com/Joomla-Component-Builder/sponsor/12/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/12/website)

[![Sponsor](https://opencollective.com/Joomla-Component-Builder/sponsor/13/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/13/website)

[![Sponsor](https://opencollective.com/Joomla-Component-Builder/sponsor/14/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/14/website)

[![Sponsor](https://opencollective.com/Joomla-Component-Builder/sponsor/15/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/15/website)

[![Sponsor](https://opencollective.com/Joomla-Component-Builder/sponsor/16/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/16/website)

[![Sponsor](https://opencollective.com/Joomla-Component-Builder/sponsor/17/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/17/website)

[![Sponsor](https://opencollective.com/Joomla-Component-Builder/sponsor/18/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/18/website)

[![Sponsor](https://opencollective.com/Joomla-Component-Builder/sponsor/19/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/19/website)

[![Sponsor](https://opencollective.com/Joomla-Component-Builder/sponsor/20/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/20/website)
