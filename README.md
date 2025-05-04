Recettes de Bœuf

Un site web responsive de partage de recettes à base de bœuf, développé en PHP sans frameworks (SQLite, PDO, AJAX), avec traduction FR/EN et un espace d’administration.

🚀 Fonctionnalités

Accueil : affiche les 3 dernières recettes + bouton AJAX “Voir plus de recettes”

Liste complète (recettes.php) : toutes les recettes

Détail (detail_recette.php) : image, ingrédients & instructions

Ajout de recette (ajouter_recette.php) : formulaire POST + validation JS

Recherche : suggestions dès les premières lettres

Contact (contact.php) : formulaire POST enregistré en base

Espace Admin :

Gérer les recettes (admin_recettes.php) : liste, modifier, supprimer

Gérer les messages (admin_messages.php) : consultation des contacts

Multilingue FR/EN via translations/fr.php et translations/en.php + switch_lang.php

Base SQLite gérée via PDO (includes/classes/Database.php)

⚙️ Installation

Clonez le dépôt :

git clone https://git.unistra.fr/rb.chitou/prog-web2-2025.git
cd prog-web2-2025

Initialisez la base :

php includes/setup_db.php

Placez vos images dans assets/images/ (ex. boeuf.jpg, steak.jpg).

Lancez le serveur PHP intégré :

php -S localhost:8000 -t .

Ouvrez dans votre navigateur :

http://localhost:8000/index.php

🔐 Identifiants Admin

Page de connexion : /pages/login.php

Nom d’utilisateur : admin

Mot de passe : monadmin123

Une fois connecté, vous pourrez accéder à :

Gérer les recettes : /pages/admin_recettes.php

Gérer les messages : /pages/admin_messages.php

🌐 Multilingue

Cliquez sur 🇫🇷 ou 🇬🇧 dans l’en-tête pour changer de langue.

Tous les libellés sont définis dans translations/fr.php et translations/en.php.

📂 Arborescence

Prog-web2-2025/
├── ajax/                     
│   └── charger_plus.php      
├── assets/
│   ├── css/style.css         
│   └── js/ajax.js            
├── includes/
│   ├── classes/
│   │   ├── Database.php      
│   │   └── Recette.php       
│   ├── footer.php            
│   ├── header.php            
│   ├── setup_db.php          
│   └── switch_lang.php       
├── pages/
│   ├── ajouter_recette.php   
│   ├── admin_messages.php    
│   ├── admin_recettes.php    
│   ├── contact.php           
│   ├── detail_recette.php    
│   ├── login.php             
│   ├── logout.php            
│   └── recettes.php          
├── translations/
│   ├── fr.php                
│   └── en.php                
├── assets/images/            
├── index.php                 
└── README.md                 




