<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
        $Tickets = [
        [
            "id" => 1,
            "title" => "Ticket 1",
            "description" => "Description for Ticket 1",
            "status" => "open"
        ],
        [
            "id" => 2,
            "title" => "Ticket 2",
            "description" => "Description for Ticket 2",
            "status" => "closed"
        ]
    ];

      return view('index', compact('Tickets'));
});

Route::get('/getTickets', function () {
    $Tickets = [
        [
            "id" => 1,
            "title" => "Ticket 1",
            "description" => "Description for Ticket 1",
            "status" => "open"
        ],
        [
            "id" => 2,
            "title" => "Ticket 2",
            "description" => "Description for Ticket 2",
            "status" => "closed"
        ]
    ];

    return response()->json($Tickets);
});