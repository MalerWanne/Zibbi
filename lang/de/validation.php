<?php

return [
    'accepted' => ':Attribute muss akzeptiert werden.',
    'boolean' => ':Attribute muss ja oder nein sein.',
    'confirmed' => 'Die Wiederholung von :attribute stimmt nicht überein.',
    'email' => ':Attribute muss eine gültige E-Mail-Adresse sein.',
    'exists' => ':Attribute ist ungültig.',
    'in' => ':Attribute ist ungültig.',
    'enum' => ':Attribute ist ungültig.',
    'hex_color' => ':Attribute muss eine Farbe im Format #rrggbb sein.',
    'max' => [
        'numeric' => ':Attribute darf höchstens :max sein.',
        'string' => ':Attribute darf höchstens :max Zeichen lang sein.',
    ],
    'min' => [
        'numeric' => ':Attribute muss mindestens :min sein.',
        'string' => ':Attribute muss mindestens :min Zeichen lang sein.',
    ],
    'regex' => ':Attribute hat ein ungültiges Format.',
    'required' => ':Attribute ist erforderlich.',
    'string' => ':Attribute muss ein Text sein.',
    'unique' => ':Attribute ist bereits vergeben.',

    'custom' => [
        'username' => [
            'regex' => 'Der Nutzername darf nur Buchstaben, Ziffern, - und _ enthalten.',
        ],
    ],

    'attributes' => [
        'username' => 'Nutzername',
        'login' => 'Nutzername oder E-Mail',
        'email' => 'E-Mail-Adresse',
        'password' => 'Passwort',
        'motto' => 'Motto',
        'avatar_color' => 'Avatar-Farbe',
        'title' => 'Titel',
        'teaser' => 'Kurztext',
        'body' => 'Text',
        'rank' => 'Rang',
        'token' => 'Link',
    ],
];
