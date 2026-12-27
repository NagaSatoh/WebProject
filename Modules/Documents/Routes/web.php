<?php

use Illuminate\Support\Facades\Route;
use Modules\Documents\Http\SourceController;
use App\Training\Routes as ExampleRoutes;

// Đây là điểm vào thực hành, không tuyên bố module nghiệp vụ đã hoàn thành.
// Scanner lõi đã bọc web + module.active:Documents; vẫn phải thêm auth/can ở đây.
Route::redirect('/modules/documents', '/modules/documents/examples')
    ->middleware(['auth', 'can:access Documents'])->name('modules.documents.index');
ExampleRoutes::register('Documents', 'documents');

Route::prefix('modules/documents/sources')->name('modules.documents.sources.')
    ->middleware(['auth', 'can:access Documents'])->group(function (): void {
        Route::post('/', [SourceController::class, 'store'])->name('store');
        Route::get('/versions/{version}', [SourceController::class, 'download'])
            ->whereNumber('version')->name('download');
        Route::post('/{document}/revoke', [SourceController::class, 'revoke'])
            ->whereNumber('document')->name('revoke');
    });
