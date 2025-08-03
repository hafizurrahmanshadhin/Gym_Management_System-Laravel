<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\ProfileShare;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\ResultController;
use App\Http\Controllers\Auth\SocialLoginController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\TrainerController;
use App\Http\Controllers\Frontend\SubscribesController;
use App\Http\Controllers\Frontend\UserDetailController;
use App\Http\Controllers\Backend\ConsultationController;
use App\Http\Controllers\Frontend\ContactFormController;
use App\Http\Controllers\Frontend\DynamicPageController;
use App\Http\Controllers\Frontend\TestimonialController;
use App\Http\Controllers\Frontend\ProfileShareController;
use App\Http\Controllers\Frontend\UserFeedbackController;
use App\Http\Controllers\Frontend\QuestionAnswerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
 */

Route::get('/', [HomeController::class, 'index'])->name('indexPage');

Route::get('/about', [AboutController::class, 'index'])->name('aboutPage');

Route::get('/testimonials', [TestimonialController::class, 'index'])->name('testimonialPage');

Route::get('/contact', [ContactController::class, 'index'])->name('contactPage');

Route::get('/trainer/{slug}', [TrainerController::class, 'index'])->name('trainerProfile');

Route::get('/profile', [RegisterController::class, 'update'])->name('profile.update');

Route::post('/update-user', [HomeController::class, 'UpdateUser'])->name('update.user');

Route::get('/login/google', [SocialLoginController::class, 'googleRedirect'])->name('login.google');

Route::get('/login/google/callback', [SocialLoginController::class, 'googleCallback']);

Route::get('/login/facebook', [SocialLoginController::class, 'facebookRedirect'])->name('login.facebook');

Route::get('/login/facebook/callback', [SocialLoginController::class, 'facebookCallback']);

Route::get('page/{page_slug}', [DynamicPageController::class, 'index'])->name('custom.page');

Route::post('/update-password', [HomeController::class, 'updatePassword'])->name('update.password');

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/result', [ResultController::class, 'index'])->name('resultPage');

    Route::get('/question', [QuestionAnswerController::class, 'index'])->name('question');

    Route::get('/measurment', [QuestionAnswerController::class, 'measurment'])->name('measurment');

    Route::post('/measurment/store', [QuestionAnswerController::class, 'measurmentStore'])->name('measurment.store');

    Route::post('/answers/store', [QuestionAnswerController::class, 'store'])->name('answer.store');

    Route::get('/dashboard', [UserDetailController::class, 'showProfile'])->name('profile.show');

    Route::post('/profile/picture/upload',
        [UserDetailController::class, 'uploadProfilePicture'])->name('profile.picture.upload');

    Route::post('/user-details', [UserDetailController::class, 'store'])->name('user-details.store');

    Route::put('/user-details/{id}', [UserDetailController::class, 'update'])->name('user-details.update');

    Route::post('/profile/upload', [UserFeedbackController::class, 'store'])->name('file.store');
});

Route::post('/contact/send', [ContactFormController::class, 'sendContactForm'])->name('contact.send');

Route::post('/store-question-in-session', [
    App\Http\Controllers\Backend\QuestionController::class, 'storeQuestionInSession'
])->name('store.question.in.session');

Route::middleware(['checkUserRole'])->group(function () {
    Route::post('/store-date', [ConsultationController::class, 'storeDate'])->name('consultation.storeDate');
});

Route::post('/subscribes',
    [SubscribesController::class, 'subscribeRequest'])->name('subscribe.request')->middleware('checkSubscription');

Route::get('/shareprofile/{id}', [ProfileShareController::class, 'index'])->name('share.profile');

Auth::routes();
