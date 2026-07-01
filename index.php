<?php

//1:
$employes = [

    0 => [
        "nom" => "Diop",
        "prenom" => "Ali",
        "matricule" => "M001",
        "departement" => [
            "nom" => "Informatique"
        ],
        "subordonnes" => [

            0 => [
                "nom" => "Ba",
                "prenom" => "Fatou",
                "matricule" => "M003",
                "departement" => [
                    "nom" => "Informatique"
                ],
                "subordonnes" => []
            ]

        ]
    ],

    1 => [
        "nom" => "Fall",
        "prenom" => "Jean",
        "matricule" => "M002",
        "departement" => [
            "nom" => "Comptabilité"
        ],
        "subordonnes" => [

            0 => [
                "nom" => "Ndiaye",
                "prenom" => "Awa",
                "matricule" => "M004",
                "departement" => [
                    "nom" => "Comptabilité"
                ],
                "subordonnes" => []
            ]

        ]
    ],

    2 => [
        "nom" => "Ba",
        "prenom" => "Fatou",
        "matricule" => "M003",
        "departement" => [
            "nom" => "Informatique"
        ],
        "subordonnes" => []
    ]

];



//2:

function listeDepartements($employes)
{
    $departements = [];

    for ($i = 0; $i < count($employes); $i++) {

        $existe = false;

        for ($j = 0; $j < count($departements); $j++) {
            if ($employes[$i]["departement"]["nom"] == $departements[$j]["nom"]) {
                $existe = true;
            }
        }

        if (!$existe) {
            $departements[] = $employes[$i]["departement"];
        }
    }

    return $departements;
}