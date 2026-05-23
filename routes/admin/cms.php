<?php

use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\CmsPageController;
use App\Http\Controllers\Admin\CmsTemplateController;
use App\Http\Controllers\Admin\ContactUsSubmissionController;
use App\Http\Controllers\Admin\LegalDocumentController;
use App\Http\Controllers\Admin\PopupController;
use App\Models\BlogPost;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Content Management Routes
|--------------------------------------------------------------------------
|
| Routes for managing blog posts, popups, and contact submissions
| in the admin panel. All routes are prefixed with '/admin/content'.
|
*/

Route::prefix('content')->name('admin.content.')->group(function () {
    // Blog Categories
    Route::resource('blog-categories', BlogCategoryController::class)->parameters(['blog-categories' => 'blogCategory']);

    // Blog Posts (resolve {blogPost} by slug, fallback to id for backward compatibility)
    Route::bind('blogPost', function (string $value) {
        $post = BlogPost::where('slug', $value)->first();
        if ($post) {
            return $post;
        }
        if (is_numeric($value)) {
            return BlogPost::findOrFail((int) $value);
        }
        abort(404);
    });
    Route::prefix('blog-posts')->name('blog-posts.')->group(function () {
        Route::get('/', [BlogPostController::class, 'index'])->name('index');
        Route::get('create', [BlogPostController::class, 'create'])->name('create');
        Route::get('check-slug', [BlogPostController::class, 'checkSlug'])->name('check-slug');
        Route::post('/', [BlogPostController::class, 'store'])->name('store');
        Route::get('preview', [BlogPostController::class, 'showPreview'])->name('preview');
        Route::post('preview', [BlogPostController::class, 'storePreview'])->name('preview.store');
        Route::post('{blogPost}/preview', [BlogPostController::class, 'storePreviewEdit'])->name('preview.edit');
        Route::get('{blogPost}', [BlogPostController::class, 'show'])->name('show');
        Route::get('{blogPost}/edit', [BlogPostController::class, 'edit'])->name('edit');
        Route::put('{blogPost}', [BlogPostController::class, 'update'])->name('update');
        Route::delete('{blogPost}', [BlogPostController::class, 'destroy'])->name('destroy');
        Route::patch('{blogPost}/toggle-status', [BlogPostController::class, 'toggleStatus'])->name('toggle-status');
        Route::patch('{blogPost}/publish', [BlogPostController::class, 'publish'])->name('publish');
        Route::patch('{blogPost}/unpublish', [BlogPostController::class, 'unpublish'])->name('unpublish');
        Route::post('{blogPost}/duplicate', [BlogPostController::class, 'duplicate'])->name('duplicate');
    });

    // Blog (simplified route for sidebar)
    Route::get('blog', [BlogPostController::class, 'index'])->name('blog');

    // Legal Documents
    Route::prefix('legal-documents')->name('legal-documents.')->group(function () {
        Route::get('/', [LegalDocumentController::class, 'index'])->name('index');
        Route::get('/privacy-policy', [LegalDocumentController::class, 'privacyPolicy'])->name('privacy-policy');
        Route::get('/terms-of-use', [LegalDocumentController::class, 'termsOfUse'])->name('terms-of-use');
        Route::get('/terms-and-conditions', [LegalDocumentController::class, 'termsOfUse'])->name('terms-and-conditions');
        Route::get('/merchant-terms-of-service', [LegalDocumentController::class, 'merchantTermsOfService'])->name('merchant-terms-of-service');
        Route::get('/copyright-policy', [LegalDocumentController::class, 'copyrightPolicy'])->name('copyright-policy');
        Route::get('/statistics/overview', [LegalDocumentController::class, 'statistics'])->name('statistics');
        Route::get('/create', [LegalDocumentController::class, 'create'])->name('create');
        Route::post('/', [LegalDocumentController::class, 'store'])->name('store');
        Route::patch('/{id}/toggle-active', [LegalDocumentController::class, 'toggleActive'])->name('toggle-active');
        Route::get('/{id}', [LegalDocumentController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [LegalDocumentController::class, 'edit'])->name('edit');
        Route::put('/{id}', [LegalDocumentController::class, 'update'])->name('update');
        Route::delete('/{id}', [LegalDocumentController::class, 'destroy'])->name('destroy');
    });

    // Popups
    Route::prefix('popups')->name('popups.')->group(function () {
        Route::resource('/', PopupController::class)->parameters(['' => 'popup']);
        Route::patch('{popup}/toggle-active', [PopupController::class, 'toggleActive'])->name('toggle-active');
        Route::patch('{popup}/activate', [PopupController::class, 'activate'])->name('activate');
        Route::patch('{popup}/deactivate', [PopupController::class, 'deactivate'])->name('deactivate');
        Route::get('preview/{popup}', [PopupController::class, 'preview'])->name('preview');
    });

    // Contact Us Submissions
    Route::prefix('contact-submissions')->name('contact-submissions.')->group(function () {
        Route::get('/', [ContactUsSubmissionController::class, 'index'])->name('index');
        Route::get('{submission}', [ContactUsSubmissionController::class, 'show'])->name('show');
        Route::patch('{submission}/mark-read', [ContactUsSubmissionController::class, 'markAsRead'])->name('mark-read');
        Route::patch('{submission}/mark-unread', [ContactUsSubmissionController::class, 'markAsUnread'])->name('mark-unread');
        Route::delete('{submission}', [ContactUsSubmissionController::class, 'destroy'])->name('destroy');
        Route::post('bulk-mark-read', [ContactUsSubmissionController::class, 'bulkMarkAsRead'])->name('bulk-mark-read');
        Route::post('bulk-delete', [ContactUsSubmissionController::class, 'bulkDelete'])->name('bulk-delete');
    });
});

// Admin CMS Page Builder Routes
Route::prefix('cms')->name('admin.cms.')->group(function () {
    // Templates resource - using slug instead of ID
    Route::resource('templates', CmsTemplateController::class)->parameters(['templates' => 'template:slug']);

    // Template builder actions - using slug instead of ID
    Route::prefix('templates/{template:slug}')->name('templates.')->group(function () {
        Route::get('builder', [CmsTemplateController::class, 'builder'])->name('builder');
        Route::post('blocks', [CmsTemplateController::class, 'storeBlock'])->name('blocks.store');
        Route::patch('blocks/{block}', [CmsTemplateController::class, 'updateBlock'])->name('blocks.update');
        Route::delete('blocks/{block}', [CmsTemplateController::class, 'destroyBlock'])->name('blocks.destroy');
        Route::post('blocks/reorder', [CmsTemplateController::class, 'reorderBlocks'])->name('blocks.reorder');
        Route::post('save', [CmsTemplateController::class, 'save'])->name('save');
        Route::post('preview', [CmsTemplateController::class, 'preview'])->name('preview');
    });

    // Pages resource - using slug instead of ID
    Route::resource('pages', CmsPageController::class)->parameters(['pages' => 'page:slug']);

    // Bulk delete route
    Route::post('pages/bulk-delete', [CmsPageController::class, 'bulkDelete'])->name('pages.bulk-delete');

    // Page builder actions - using slug instead of ID
    Route::prefix('pages/{page:slug}')->name('pages.')->group(function () {
        Route::get('builder', [CmsPageController::class, 'builder'])->name('builder');
        Route::get('preview', [CmsPageController::class, 'showPreview'])->name('preview');
        Route::post('blocks', [CmsPageController::class, 'storeBlock'])->name('blocks.store');
        Route::patch('blocks/{block}', [CmsPageController::class, 'updateBlock'])->name('blocks.update');
        Route::delete('blocks/{block}', [CmsPageController::class, 'destroyBlock'])->name('blocks.destroy');
        Route::post('blocks/reorder', [CmsPageController::class, 'reorderBlocks'])->name('blocks.reorder');
        Route::patch('blocks/{block}/note', [CmsPageController::class, 'updateBlockNote'])->name('blocks.note');
        Route::patch('blocks/{block}/visibility-rules', [CmsPageController::class, 'updateBlockVisibilityRules'])->name('blocks.visibility-rules');
        Route::post('save', [CmsPageController::class, 'save'])->name('save');
        Route::patch('publish', [CmsPageController::class, 'publish'])->name('publish');
        Route::patch('unpublish', [CmsPageController::class, 'unpublish'])->name('unpublish');
        Route::post('preview', [CmsPageController::class, 'preview'])->name('preview.post');
        Route::post('duplicate-blocks', [CmsPageController::class, 'duplicateBlocks'])->name('duplicate-blocks');
    });
});
