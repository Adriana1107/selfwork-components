<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('benvenuti');
})->name('benvenuti');

Route::get('/articles', function () {
$article = [
    ['name' => 'JBL cassa', 'cost' => '30eur', 'genre' => 'musica', 'img' => '/cassa.jpg'],
     ['name' => 'Borraccia Termica', 'cost' => '14eur', 'genre' => 'sport', 'img' => '/borraccia.jpg']
];
    return view('articoli', ['articles'=> $article]);
})->name('articoli');


Route::get('/chi-siamo', function () {
    return view('chiSiamo');
})->name('chiSiamo');


Route::get('/articles/detail/{name}', function($name) {

    $articles = [
    ['name' => 'JBL cassa', 'cost' => '30eur', 'genre' => 'musica', 'img' => '/cassa.jpg'],
     ['name' => 'Borraccia Termica', 'cost' => '14eur', 'genre' => 'sport', 'img' => '/borraccia.jpg']
];

    foreach ($articles as $article) {
        if ($name == $article['name']) {
            return view('articlesdetail', ['article' => $article]);
        }
    }
   
})->name('articlesDetail');