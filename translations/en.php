<?php
return [
    // Site title
    'title' => 'Beef Recipes',

    // Navigation
    'nav' => [
        'home'     => 'Home',
        'recipes'  => 'Recipes',
        'add'      => 'Add recipe',
        'contact'  => 'Contact',
        'search'   => 'Search',
        'admin'    => 'Manage recipes',
        'messages' => 'Manage contacts',
        'login'    => 'Admin login',
        'logout'   => 'Log out',
    ],

    // Create / edit form
    'create' => [
        'form' => [
            'thumbnail'    => 'Cover image',
            'title'        => 'Title',
            'description'  => 'Description',
            'ingredients'  => 'Ingredients',
            'instructions' => 'Instructions',
        ],
    ],

    // Core buttons
    'core' => [
        'save' => 'Save',
    ],

    // Login
    'login' => [
        'email'      => 'Email',
        'login'      => 'Log in',
        'passphrase' => 'Passphrase',
    ],

    // Footer
    'footer' => [
        'text' => 'All rights reserved.',
    ],
    //index
    'index' => [
        'welcome_title'  => 'Welcome to Beef Recipes',
        'welcome_text'   => 'Discover the best beef dishes, simple and delicious!',
        'last_recipes'   => 'Our Latest Recipes',
        'see_more'       => 'See more recipes',
    ],
    //Pages
    'page' => [
        'recipes' => [
            'title'        => 'All Recipes',
            'view_recipe'  => 'View recipe',
            'no_recipes'   => 'No recipes found.',
        ],
        'add' => [
            'title'   => 'Add a Recipe',
            'success' => '✅ Recipe added successfully!',
            'error'   => '❌ All fields except image are required.',
        ],
        'modify' => [
        'title'         => 'Edit Recipe: %s',
        'label_title'   => 'Title:',
        'label_description' => 'Description:',
        'label_ingredients' => 'Ingredients:',
        'label_instructions'=> 'Instructions:',
        'save'          => 'Save changes',
        'back'          => '⬅ Back to recipe admin',
        'not_found'     => '❌ Recipe not found.',
        'no_id'         => '❌ No ID provided.',
      ],
    ],
    'contact' => [
        'title'         => 'Contact Us',
        'name'          => 'Name',
        'email'         => 'Email',
        'message'       => 'Message',
        'send'          => 'Send',
        'thank_you'     => '✅ Thank you %s, your message has been received.',
        'error'         => '❌ All fields are required.',
    ],
    'admin_recipes' => [
        'title'       => 'Admin – Manage Recipes',
        'id'          => 'ID',
        'title_col'   => 'Title',
        'created_at'  => 'Created at',
        'actions'     => 'Actions',
        'edit'        => 'Edit',
        'delete'      => 'Delete',
        'deleted_ok'  => '✅ Recipe deleted successfully.',
        'updated_ok'  => '✅ Recipe updated successfully.',
        'error'       => '❌ An error occurred.',
        'back'        => '⬅ Back to site',
    ],
    'admin_messages' => [
        'title'      => 'Admin – Received Messages',
        'no_message' => 'No messages at the moment.',
        'id'         => 'ID',
        'name'       => 'Name',
        'email'      => 'Email',
        'message'    => 'Message',
        'date'       => 'Date',
        'back'       => '⬅ Back to recipe admin',
    ],
    'auth' => [                            
        'title'       => 'Admin Login',
        'username'    => 'Username',
        'password'    => 'Password',
        'submit'      => 'Log in',
        'error'       => '❌ Incorrect credentials.',
    ],
    'detail' => [
        'not_found'       => 'Recipe not found.',
        'does_not_exist'  => 'This recipe does not exist.',
        'ingredients'     => 'Ingredients',
        'instructions'    => 'Instructions',
    ],
];
