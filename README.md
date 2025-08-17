# Système de Gestion Scolaire

Une application web moderne de gestion scolaire construite avec Laravel et Filament.

## 🚀 Fonctionnalités

### 👥 Gestion des utilisateurs
- **Administrateurs** : Accès complet au système
- **Enseignants** : Gestion des classes, notes et annonces
- **Élèves** : Consultation des notes, absences et emploi du temps

### 📊 Tableau de bord
- Statistiques en temps réel
- Activités récentes
- Actions rapides

### 📚 Gestion académique
- **Classes** : Organisation par niveau (6ème, 5ème, 4ème, 3ème)
- **Matières** : Gestion des cours
- **Notes** : Système de notation sur 20
- **Absences** : Suivi des présences
- **Emplois du temps** : Planning des cours

### 📢 Communication
- **Annonces** : Publication d'informations importantes
- **Messages** : Communication interne

## 🛠️ Installation

### Prérequis
- PHP 8.0 ou supérieur
- Composer
- MySQL/PostgreSQL
- Node.js (pour les assets)

### Étapes d'installation

1. **Cloner le projet**
   ```bash
   git clone <repository-url>
   cd school-app
   ```

2. **Installer les dépendances**
   ```bash
   composer install
   npm install
   ```

3. **Configuration de l'environnement**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configuration de la base de données**
   - Modifier le fichier `.env` avec vos paramètres de base de données
   - Exécuter les migrations et seeders :
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

5. **Lancer l'application**
   ```bash
   php artisan serve
   ```

6. **Accéder à l'application**
   - Interface web : http://localhost:8000
   - Administration Filament : http://localhost:8000/admin

## 👤 Comptes de test

### Administrateur
- **Email** : admin@school.com
- **Mot de passe** : password

### Enseignant
- **Email** : marie.dupont@school.com
- **Mot de passe** : password

### Élève
- **Email** : lucas.durand@school.com
- **Mot de passe** : password

## 📁 Structure du projet

```
school-app/
├── app/
│   ├── Models/           # Modèles Eloquent
│   ├── Http/Controllers/ # Contrôleurs
│   └── Filament/         # Ressources Filament
├── database/
│   ├── migrations/       # Migrations de base de données
│   └── seeders/          # Seeders pour les données de test
├── resources/
│   └── views/            # Vues Blade
└── routes/
    └── web.php           # Routes web
```

## 🔧 Technologies utilisées

- **Backend** : Laravel 8
- **Admin Panel** : Filament
- **Frontend** : Bootstrap 5, Font Awesome
- **Base de données** : MySQL/PostgreSQL
- **Authentication** : Laravel Sanctum

## 🎨 Interface utilisateur

L'application propose une interface moderne et responsive avec :
- Design adaptatif (mobile-first)
- Navigation intuitive
- Tableaux de bord personnalisés par rôle
- Statistiques visuelles

## 🔐 Sécurité

- Authentification sécurisée
- Protection CSRF
- Validation des données
- Gestion des rôles et permissions

## 📈 Développement futur

- [ ] Système de notifications
- [ ] Export de rapports PDF
- [ ] API REST pour applications mobiles
- [ ] Intégration calendrier
- [ ] Système de messagerie en temps réel

## 🤝 Contribution

Les contributions sont les bienvenues ! N'hésitez pas à :
1. Fork le projet
2. Créer une branche pour votre fonctionnalité
3. Commiter vos changements
4. Pousser vers la branche
5. Ouvrir une Pull Request

## 📄 Licence

Ce projet est sous licence MIT. Voir le fichier `LICENSE` pour plus de détails.

## 📞 Support

Pour toute question ou problème, veuillez ouvrir une issue sur GitHub.
