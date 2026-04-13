# 🛒 LeBonCoin Clone

Un clone de LeBonCoin développé en PHP/MySQL dans le cadre d'un projet scolaire à F2i (BTS SIO).

## 🚀 Fonctionnalités

- 📝 Dépôt et gestion d'annonces (CRUD complet)
- 🔍 Recherche et filtrage des annonces
- ❤️ Système de favoris
- 💬 Messagerie entre utilisateurs
- 👤 Authentification (inscription / connexion)
- 🎨 Interface moderne avec thème orange

## 🛠️ Technologies utilisées

- **Backend** : PHP (architecture MVC)
- **Base de données** : MySQL
- **Frontend** : HTML, CSS, JavaScript
- **Serveur local** : XAMPP

## ⚙️ Installation

1. Clone le repo :
```bash
   git clone https://github.com/kidd-jen/lboncoin.git
```

2. Place le dossier dans `htdocs/` de XAMPP

3. Importe la base de données :
   - Ouvre **phpMyAdmin**
   - Crée une base `lboncoin`
   - Importe le fichier `lboncoin.sql`

4. Configure la connexion dans `config/database.php` :
```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'lboncoin');
   define('DB_USER', 'root');
   define('DB_PASS', '');
```

5. Lance XAMPP et accède à :
http://localhost/lboncoin
