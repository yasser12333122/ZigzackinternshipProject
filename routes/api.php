<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\DistributionTypeController;
use App\Http\Controllers\FestivalController;
use App\Http\Controllers\Festival_video_Controller;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReviewController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post("/register",[AuthController::class,"register"]);
Route::post("/login",[AuthController::class,"login"]);

Route::post("/roles",[RoleController::class,"createRole"]);

Route::get('/users', [UserController::class, 'listUsers']);
Route::get('/users/{id}', [UserController::class, 'showUserById']);
Route::put('/updateusers/{id}', [UserController::class, 'updateUser']);
Route::delete('/deleteusers/{id}', [UserController::class, 'deleteUser']);

Route::post("/create_category",[CategoryController::class,"createCategory"]);
Route::get("/list_categories",[CategoryController::class,"listCategories"]);
Route::get("/show_category/{id}",[CategoryController::class,"showCategoryById"]);
Route::put("/update_category/{id}",[CategoryController::class,"updateCategory"]);
Route::delete("/delete_category/{id}",[CategoryController::class,"deleteCategory"]);

Route::post("/upload_video",[VideoController::class,"createVideo"]);
Route::get("/list_videos",[VideoController::class,"listVideos"]);
Route::get("/show_video/{id}",[VideoController::class,"showVideoById"]);
Route::put("/update_video/{id}",[VideoController::class,"updateVideo"]);
Route::delete("/delete_video/{id}",[VideoController::class,"deleteVideo"]);

Route::post("/create_distribution_type",[DistributionTypeController::class,"createDistributionType"]);
Route::get("/list_distribution_types",[DistributionTypeController::class,"listDistributionTypes"]);
Route::get("/show_distribution_type/{id}",[DistributionTypeController::class,"showDistributionTypeById"]);
Route::put("/update_distribution_type/{id}",[DistributionTypeController::class,"updateDistributionType"]);
Route::delete("/delete_distribution_type/{id}",[DistributionTypeController::class,"deleteDistributionType"]);

// Route::get("/testing",[DistributionTypeController::class,"testFunction"]); // Example route for testing purposes

Route::post("/create_festival",[FestivalController::class,"createFestival"]);
Route::get("/list_festivals",[FestivalController::class,"listFestivals"]);
Route::get("/show_festival/{id}",[FestivalController::class,"showFestivalById"]);
Route::put("/update_festival/{id}",[FestivalController::class,"updateFestival"]);
Route::delete("/delete_festival/{id}",[FestivalController::class,"deleteFestival"]);

Route::post("/add_video_to_festival", [Festival_video_Controller::class, 'addVideoToFestival']);
Route::get("/listfestival_videos", [Festival_video_Controller::class, 'listFestivalVideos']);
Route::get("/festival_videos/{id}", [Festival_video_Controller::class, 'getVideosByFestival']);
Route::delete("/delete_festival_video/{id}", [Festival_video_Controller::class, 'deleteFestivalVideo']);

Route::post(("/create_payment"), [PaymentController::class, 'createPayment']);
Route::get("/list_payments", [PaymentController::class, 'listPayments']);
Route::get("/show_payment/{id}", [PaymentController::class, 'showPaymentById']);
Route::delete("/delete_payment/{id}", [PaymentController::class, 'deletePayment']);

Route::post("/create_review", [ReviewController::class, 'createReview']);
Route::get("/list_reviews", [ReviewController::class, 'listReviews']);
Route::get("/show_review/{id}", [ReviewController::class, 'showReviewById']);
Route::put("/update_review/{id}", [ReviewController::class, 'updateReview']);
Route::delete("/delete_review/{id}", [ReviewController::class, 'deleteReview']);




