<?php
namespace App\Controllers;

class AccueilController
{
    public function index(): void
    {
        render('accueil', 
        ['title' => 'La Capsule temporelle'
        ]);
    }
}
