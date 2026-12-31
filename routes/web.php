<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Models\Article;

Route::get('/', function () {

    $articles = Article::select('id', 'created_at')
        ->latest()
        ->get();

    return view('editor', compact('articles'));
});




// Save content
Route::post('/save', function (Request $request) {

    $request->validate([
        'content' => 'required|string',
    ]);

    $article = Article::create([
        'content' => $request->content
    ]);

    return redirect()->route('viewer', $article->id);
});





// Viewer
Route::get('/viewer/{id}', function ($id) {

    $article = Article::findOrFail($id);

    return view('viewer', compact('article'));

})->name('viewer');