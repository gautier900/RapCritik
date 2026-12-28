<?php

// Messages d'erreur en français, pour les règles utilisées dans le projet
return [
    'required' => 'Le champ :attribute est obligatoire.',
    'string' => 'Le champ :attribute doit être un texte.',
    'integer' => 'Le champ :attribute doit être un nombre entier.',
    'email' => 'Le champ :attribute doit être une adresse email valide.',
    'url' => 'Le champ :attribute doit être une adresse web valide.',
    'date' => 'Le champ :attribute doit être une date valide.',
    'unique' => 'Cette valeur est déjà utilisée pour le champ :attribute.',
    'exists' => 'La valeur choisie pour le champ :attribute n\'existe pas.',
    'confirmed' => 'La confirmation du champ :attribute ne correspond pas.',
    'max' => ['string' => 'Le champ :attribute ne doit pas dépasser :max caractères.'],
    'min' => ['string' => 'Le champ :attribute doit contenir au moins :min caractères.'],
    'between' => ['numeric' => 'Le champ :attribute doit être entre :min et :max.'],

    // Noms affichés à la place des noms de colonnes
    'attributes' => [
        'name' => 'nom',
        'password' => 'mot de passe',
        'date_sortie' => 'date de sortie',
        'pochette_url' => 'pochette',
        'photo_url' => 'photo',
        'artiste_id' => 'artiste',
        'genre_id' => 'genre',
    ],
];
