<?php

use App\Http\Controllers\Backend\ConsultationController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\DynamicpageController;
use App\Http\Controllers\Backend\OptionController;
use App\Http\Controllers\Backend\PlanController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\ProfileController;
use App\Http\Controllers\Backend\QuestionController;
use App\Http\Controllers\Backend\SettingController;
use App\Http\Controllers\Backend\SocialmediaController;
use App\Http\Controllers\Backend\SubscribesController;
use App\Http\Controllers\Backend\SubscriptionserviceController;
use App\Http\Controllers\Backend\TestimonialController;
use App\Http\Controllers\Backend\TrainerController;
use App\Http\Controllers\Backend\WorkoutplanController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('home');

    Route::controller(TrainerController::class)->group(function () {
        Route::get('/trainer', 'index')->name('trainer.index');
        Route::get('/trainer/create', 'create')->name('trainer.create');
        Route::post('/trainer/store', 'store')->name('trainer.store');
        Route::get('/trainer/edit/{id}', 'edit')->name('trainer.edit');
        Route::post('/trainer/update/{id}', 'update')->name('trainer.update');
        Route::delete('/trainer/{id}', 'destroy')->name('trainer.destroy');
        Route::delete('/trainer/sociallink/{id}', 'socialLinkDestroy')->name('trainer.socialLinkDestroy');
        Route::get('/trainer/status/{id}', 'status')->name('trainer.status');
    });

    Route::controller(ProductController::class)->group(function () {
        Route::get('/product', 'index')->name('product.index');
        Route::get('/product/create', 'create')->name('product.create');
        Route::post('/product/store', 'store')->name('product.store');
        Route::get('/product/edit/{id}', 'edit')->name('product.edit');
        Route::post('/product/update/{id}', 'update')->name('product.update');
        Route::delete('/product/{id}', 'destroy')->name('product.destroy');
        Route::get('/product/status/{id}', 'status')->name('product.status');
    });

    Route::controller(TestimonialController::class)->group(function () {
        Route::get('/testimonial', 'index')->name('testimonial.index');
        Route::get('/testimonial/create', 'create')->name('testimonial.create');
        Route::post('/testimonial/store', 'store')->name('testimonial.store');
        Route::get('/testimonial/update/{id}', 'edit')->name('testimonial.edit');
        Route::post('/testimonial/update/{id}', 'update')->name('testimonial.update');
        Route::delete('/testimonial/{id}', 'destroy')->name('testimonial.destroy');
        Route::delete('/testimonial/sociallink/{id}', 'socialLinkDestroy')->name('testimonial.LinkDestroy');
        Route::get('/testimonial/status/{id}', 'status')->name('testimonial.status');
    });

    Route::controller(SettingController::class)->group(function () {
        Route::get('/system/setting', 'index')->name('systemsetting');
        Route::post('/system/setting', 'update')->name('systemsetting.update');
        Route::get('/system/mail', 'mailSetting')->name('mailsetting');
        Route::post('/system/mail', 'mailSettingUpdate')->name('mail.setting.update');
        Route::get('/system/profile', 'profileindex')->name('profilesetting');
    });

    Route::controller(SocialmediaController::class)->group(function () {
        Route::get('/system/social', 'index')->name('socialmedia');
        Route::post('/system/social', 'update')->name('socialmedia.update');
        Route::delete('/system/social/{id}', 'destroy')->name('socialmedia.delete');
    });

    Route::controller(DynamicpageController::class)->group(function () {
        Route::get('/dynamic-page', 'index')->name('dynamic_page');
        Route::get('/dynamic-page/create', 'dynamicPageCreate')->name('dynamic_page.create');
        Route::post('/dynamic-page/create', 'dynamicPageStore')->name('dynamic_page.store');
        Route::get('/dynamic-page/update/{id}', 'dynamicPageEdit')->name('dynamic_page.edit');
        Route::post('/dynamic-page/update/{id}', 'dynamicPageUpdate')->name('dynamic_page.update');
        Route::delete('/dynamic-page/delete/{id}', 'dynamicPageDelete')->name('dynamic_page.delete');
        Route::get('/dynamic-page/status/{id}', 'status')->name('dynamic_page.status');
    });

    Route::controller(SubscriptionserviceController::class)->group(function () {
        Route::get('/subscription', 'index')->name('subscription.index');
        Route::get('/subscription/create', 'create')->name('subscription.create');
        Route::post('/subscription/store', 'store')->name('subscription.store');
        Route::get('/subscription/update/{id}', 'edit')->name('subscription.edit');
        Route::post('/subscription/update/{id}', 'update')->name('subscription.update');
        Route::delete('/subscription/{id}', 'destroy')->name('subscription.destroy');
        Route::get('/subscription/status/{id}', 'status')->name('subscription.status');
    });

    Route::controller(WorkoutplanController::class)->group(function () {
        Route::get('/workoutplan', 'index')->name('workoutplan.index');
        Route::get('/workoutplan/status/{id}', 'status')->name('workoutplan.status');
    });

    Route::controller(PlanController::class)->group(function () {
        Route::get('/{id}/plan', 'index')->name('user.plan');
        Route::get('/plan/create/{id}', 'create')->name('plan.create');
        Route::post('/plan/store/{id}', 'store')->name('plan.store');
        Route::get('plan/edit/{id}', 'edit')->name('plan.edit');
        Route::put('plan/update/{id}', 'update')->name('plan.update');
        Route::delete('plan/delete/{id}', 'destroy')->name('plan.destroy');
        Route::get('plan/status/{id}', 'status')->name('plan.status');
    });

    Route::controller(SubscribesController::class)->group(function () {
        Route::get('/subscribes', 'index')->name('subscribes.index');
        Route::delete('subscribes/delete/{id}', 'destroy')->name('subscribes.destroy');
        Route::get('subscribes/status/{id}', 'status')->name('subscribes.status');
    });

    Route::controller(QuestionController::class)->group(function () {
        Route::get('/question', 'index')->name('question.index');
        Route::post('/question/store', 'store')->name('question.store');
        Route::get('/question/edit/{id}', 'edit')->name('question.edit');
        Route::delete('/question/delete/{id}', 'destroy')->name('question.destroy');
        Route::get('/question/status/{id}', 'status')->name('question.status');
    });

    Route::controller(OptionController::class)->group(function () {
        Route::get('/{id}/option', 'index')->name('question.option');
        Route::get('/option/create/{id}', 'create')->name('option.create');
        Route::post('/option/store/{id}', 'store')->name('option.store');
        Route::get('option/edit/{id}', 'edit')->name('option.edit');
        Route::put('option/update/{id}', 'update')->name('option.update');
        Route::delete('option/delete/{id}', 'destroy')->name('option.destroy');
        Route::get('option/status/{id}', 'status')->name('option.status');
    });

    Route::controller(ConsultationController::class)->group(function () {
        Route::get('/consultation', 'index')->name('consultation.index');
    });

    Route::post('/update-profile', [ProfileController::class, 'UpdateProfile'])->name('update.profile');

    Route::post('/update-profile-password', [ProfileController::class, 'updatePassword'])->name('update.profilePassword');

    Route::post('/profile/picture/upload', [ProfileController::class, 'uploadProfilePicture'])->name('profilePictureUpload');

});
