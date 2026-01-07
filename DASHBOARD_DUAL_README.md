# Dashboard Dual - Gestion des Flexibles

## Vue d'ensemble

Le dashboard affiche maintenant **deux bases de données complètes** :

1. **Base de données des demandes de flexibles** - Gestion des demandes
2. **Base de données des flexibles existants** - Gestion du stock/service

## 🎯 Fonctionnalités principales

### 📊 Statistiques globales

#### Flexibles existants
- **Total flexibles** : Nombre total de flexibles enregistrés
- **En attente** : Flexibles en attente de stock
- **Actifs** : Flexibles en service
- **Terminés** : Interventions terminées

#### Demandes de flexibles
- **Total demandes** : Nombre total de demandes
- **Demandes en attente** : Demandes à traiter (qté reçue < qté demandée)
- **Demandes traitées** : Demandes complétées (qté reçue >= qté demandée)
- **Taux de traitement** : Pourcentage d'efficacité

### 📋 Section Demandes de Flexibles

#### Affichage
- **Tableau des 10 demandes les plus récentes**
- Colonnes : Désignation, Engin, Qté demandée, Qté reçue, Date demande, Statut
- **Statut automatique** : Calculé selon qté reçue vs qté demandée
- **Badges colorés** : Info (demandée), Success (reçue), Warning/Success (statut)

#### Actions
- **Bouton "Gérer"** : Redirige vers `/base_flexibles.php` pour gestion complète
- **Bouton "Modifier"** : Édition directe des demandes

### 🗄️ Section Flexibles Existants

#### Affichage
- **Tableau complet avec pagination**
- **Recherche et filtres** : Par engin, statut, service, date
- **Tri dynamique** : Toutes les colonnes triables
- **Statuts modifiables** : Dropdown inline pour changement rapide

#### Fonctionnalités
- **Détails** : Modal avec schémas et historique
- **Édition** : Formulaire complet
- **Suppression** : Avec confirmation
- **Export Excel** : Données complètes

## 🔗 Intégration des bases de données

### Table `demandes_flexibles`
```sql
- id (INT, AUTO_INCREMENT, PRIMARY KEY)
- designation (VARCHAR(255))
- quantite_demandee (INT)
- engin (VARCHAR(100))
- observations (TEXT)
- date_demande (DATE)
- quantite_recue (INT)
- reference_flexible (VARCHAR(100))
```

### Table `flexibles`
```sql
- id (INT, AUTO_INCREMENT, PRIMARY KEY)
- engin_id (INT, FOREIGN KEY)
- position (VARCHAR(100))
- reference (VARCHAR(100))
- code (VARCHAR(100))
- statut (VARCHAR(50))
- compteur (INT)
- date_pose (DATE)
- service (VARCHAR(100))
- ... (autres colonnes)
```

## 🎨 Interface utilisateur

### Design
- **Cartes de statistiques** : Couleurs distinctes par type
- **Icônes Bootstrap** : Identification visuelle claire
- **Badges colorés** : Statuts et quantités
- **Responsive** : Adaptation mobile/desktop

### Navigation
- **Sections séparées** : Demandes vs Existants
- **Liens directs** : Vers gestion complète
- **Actions contextuelles** : Par ligne

## 📈 Logique métier

### Calcul des statistiques
- **Demandes en attente** : `quantite_recue < quantite_demandee`
- **Demandes traitées** : `quantite_recue >= quantite_demandee`
- **Taux de traitement** : `(traitées / total) * 100`

### Statuts automatiques
- **En attente** : Orange (warning)
- **Traité** : Vert (success)
- **Flexibles** : Actif, En attente, Terminé

## 🚀 Utilisation

### Accès
1. **Dashboard principal** : `/Gestion-des-flexibles/public/dashboard`
2. **Gestion demandes** : `/Gestion-des-flexibles/public/base_flexibles.php`
3. **Ajout flexible** : `/Gestion-des-flexibles/public/ajouter-flexible`

### Workflow
1. **Demande** : Créée dans base_flexibles.php
2. **Suivi** : Visualisée dans dashboard
3. **Réception** : Mise à jour quantités
4. **Intégration** : Migration vers flexibles si nécessaire

## 🔧 Maintenance

### Base de données
- **Tables existantes** : Aucune modification requise
- **Index optimisés** : Pour performances
- **Intégrité** : Clés étrangères préservées

### Code
- **Contrôleur** : `DashboardController.php` enrichi
- **Vue** : `dashboard.php` avec sections duales
- **Compatibilité** : Rétrocompatible

## 📝 Notes techniques

### Requêtes SQL
- **UNION** : Non utilisé (séparation claire)
- **JOIN** : Avec engins et schema_parts
- **GROUP_CONCAT** : Pour schémas multiples

### Performance
- **LIMIT 10** : Demandes récentes uniquement
- **Pagination** : Flexibles existants
- **Index** : Sur colonnes de recherche

---

**Résultat** : Dashboard unifié avec vue complète sur l'écosystème des flexibles (demandes + stock) 