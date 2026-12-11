> Traduction française du fichier de présentation livré avec JCB 6.3.0-alpha1. Les fonctionnalités et indications ci-dessous reprennent celles de l’auteur ; elles ne constituent pas des tests supplémentaires de cette version française.

# Joomla Component Builder ([JCB](https://www.joomlacomponentbuilder.com))

![Bannière du générateur de composants](https://raw.githubusercontent.com/joomengine/Joomla-Component-Builder/refs/heads/5.x/admin/assets/images/jcb-banner.jpg "Component Builder")

Il s'agit d'un composant [Joomla 6.x](https://extensions.joomla.org/extension/component-builder/) de niveau professionnel, créé avec [Joomla Component Builder (JCB)](https://www.joomlacomponentbuilder.com), un moteur de développement avancé unique pour créer et maintenir des extensions Joomla complètes.

> 🎥 [Original... Démo rapide Hello World](https://www.youtube.com/watch?v=IQfsLYIeblk&list=PLQRGFI8XZ_wtGvPQZWBfDzzlERLQgpMRE&index=45), oui, JCB existe depuis plus d'une décennie.

JCB génère des composants, plugins et modules natifs Joomla pour Joomla 3.x, 4.x et 5.x - et est déjà préparé pour Joomla 6. Chaque projet compilé est adapté à la version spécifique sans avoir besoin de plugins de compatibilité ascendante. Avec une compilation intégrée prenant en compte les versions, une génération intelligente du code de base et une synchronisation de projets basée sur Git, JCB est bien plus qu'un générateur de code : c'est un **pipeline de développement full-stack pour les extensions Joomla**.

Vous pouvez installer ce composant facilement. La dernière version (**6.3.0-alpha1**) est disponible sur [Releases](https://git.vdm.dev/joomla/pkg-component-builder/releases) et mise à jour fréquemment avec un accès complet aux sources.

Les mises à niveau sont transparentes grâce au mécanisme de mise à jour des extensions intégré à Joomla.

---

## 🚀 Aperçu des fonctionnalités de base

Voici quelques-uns des pouvoirs clés apportés par JCB :

* 🔁 **Synchronisation IDE bidirectionnelle** - Récupérez la logique personnalisée des projets compilés et réintégrez-la lors de la reconstruction.
* 🧱 **Créez des composants, des plugins et des modules Joomla** - Entièrement natifs et compilés indépendamment.
* 🧠 **Super Powers (générateur de classes PHP)** - Créez visuellement des classes PHP abstraites avec espace de noms, interfaces et basées sur des traits.
* 🔌 **Joomla Powers** - Référencement intelligent des classes Joomla via des marqueurs de substitution dynamiques (JPK) qui s'adaptent aux versions de Joomla.
* 🗃️ **Génération du code de base** - Démarrez rapidement avec plus de 6 modèles de démonstration sélectionnés pour une utilisation ou une personnalisation instantanée.
* 🔂 **Développement aller-retour** - Ajoutez, mettez à jour et conservez les modifications dans le code compilé à l'aide de balises d'insertion/remplacement.
* 🔐 **Moteur de types de champs** - Planifiez des champs natifs Joomla réutilisables avec contraintes, sécurité, structure de base de données et logique.
* 🧬 **Vues d'administration, vues d'administration personnalisées et vues de site** - Conception à granularité fine pour les interfaces utilisateur backend/front-end structurées ou dynamiques.
* 🧮 **Dynamic GET Builder** - Concepteur de requêtes visuelles avancé pour les récupérations SQL croisées, riches en filtres et profondément jointes.
* 💡 **Extraits, mises en page, modèles et bibliothèques** - Modules partageables liés à une interface graphique pour une intégration HTML/CSS/JS réutilisable.
* 🧰 **Système de code personnalisé** - Écrivez la logique une fois et réutilisez-la n'importe où ; prise en charge complète des marqueurs de substitution et du suivi HTML et PHP.
* 🛠️ **Compilation multi-versions** - Compilez le code spécifique à la version pour J3, J4, J5 sans problème de compatibilité.
* 📦 **Gestion des packages** - Exportez/importez des modèles de composants, versionnez les compilations, synchronisez avec Git et distribuez des packages propres.
* 🖥️ **Intégration CLI** - Créez des commandes de manière native via un terminal à l'aide du exécuteur de commandes Joomla.
* 🌐 **Prise en charge du serveur de mise à jour** - Intégrez des mécanismes de mise à jour personnalisés pour les extensions après le déploiement.

<details>
<summary>📚 Voir plus de 80 fonctionnalités avancées supplémentaires</summary>
### 🧩 Architecture et logique de base

* 🧠 **Super Pouvoirs** : classes PHP avec espace de noms (interfaces, traits, résumés, finales) gérées depuis l'interface graphique
* 🔌 **Joomla Powers** : résolution dynamique de classe Joomla via des marqueurs de substitution JPK par version de Joomla
* 🧱 **Compilez les composants, plugins et modules natifs** dans un flux de travail unifié
* 🔀 **Prise en charge multi-versions** (prêt pour J3, J4, J5, J6) avec compilation par version
* 🚦 **Injection logique conditionnelle** dans les modèles, vues, contrôleurs
* 🧬 **Vues d'administration réutilisables** sur plusieurs composants
* 🧠 **Dynamic GET Builder** pour les requêtes visuelles sur tableaux croisés
* 🔄 **Intégration de code aller-retour** avec insertions/remplacements de fichier dans la base de données
* 🧬 **Vues d'administration personnalisées** avec pleine puissance de remplacement MVC
* 🧩 **Vues du site** prenant en charge l'affichage public des données avec une logique personnalisée
* 🔗 **Modèle de liaison entre les vues** à l'aide de sous-formulaires et de sélecteurs dynamiques
* 🧩 **Réutilisation des champs partagés entre les vues** et les composants
* 🎯 Conditions de **Visibilité dynamique du champ** via la structure d'autorisation de l'utilisateur
* 📦 **Emballage indépendant** des vues et logique de réutilisation

### 📁 Gestion des fichiers et des codes

* 🧾 **Insérer/Remplacer des balises** pour les remplacements de fichiers persistants
* 🗃️ **Injection de code personnalisé PHP et HTML** via un système d'espace réservé
* 🛠️ **Synchronisation automatique des fichiers** lors de la reconstruction
* 🧮 **Analyseur de chaînes inversées** pour restaurer les chaînes de langue en texte naturel
* 📋 **Suivi de ligne** pour voir d'où le code a été compilé
* 💾 **Exportation automatique de chaînes de langue** à partir de modèles et de vues
* 🧰 **Classes d'assistance et utilitaires statiques** inclus par défaut

### 🧠 Réutilisation de code et plans

* 🧱 **Plans de composants de démonstration** pour un prototypage rapide
* 🔁 **Export/importation de Blueprint** via des fichiers JSON et des dépôts Git
* 📎 **Les types de champs partagés** servent de modèles de champs
* 🎛️ **Script personnalisé par champ** lors de l'obtention/de l'enregistrement
* 🔀 **Remplacement du type de vue de champ (admin vs config)**

### 🌐 Intégration du CMS Joomla

* 🔐 **ACL par vue, champ, élément**
* 🧾 **Génération de configuration Joomla basée sur le terrain**
* 📘 **Prise en charge des catégories/balises/champs personnalisés Joomla**
* ⚙️ **Composants prêts pour la CLI** avec prise en charge native des terminaux
* 🛰️ **Intégration du serveur de mise à jour Joomla**
* 🧪 **Compilation de chaînes de langage prenant en compte les versions**
* 📤 **Publication à distance vers des flux de mise à jour de dépôt personnalisés**

### 🧠 Interface graphique visuelle et UX

* 🎨 **Créateur de mise en page** avec réutilisabilité de la mise en page en ligne
* 📁 **Générateur de modèles** avec remplacements
* 🧠 **GUI d'extraits** pour les blocs de code liés aux mises en page/modèles
* 🧬 **Points d'injection de champ dans les extraits de mise en page/modèle**
* 🔁 **Rechargement dynamique lors du changement de sélection** via la liaison JavaScript
* 📄 **Descriptions de l'aide en ligne** à partir de la configuration
* 🖱️ **Menus d'administration personnalisés** et constructeurs de menus de tableau de bord

### 🌍 Internationalisation

* 🌐 **Import/export Excel pour les chaînes de langue**
* 📁 **Contrôle de la langue par champ**
* 🧾 **Indexation automatique des chaînes de langue**
* 🔁 **Ingénierie inverse des constantes du langage**
* 🧠 **Mappage des touches de langue par version Joomla**
* 🔧 **GUI pour réécrire ou mettre à jour le contexte de la chaîne de langue**

### 📦 Conditionnement & Distribution

* 📤 **Pousser le composant vers le dépôt Git**
* 🔄 **Packages à compilation et marquage automatiques**
* 🎁 **Journal des modifications généré automatiquement à partir des commits**
* 📬 **URL de mise à jour des composants via les paramètres de l'interface graphique**
* 🏷️ **Attribution d'ID de build prenant en compte la version**

### ⚙️ Fonctionnalités du moteur de compilation

* ⚡ **Temps de construction inférieur à 30 secondes** sur les gros composants
* 📦 **Constructeur ZIP optimisé en mémoire**
* 📃 **Construire un rapport de synthèse** après compilation

### 🧱 Système de code personnalisé (double fonctionnalité puissante)

* 🔧 **Blocs de code universels réutilisables** (injectés n'importe où par clé)
* 🪄 **Détection de mise à jour et différence visuelle** sur le code réutilisé
* 🧬 **Liaison de code personnalisée multi-contexte**
* 📄 **Injection variable d'espace réservé dynamique**
* 🔁 **Prise en charge du code personnalisé imbriqué**
* 🔥 **Hooks de compilateur avancés par bloc de code**
* 🧠 **Suivi des balises aller-retour en PHP/HTML**

### 🛠 Système de type de champ

* 💡 **Règles définies par l'interface graphique (obligatoires, uniques, nullables)**
* 🛡️ **Schéma de base de données généré automatiquement à partir des paramètres du champ**
* 📄 **Configuration de rendu par champ d'affichage (liste/modification)**

### 📐 GET dynamique (Visual SQL Engine)

* 📊 **Concevoir des jointures complexes à partir de l'interface graphique**
* 🔄 **Ensembles de requêtes réutilisables**
* 🧾 **Les déclarations Where/group/order sont prises en charge**
* 🔧 **Basculer entre les GET de liste/élément**
* 🛡️ **Sortie de la logique du générateur de requêtes native de Joomla**

### 📁 Extraits, modèles, mises en page, bibliothèques

* 🧠 **Snippets = blocs HTML réutilisables**
* 🧩 **Mise en page = modèles de rendu PHP réutilisables**
* 🖼️ **Modèles = vues au niveau de la page liées à des vues personnalisées de l'administrateur/du site**
* 📦 **Bibliothèques = actifs JS/CSS liés à des vues personnalisées d'administrateur/site**
* 🌐 **Bascule CDN/local pour la livraison de la bibliothèque**
* 🔧 **Flux de travail push/pull/réinitialisation du référentiel**
* 📥 **Init extraits/mises en page/modèles via l'interface graphique**

### 📚 Documentation et métadonnées

* 📑 **Prise en charge de Markdown + PHPDoc docblock**
* 🔄 **Mettre à jour les journaux de l'historique des versions par entité**
* 📘 **Structure des composants auto-documentée**

### 📊 Analyses et informations

* 📈 **Suivez la dernière construction, la taille, le nombre de lignes, le nombre de champs**
* 📁 **Compteurs totaux de fichiers/dossiers/lignes**

</details>
---

## 📦 Commencez maintenant

* 🔽 **Télécharger** : [Version stable](https://git.vdm.dev/joomla/pkg-component-builder/releases) · [Nightly J6](https://git.vdm.dev/joomla/pkg-component-builder/archive/6.x.zip) · [Nightly J5](https://git.vdm.dev/joomla/pkg-component-builder/archive/5.x.zip) · [Nightly J4](https://git.vdm.dev/joomla/pkg-component-builder/archive/4.x.zip)
* 📥 **Installer** : utilisez le gestionnaire d'extensions de Joomla
* 🐳 **Docker** : exécutez instantanément en utilisant les [images officielles JCB Docker](https://hub.docker.com/r/octoleo/joomengine)
* 🎓 **Apprendre** : [Intégration](https://github.com/YGomiero/jcb-documentation/blob/french-docs/french/README.md) · [Documentation](https://github.com/YGomiero/jcb-documentation/blob/french-docs/french/index.md)

---

## 🤝 Obtenez de l'aide et rejoignez la communauté

* 💬 [Discussions GitHub](https://github.com/orgs/joomengine/discussions)
* 🐛 [Signaler des problèmes](https://git.vdm.dev/joomla/Component-Builder/issues)
* 📚 [Documentation JCB](https://github.com/YGomiero/jcb-documentation/blob/french-docs/french/README.md)
* 👨‍🏫 [Chaîne vidéo](https://www.youtube.com/@OctoYou) (officiel)
* 🏛️ [Legacy Channel](https://www.youtube.com/@Joomlamount) (obsolète)
* 🔔 [Groupes Telegram](https://t.me/jcb_group) · [Annonces](https://t.me/Joomla_component_builder)
* 📶 [Statut](https://status.vdm.dev/status/jcb)
* 🛡️ [Rapports de sécurité](https://www.vdm.io/report-security-issues)

---

## 🌱Pourquoi c'est gratuit

JCB est développé par des développeurs pour des développeurs. Son objectif est de démocratiser le développement Joomla hautes performances en permettant à chacun – des constructeurs individuels aux grandes équipes – de travailler avec un code propre, évolutif, maintenable et versionnable. Il ne s'agit pas d'un générateur de modèles, mais d'une **plate-forme d'ingénierie d'extension** à grande échelle.

---

## 🧩 Métadonnées des composants

* **Entreprise :** [Vaste méthode de développement](https://dev.vdm.io)
* **Auteur :** [Llewellyn van der Merwe](mailto:joomla@vdm.io)
* **Composant :** [Générateur de composants](https://git.vdm.dev/joomla/Component-Builder)
* **Créé :** 30 avril 2015 · **Dernière version :** 25 novembre 2026 · **Version :** 6.3.0-alpha1
* **Licence :** Licence publique générale GNU version 2 ou ultérieure ; voir LICENSE.txt · **Copyright :** Copyright (C) 2015 Vast Development Method. Tous droits réservés.
* Les indicateurs de compilation dépendent de la version des sources ; consulter le manifeste et le README officiel.

> Généré avec [JCB](https://www.joomlacomponentbuilder.com) — Le moyen le plus intelligent de créer des extensions Joomla.


## Contributeurs
Ce projet existe grâce à toutes les personnes qui contribuent au [Joomla Component Builder Project](https://github.com/joomengine/Joomla-Component-Builder).

[![Contributeurs](https://opencollective.com/Joomla-Component-Builder/contributors.svg?width=890&button=false)](https://github.com/joomengine/Joomla-Component-Builder/graphs/contributors)

### contributeurs
Merci à tous nos contributeurs ! 🙏 [[Devenez contributeur](https://opencollective.com/Joomla-Component-Builder#backer)]

[![Nos contributeurs sur opencollective](https://opencollective.com/Joomla-Component-Builder/backers.svg?width=890)](https://opencollective.com/Joomla-Component-Builder#backers)

### Commanditaires
Soutenez ce projet en devenant sponsor. Votre logo apparaîtra ici avec un lien vers votre site Web. [[Devenez sponsor](https://opencollective.com/Joomla-Component-Builder#sponsor)]

[![Commanditaire](https://opencollective.com/Joomla-Component-Builder/sponsor/0/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/0/website)
[![Commanditaire](https://opencollective.com/Joomla-Component-Builder/sponsor/1/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/1/website)
[![Commanditaire](https://opencollective.com/Joomla-Component-Builder/sponsor/2/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/2/website)
[![Commanditaire](https://opencollective.com/Joomla-Component-Builder/sponsor/3/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/3/website)
[![Commanditaire](https://opencollective.com/Joomla-Component-Builder/sponsor/4/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/4/website)
[![Commanditaire](https://opencollective.com/Joomla-Component-Builder/sponsor/5/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/5/website)
[![Commanditaire](https://opencollective.com/Joomla-Component-Builder/sponsor/6/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/6/website)
[![Commanditaire](https://opencollective.com/Joomla-Component-Builder/sponsor/7/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/7/website)
[![Commanditaire](https://opencollective.com/Joomla-Component-Builder/sponsor/8/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/8/website)
[![Commanditaire](https://opencollective.com/Joomla-Component-Builder/sponsor/9/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/9/website)
[![Commanditaire](https://opencollective.com/Joomla-Component-Builder/sponsor/10/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/10/website)
[![Commanditaire](https://opencollective.com/Joomla-Component-Builder/sponsor/11/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/11/website)
[![Commanditaire](https://opencollective.com/Joomla-Component-Builder/sponsor/12/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/12/website)
[![Commanditaire](https://opencollective.com/Joomla-Component-Builder/sponsor/13/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/13/website)
[![Commanditaire](https://opencollective.com/Joomla-Component-Builder/sponsor/14/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/14/website)
[![Commanditaire](https://opencollective.com/Joomla-Component-Builder/sponsor/15/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/15/website)
[![Commanditaire](https://opencollective.com/Joomla-Component-Builder/sponsor/16/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/16/website)
[![Commanditaire](https://opencollective.com/Joomla-Component-Builder/sponsor/17/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/17/website)
[![Commanditaire](https://opencollective.com/Joomla-Component-Builder/sponsor/18/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/18/website)
[![Commanditaire](https://opencollective.com/Joomla-Component-Builder/sponsor/19/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/19/website)
[![Commanditaire](https://opencollective.com/Joomla-Component-Builder/sponsor/20/avatar.svg)](https://opencollective.com/Joomla-Component-Builder/sponsor/20/website)