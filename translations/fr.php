<?php
return [
    // Titre du site
    'title' => 'Recettes de Bœuf',

    // Navigation
    'nav' => [
        'home'     => 'Accueil',
        'recipes'  => 'Recettes',
        'add'      => 'Ajouter une recette',
        'contact'  => 'Contact',
        'search'   => 'Rechercher',
        'admin'    => 'Gérer les recettes',
        'messages' => 'Gérer les contacts',
        'login'    => 'Connexion Admin',
        'logout'   => 'Déconnexion',
    ],

    // Formulaire de création / modification
    'create' => [
        'form' => [
            'thumbnail'    => 'Image de couverture',
            'title'        => 'Titre',
            'description'  => 'Description',
            'ingredients'  => 'Ingrédients',
            'instructions' => 'Instructions',
        ],
    ],

    // Boutons généraux
    'core' => [
        'save' => 'Enregistrer',
    ],

    // Login
    'login' => [
        'email'      => 'Courriel',
        'login'      => 'Se connecter',
        'passphrase' => 'Phrase de passe',
    ],

    // Footer
    'footer' => [
        'text' => 'Tous droits réservés.',
    ],
    // index
    'index' => [
        'welcome_title'  => 'Bienvenue sur Recettes de Bœuf',
        'welcome_text'   => 'Découvrez les meilleures recettes à base de bœuf, simples et délicieuses !',
        'last_recipes'   => 'Nos Dernières Recettes',
        'see_more'       => 'Voir plus de recettes',
    ],
    //Page
    'page' => [
        'recipes' => [
            'title'        => 'Toutes les Recettes',
            'view_recipe'  => 'Voir la recette',
            'no_recipes'   => 'Aucune recette trouvée.',
        ],
        'add' => [
            'title'   => 'Ajouter une Recette',
            'success' => '✅ Recette ajoutée avec succès !',
            'error'   => '❌ Tous les champs sauf image sont obligatoires.',
        ],
        'modify' => [
        'title'         => 'Modifier la Recette : %s',
        'label_title'   => 'Titre :',
        'label_description' => 'Description :',
        'label_ingredients' => 'Ingrédients :',
        'label_instructions'=> 'Instructions :',
        'save'          => 'Enregistrer les modifications',
        'back'          => '⬅ Retour à l’administration des recettes',
        'not_found'     => '❌ Recette non trouvée.',
        'no_id'         => '❌ Aucun ID fourni.',
      ],
    ],
    'contact' => [
        'title'         => 'Contactez-nous',
        'name'          => 'Nom',
        'email'         => 'Email',
        'message'       => 'Message',
        'send'          => 'Envoyer',
        'thank_you'     => '✅ Merci %s, votre message a été enregistré.',
        'error'         => '❌ Tous les champs sont obligatoires.',
    ],
    'admin_recipes' => [
        'title'       => 'Admin – Gérer les Recettes',
        'id'          => 'ID',
        'title_col'   => 'Titre',
        'created_at'  => 'Date création',
        'actions'     => 'Actions',
        'edit'        => 'Modifier',
        'delete'      => 'Supprimer',
        'deleted_ok'  => '✅ Recette supprimée avec succès.',
        'updated_ok'  => '✅ Recette modifiée avec succès.',
        'error'       => '❌ Une erreur est survenue.',
        'back'        => '⬅ Retour au site',
    ],
    'admin_messages' => [
        'title'      => 'Admin – Messages reçus',
        'no_message' => 'Aucun message pour le moment.',
        'id'         => 'ID',
        'name'       => 'Nom',
        'email'      => 'Email',
        'message'    => 'Message',
        'date'       => 'Date',
        'back'       => '⬅ Retour à l’administration des recettes',
    ],
    'auth' => [                           
        'title'       => 'Connexion Admin',
        'username'    => 'Nom d’utilisateur',
        'password'    => 'Mot de passe',
        'submit'      => 'Se connecter',
        'error'       => '❌ Identifiants incorrects.',
    ],
    'detail' => [
        'not_found'       => 'Recette introuvable.',
        'does_not_exist'  => 'Cette recette n\'existe pas.',
        'ingredients'     => 'Ingrédients',
        'instructions'    => 'Instructions',
    ],
];
