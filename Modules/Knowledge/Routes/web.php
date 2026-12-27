<?php

use App\Training\Routes as ExampleRoutes;
use Illuminate\Support\Facades\Route;
use Modules\Knowledge\Http\Controllers\ArticleController;
use Modules\Knowledge\Http\Controllers\TopicController;

// Scanner lõi đã bọc web + module.active:Knowledge.
Route::middleware(['auth', 'can:access Knowledge', \Modules\Knowledge\Http\Middleware\PrivateKnowledge::class])
    ->prefix('modules/knowledge')
    ->name('modules.knowledge.')
    ->group(function (): void {
        Route::get('/', [ArticleController::class, 'index'])->name('index');
        Route::post('/topics', [TopicController::class, 'store'])->name('topics.store');
        Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
        Route::post('/articles/preview', [ArticleController::class, 'preview'])->name('articles.preview');
        Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])->whereNumber('article')->name('articles.edit');
        Route::post('/articles/{article}/preview', [ArticleController::class, 'preview'])->whereNumber('article')->name('articles.editPreview');
        Route::post('/articles/{article}', [ArticleController::class, 'update'])->whereNumber('article')->name('articles.update');
        Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
        Route::get('/articles/{article}', [ArticleController::class, 'show'])
            ->whereNumber('article')->name('articles.show');
    });

ExampleRoutes::register('Knowledge', 'knowledge');
