<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Messages de validation génériques
    |--------------------------------------------------------------------------
    */

    'accepted'             => 'Le champ :attribute doit être accepté.',
    'active_url'           => 'Le champ :attribute n’est pas une URL valide.',
    'after'                => 'Le champ :attribute doit être une date postérieure au :date.',
    'after_or_equal'       => 'Le champ :attribute doit être une date postérieure ou égale au :date.',
    'alpha'                => 'Le champ :attribute ne doit contenir que des lettres.',
    'alpha_dash'           => 'Le champ :attribute peut contenir des lettres, chiffres, tirets et underscores.',
    'alpha_num'            => 'Le champ :attribute ne doit contenir que des lettres et chiffres.',
    'array'                => 'Le champ :attribute doit être un tableau.',
    'before'               => 'Le champ :attribute doit être une date antérieure au :date.',
    'before_or_equal'      => 'Le champ :attribute doit être une date antérieure ou égale au :date.',
    'between'              => [
        'numeric' => 'La valeur de :attribute doit être entre :min et :max.',
        'file'    => 'La taille du fichier :attribute doit être entre :min et :max kilo-octets.',
        'string'  => 'Le texte :attribute doit contenir entre :min et :max caractères.',
        'array'   => 'Le tableau :attribute doit contenir entre :min et :max éléments.',
    ],
    'boolean'              => 'Le champ :attribute doit être vrai ou faux.',
    'confirmed'            => 'La confirmation du champ :attribute ne correspond pas.',
    'current_password'     => 'Le mot de passe est incorrect.',
    'date'                 => 'Le champ :attribute n’est pas une date valide.',
    'date_equals'          => 'Le champ :attribute doit être une date égale à :date.',
    'date_format'          => 'Le champ :attribute ne correspond pas au format :format.',
    'different'            => 'Les champs :attribute et :other doivent être différents.',
    'digits'               => 'Le champ :attribute doit contenir :digits chiffres.',
    'digits_between'       => 'Le champ :attribute doit contenir entre :min et :max chiffres.',
    'email'                => 'Le champ :attribute doit être une adresse email valide.',
    'ends_with'            => 'Le champ :attribute doit se terminer par l’un des éléments suivants : :values.',
    'exists'               => 'La valeur sélectionnée pour :attribute est invalide.',
    'file'                 => 'Le champ :attribute doit être un fichier.',
    'filled'               => 'Le champ :attribute doit contenir une valeur.',
    'gt'                   => [
        'numeric' => 'La valeur du champ :attribute doit être supérieure à :value.',
        'file'    => 'La taille du fichier :attribute doit être supérieure à :value kilo-octets.',
        'string'  => 'Le champ :attribute doit contenir plus de :value caractères.',
        'array'   => 'Le tableau :attribute doit avoir plus de :value éléments.',
    ],
    'gte'                  => [
        'numeric' => 'La valeur du champ :attribute doit être supérieure ou égale à :value.',
        'file'    => 'La taille du fichier :attribute doit être supérieure ou égale à :value kilo-octets.',
        'string'  => 'Le champ :attribute doit contenir au moins :value caractères.',
        'array'   => 'Le tableau :attribute doit avoir au moins :value éléments.',
    ],
    'image'                => 'Le champ :attribute doit être une image.',
    'in'                   => 'La valeur sélectionnée pour :attribute est invalide.',
    'in_array'             => 'Le champ :attribute n’existe pas dans :other.',
    'integer'              => 'Le champ :attribute doit être un nombre entier.',
    'ip'                   => 'Le champ :attribute doit être une adresse IP valide.',
    'json'                 => 'Le champ :attribute doit être un JSON valide.',
    'lt'                   => [
        'numeric' => 'La valeur de :attribute doit être inférieure à :value.',
        'file'    => 'La taille du fichier :attribute doit être inférieure à :value kilo-octets.',
        'string'  => 'Le champ :attribute doit contenir moins de :value caractères.',
        'array'   => 'Le tableau :attribute doit avoir moins de :value éléments.',
    ],
    'lte'                  => [
        'numeric' => 'La valeur du champ :attribute doit être inférieure ou égale à :value.',
        'file'    => 'La taille du fichier :attribute doit être inférieure ou égale à :value kilo-octets.',
        'string'  => 'Le champ :attribute doit contenir au plus :value caractères.',
        'array'   => 'Le tableau :attribute ne doit pas avoir plus de :value éléments.',
    ],
    'max'                  => [
        'numeric' => 'La valeur du champ :attribute ne doit pas dépasser :max.',
        'file'    => 'Le fichier :attribute ne doit pas dépasser :max kilo-octets.',
        'string'  => 'Le champ :attribute ne doit pas dépasser :max caractères.',
        'array'   => 'Le tableau :attribute ne doit pas contenir plus de :max éléments.',
    ],
    'min'                  => [
        'numeric' => 'La valeur du champ :attribute doit être au moins :min.',
        'file'    => 'Le fichier :attribute doit peser au moins :min kilo-octets.',
        'string'  => 'Le champ :attribute doit contenir au moins :min caractères.',
        'array'   => 'Le tableau :attribute doit contenir au moins :min éléments.',
    ],
    'not_in'               => 'La valeur du champ :attribute est invalide.',
    'not_regex'            => 'Le format du champ :attribute est invalide.',
    'numeric'              => 'Le champ :attribute doit être un nombre.',
    'present'              => 'Le champ :attribute doit être présent.',
    'regex'                => 'Le format du champ :attribute est invalide.',
    'required'             => 'Le champ :attribute est obligatoire.',
    'required_if'          => 'Le champ :attribute est obligatoire lorsque :other vaut :value.',
    'required_unless'      => 'Le champ :attribute est obligatoire sauf si :other vaut :values.',
    'required_with'        => 'Le champ :attribute est obligatoire lorsque :values est présent.',
    'required_without'     => 'Le champ :attribute est obligatoire lorsque :values n’est pas présent.',
    'same'                 => 'Les champs :attribute et :other doivent correspondre.',
    'size'                 => [
        'numeric' => 'La valeur du champ :attribute doit être :size.',
        'file'    => 'Le fichier :attribute doit avoir une taille de :size kilo-octets.',
        'string'  => 'Le champ :attribute doit contenir :size caractères.',
        'array'   => 'Le tableau :attribute doit contenir :size éléments.',
    ],
    'starts_with'          => 'Le champ :attribute doit commencer par l’un des éléments suivants : :values.',
    'string'               => 'Le champ :attribute doit être une chaîne de caractères.',
    'timezone'             => 'Le champ :attribute doit être un fuseau horaire valide.',
    'unique'               => 'La valeur du champ :attribute est déjà utilisée.',
    'uploaded'             => 'Le fichier :attribute n’a pas pu être téléversé.',
    'url'                  => 'Le champ :attribute doit être une URL valide.',
    'uuid'                 => 'Le champ :attribute doit être un identifiant UUID valide.',

    /*
    |--------------------------------------------------------------------------
    | Messages personnalisés pour ton formulaire d'inscription
    |--------------------------------------------------------------------------
    */

    'custom' => [

        'nom' => [
            'required' => 'Le nom est obligatoire.',
            'string'   => 'Le nom doit être une chaîne de caractères.',
            'max'      => 'Le nom ne doit pas dépasser 255 caractères.',
        ],

        'prenom' => [
            'required' => 'Le prénom est obligatoire.',
            'string'   => 'Le prénom doit être une chaîne de caractères.',
            'max'      => 'Le prénom ne doit pas dépasser 255 caractères.',
        ],

        'pays' => [
            'required' => 'Le pays de résidence est obligatoire.',
        ],

        'email' => [
            'required'  => 'L’adresse email est obligatoire.',
            'email'     => 'L’adresse email n’est pas valide.',
            'confirmed' => 'La confirmation de l’email ne correspond pas.',
            'unique'    => 'Cet email est déjà utilisé.',
        ],

        'contact' => [
            'required'  => 'Le numéro de téléphone est obligatoire.',
            'confirmed' => 'La confirmation du numéro de téléphone ne correspond pas.',
        ],

        'password' => [
            'required'  => 'Le mot de passe est obligatoire.',
            'confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'min'       => 'Le mot de passe doit contenir au moins 6 caractères.',
        ],

        'indicatif' => [
            'required' => 'L’indicatif téléphonique est obligatoire.',
            'max'      => 'L’indicatif téléphonique ne peut dépasser 10 caractères.',
        ],

        'centre' => [
            'required' => 'Le centre est obligatoire.',
            'max'      => 'Le centre ne peut dépasser 10 caractères.',
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Alias des attributs (pour des messages propres)
    |--------------------------------------------------------------------------
    */

    'attributes' => [
        'nom'      => 'nom',
        'prenom'   => 'prénom',
        'pays'     => 'pays',
        'email'    => 'adresse email',
        'email_confirmation' => 'confirmation de l’email',
        'contact'  => 'numéro de téléphone',
        'contact_confirmation' => 'confirmation du numéro',
        'password' => 'mot de passe',
        'password_confirmation' => 'confirmation du mot de passe',
        'indicatif' => 'indicatif téléphonique',
        'centre'   => 'centre',
    ],

];
