<?php


use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});


Route::get('fetch_treatment_category', 'AuthController@fetch_treatment_category');
Route::get('fetch_treatment_single', 'AuthController@fetch_treatment_single');
Route::get('fetch_real_results', 'AuthController@fetch_real_results');

Route::get('fetch_blog_list', 'AuthController@fetch_blog_list');
Route::get('all_treatment_category', 'AuthController@all_treatment_category');
Route::get('fetch_blog_single', 'AuthController@fetch_blog_single');
Route::get('fetch_press_media_list', 'AuthController@fetch_press_media_list');
Route::get('fetch_pressMedia_single', 'AuthController@fetch_pressMedia_single');
Route::get('fetch_real_results_single', 'AuthController@fetch_real_results_single');
Route::get('fetch_blog_tags_list', 'AuthController@fetch_blog_tags_list');
Route::get('fetch_gallery', 'AuthController@fetch_gallery');
Route::get('fetch_reviews', 'AuthController@fetch_reviews');
Route::get('fetch_video_testimonial', 'AuthController@fetch_video_testimonial');
Route::get('fetch_video_testimonial_frohome', 'AuthController@fetch_video_testimonial_frohome');



Route::get('fetch_category_banner_video', 'AuthController@fetch_category_banner_video');
Route::get('fetch_videos_category', 'AuthController@fetch_videos_category');
Route::get('fetch_videos_single', 'AuthController@fetch_videos_single');
Route::get('fetch_popular_videos', 'AuthController@fetch_popular_videos');
Route::get('fetch_menu', 'AuthController@fetch_menu');

Route::get('fetch_metatags', 'AuthController@fetch_metatags');
Route::get('fetch', 'AuthController@fetch');





Route::post('Post_appoitment_form', 'AuthController@Post_appoitment_form');
Route::post('Post_contact_form', 'AuthController@Post_contact_form');

Route::post('Post_callback_form', 'AuthController@Post_callback_form');
Route::post('Post_lp_form', 'AuthController@Post_lp_form');



Route::get('fetch_Banner_offers_list', 'AuthController@fetch_Banner_offers_list');
Route::get('fetch_offers_list', 'AuthController@fetch_offers_list');
Route::get('fetch_Offer_single', 'AuthController@fetch_Offer_single');

// Uae Website
Route::get('fetch_treatment_category_uae', 'AuthUaeController@fetch_treatment_category');
Route::get('fetch_treatment_category_url_uae', 'AuthUaeController@fetch_treatment_category_url');
Route::get('fetch_treatment_single_uae', 'AuthUaeController@fetch_treatment_single');
Route::get('fetch_real_results_uae', 'AuthUaeController@fetch_real_results');

Route::get('fetch_blog_list_uae', 'AuthUaeController@fetch_blog_list');
Route::get('all_treatment_category_uae', 'AuthUaeController@all_treatment_category');
Route::get('fetch_blog_single_uae', 'AuthUaeController@fetch_blog_single');
Route::get('fetch_press_media_list_uae', 'AuthUaeController@fetch_press_media_list');
Route::get('fetch_pressMedia_single_uae', 'AuthUaeController@fetch_pressMedia_single');
Route::get('fetch_real_results_single_uae', 'AuthUaeController@fetch_real_results_single');
Route::get('fetch_blog_tags_list_uae', 'AuthUaeController@fetch_blog_tags_list');
Route::get('fetch_gallery_uae', 'AuthUaeController@fetch_gallery');
Route::get('fetch_reviews_uae', 'AuthUaeController@fetch_reviews');
Route::get('fetch_video_testimonial_uae', 'AuthUaeController@fetch_video_testimonial');
Route::get('fetch_video_testimonial_frohome_uae', 'AuthUaeController@fetch_video_testimonial_frohome');



Route::get('fetch_category_banner_video_uae', 'AuthUaeController@fetch_category_banner_video');
Route::get('fetch_videos_category_uae', 'AuthUaeController@fetch_videos_category');
Route::get('fetch_videos_single_uae', 'AuthUaeController@fetch_videos_single');
Route::get('fetch_popular_videos_uae', 'AuthUaeController@fetch_popular_videos');
Route::get('fetch_menu_uae', 'AuthUaeController@fetch_menu');

Route::get('fetch_metatags_uae', 'AuthUaeController@fetch_metatags');
Route::get('fetch_uae', 'AuthUaeController@fetch');





Route::post('Post_appoitment_form_uae', 'AuthUaeController@Post_appoitment_form');
Route::post('Post_contact_form_uae', 'AuthUaeController@Post_contact_form');
Route::post('Post_callback_form_uae', 'AuthUaeController@Post_callback_form');
Route::post('Post_lp_form_uae', 'AuthUaeController@Post_lp_form');



Route::get('fetch_Banner_offers_list_uae', 'AuthUaeController@fetch_Banner_offers_list');
Route::get('fetch_offers_list_uae', 'AuthUaeController@fetch_offers_list');
Route::get('fetch_Offer_single_uae', 'AuthUaeController@fetch_Offer_single');





