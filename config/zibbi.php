<?php

return [

    /*
    | Gemeinsames Geheimnis zwischen Website und Spielserver. Solange es leer
    | ist, lehnt die Ticket-Schnittstelle jede Anfrage ab.
    */
    'game_server_secret' => env('GAME_SERVER_SECRET'),

];
