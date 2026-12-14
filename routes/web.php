<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FrontController;
use App\Mail\ChangeMail;
 
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::redirect('/','/ru');

Route::group(['prefix' => '{language?}'], function (){
Route::get('/', [UserController::class, 'index'])->name('home');

Route::get('/recover', 'App\Http\Controllers\MailController@recover')->name('recover');
Route::get('/email', 'App\Http\Controllers\MailController@sendEmail')->name('email.send');
Route::any('/check/{id?}', 'App\Http\Controllers\MailController@checkRandom')->name('check.random');

Route::any('/search_course/{page?}', [UserController::class, 'search_course'])->name('search_course');
Route::get('/course_popular', [UserController::class, 'course_popular'])->name('course_popular');
Route::get('/course_recommend', [UserController::class, 'course_recommend'])->name('course_recommend');
Route::get('/course_new', [UserController::class, 'course_new'])->name('course_new');


Route::get('/author/{id?}', [FrontController::class, 'author'])->name('author');
Route::get('/author_course/{id?}', [FrontController::class, 'author_course'])->name('author_course');
Route::get('/about', [FrontController::class, 'about'])->name('about');
Route::get('/repititor', [FrontController::class, 'repititor'])->name('repititor');
Route::get('/repititor_popular', [FrontController::class, 'repititor_popular'])->name('repititor_popular');
Route::get('/repititor_recommend', [FrontController::class, 'repititor_recommend'])->name('repititor_recommend');
Route::get('/repititor_new', [FrontController::class, 'repititor_new'])->name('repititor_new');
Route::get('/trener', [FrontController::class, 'trener'])->name('trener');
Route::get('/trener_popular', [FrontController::class, 'trener_popular'])->name('trener_popular');
Route::get('/trener_recommend', [FrontController::class, 'trener_recommend'])->name('trener_recommend');
Route::get('/trener_new', [FrontController::class, 'trener_new'])->name('trener_new');
Route::get('/news', [FrontController::class, 'news'])->name('news');
Route::get('/news/{id?}', [FrontController::class, 'news_single'])->name('news_single');
Route::get('/contact', [FrontController::class, 'contact'])->name('contact');

Route::get('/logout', [UserController::class, 'logout'])->name('logout');

Route::group(['middleware' => 'guest'], function () {
  	Route::get('/register', [UserController::class, 'register'])->name('register');
	Route::post('/register', [UserController::class, 'store'])->name('register.store');
	Route::get('/signup_stu', [UserController::class, 'signup_stu'])->name('signup_stu');
	Route::post('/signup_stu', [UserController::class, 'signup_stu_store'])->name('signup_stu.store');
	Route::get('/signup_tea', [UserController::class, 'signup_tea'])->name('signup_tea');
	Route::post('/signup_tea', [UserController::class, 'signup_tea_store'])->name('signup_tea.store');
	Route::get('/login', [UserController::class, 'login'])->name('login');
	Route::post('/login', [UserController::class, 'login_store'])->name('login.store');
});

// ------------------------------ AJAX REQUESTS ----------------------------------

Route::get('/get_category', 'App\Http\Controllers\Moderator\AjaxController@get_category')->name('get_category');
Route::get('/get_sub_category', 'App\Http\Controllers\Moderator\AjaxController@get_sub_category')->name('get_sub_category');
Route::get('/get_profile', 'App\Http\Controllers\Teacher\AjaxController@get_profile')->name('get_profile');
Route::get('/get_course_2', 'App\Http\Controllers\Teacher\AjaxController@get_course_2')->name('get_course_2');
Route::get('/get_district', 'App\Http\Controllers\Teacher\AjaxController@get_district')->name('get_district');
Route::get('/get_own_courses', 'App\Http\Controllers\Student\AjaxController@get_own_courses')->name('get_own_courses');
Route::get('/get_course_student', 'App\Http\Controllers\Student\AjaxController@get_course_student')->name('get_course_student');
Route::get('/course_by_cate', 'App\Http\Controllers\Student\AjaxController@course_by_cate')->name('course_by_cate');
Route::get('/get_search_courses', 'App\Http\Controllers\AjaxController@get_search_courses')->name('get_search_courses');
Route::get('/get_search_full', 'App\Http\Controllers\AjaxController@get_search_full')->name('get_search_full');

Route::get('/get_search_by_new', 'App\Http\Controllers\AjaxController@get_search_by_new')->name('get_search_by_new');
Route::get('/get_search_by_popular', 'App\Http\Controllers\AjaxController@get_search_by_popular')->name('get_search_by_popular');
Route::get('/get_search_by_recommend', 'App\Http\Controllers\AjaxController@get_search_by_recommend')->name('get_search_by_recommend');

Route::get('/get_category_teachers', 'App\Http\Controllers\AjaxController@get_category_teachers')->name('get_category_teachers');
Route::get('/get_search_results_with_types', 'App\Http\Controllers\AjaxController@get_search_results_with_types')->name('get_search_results_with_types');
Route::get('/get_search_results_teach', 'App\Http\Controllers\AjaxController@get_search_results_teach')->name('get_search_results_teach');
Route::get('/get_search_results_city', 'App\Http\Controllers\AjaxController@get_search_results_city')->name('get_search_results_city');
Route::get('/get_search_teach_bynew', 'App\Http\Controllers\AjaxController@get_search_teach_bynew')->name('get_search_teach_bynew');
Route::get('/get_search_with_types_bynew', 'App\Http\Controllers\AjaxController@get_search_with_types_bynew')->name('get_search_with_types_bynew');
Route::get('/get_search_with_types_byrecommend', 'App\Http\Controllers\AjaxController@get_search_with_types_byrecommend')->name('get_search_with_types_byrecommend');
Route::get('/get_search_teach_byrecommend', 'App\Http\Controllers\AjaxController@get_search_teach_byrecommend')->name('get_search_teach_byrecommend');
Route::get('/get_search_with_types_bypopular', 'App\Http\Controllers\AjaxController@get_search_with_types_bypopular')->name('get_search_with_types_bypopular');
Route::get('/get_search_teach_bypopular', 'App\Http\Controllers\AjaxController@get_search_teach_bypopular')->name('get_search_teach_bypopular');

Route::get('/get_search_district_without_check', 'App\Http\Controllers\AjaxController@get_search_district_without_check')->name('get_search_district_without_check');
Route::get('/get_search_bynew_without_check', 'App\Http\Controllers\AjaxController@get_search_bynew_without_check')->name('get_search_bynew_without_check');
Route::get('/get_search_byrecommend_without_check', 'App\Http\Controllers\AjaxController@get_search_byrecommend_without_check')->name('get_search_byrecommend_without_check');
Route::get('/get_search_bypopular_without_check', 'App\Http\Controllers\AjaxController@get_search_bypopular_without_check')->name('get_search_bypopular_without_check');

// ------------------------------ AJAX REQUESTS ----------------------------------


Route::group(['prefix' => 'teacher', 'middleware' => 'teacher'], function () {
	Route::get('/profile', 'App\Http\Controllers\Teacher\TeacherController@profile')->name('teacher.profile');
	Route::get('/dashboard', 'App\Http\Controllers\Teacher\TeacherController@dashboard')->name('teacher.dashboard');
	Route::get('/settings/{teacher?}', 'App\Http\Controllers\Teacher\TeacherController@settings')->name('teacher.settings');
	Route::put('/settings/save/{teacher?}', 'App\Http\Controllers\Teacher\TeacherController@settings_store')->name('teacher.settings_store');
	Route::get('/add_credit', 'App\Http\Controllers\Teacher\TeacherController@add_credit')->name('teacher.add_credit');
	Route::get('/statement', 'App\Http\Controllers\Teacher\TeacherController@statement')->name('teacher.statement');
	Route::post('/s_statement', 'App\Http\Controllers\Teacher\TeacherController@s_statement')->name('teacher.s_statement');
	Route::get('/new_course', 'App\Http\Controllers\Teacher\TeacherController@new_course')->name('teacher.new_course');
	Route::post('/new_course', 'App\Http\Controllers\Teacher\TeacherController@new_course_store')->name('teacher.new_course_store');
	Route::get('/course/{id?}', 'App\Http\Controllers\Teacher\TeacherController@course_edit')->name('teacher.course_edit');
	Route::put('/course/save/{id?}', 'App\Http\Controllers\Teacher\TeacherController@course_store')->name('teacher.course_store');	
	Route::get('/courses', 'App\Http\Controllers\Teacher\TeacherController@course_index')->name('teacher.course_index');
	Route::get('/invoice/{id?}', 'App\Http\Controllers\Teacher\TeacherController@invoice')->name('teacher.invoice');
	Route::put('/active_req/{id?}', 'App\Http\Controllers\Teacher\TeacherController@active_req')->name('teacher.active_req');
	Route::put('/blocked_req/{id?}', 'App\Http\Controllers\Teacher\TeacherController@blocked_req')->name('teacher.blocked_req');
	Route::get('/get_sms', 'App\Http\Controllers\Teacher\TeacherController@get_sms')->name('teacher.get_sms');
	Route::get('/get_cash', 'App\Http\Controllers\Teacher\TeacherController@get_cash')->name('teacher.get_cash');
});

Route::group(['prefix' => 'student', 'middleware' => 'student'], function () {
	Route::get('/profile', 'App\Http\Controllers\Student\StudentController@profile')->name('student.profile');
	Route::get('/student_courses/{course?}', 'App\Http\Controllers\Student\StudentController@student_courses')->name('student_courses');
	Route::get('/order_course/{id?}', 'App\Http\Controllers\Student\StudentController@order_course')->name('student.order_course');
	Route::get('/dashboard', 'App\Http\Controllers\Student\DashboardController@dashboard')->name('student.dashboard');
	Route::get('/settings/{student?}', 'App\Http\Controllers\Student\DashboardController@settings')->name('student.settings');
	Route::put('/settings/save/{student?}', 'App\Http\Controllers\Student\DashboardController@settings_store')->name('student.settings_store');
	Route::get('/add_credit', 'App\Http\Controllers\Student\DashboardController@add_credit')->name('student.add_credit');
	Route::get('/statement', 'App\Http\Controllers\Student\DashboardController@statement')->name('student.statement');
	Route::post('/s_statement', 'App\Http\Controllers\Student\DashboardController@s_statement')->name('student.s_statement');
	Route::get('/invoice/{id?}', 'App\Http\Controllers\Student\DashboardController@invoice')->name('student.invoice');
	
});

Route::group(['prefix' => 'admin', 'middleware' => 'admin'], function () {
	Route::get('/main', 'App\Http\Controllers\Admin\AdminController@index')->name('admin.main');
	Route::get('/profile/{user?}', 'App\Http\Controllers\Admin\AdminController@profile')->name('admin.profile');
	Route::put('/profile/save/{user?}', 'App\Http\Controllers\Admin\AdminController@profile_save')->name('admin.profile_save');
	Route::resource('/users', 'App\Http\Controllers\Admin\UsersController');
    Route::post('users/deleted/{id?}', 'App\Http\Controllers\Admin\UsersController@deleted')->name('users.deleted');
	Route::post('users/active/{id?}', 'App\Http\Controllers\Admin\UsersController@active')->name('users.active');
});

Route::group(['prefix' => 'moderator', 'middleware' => 'moderator'], function () {
	Route::get('/main', 'App\Http\Controllers\Moderator\ModeratorController@index')->name('moderator.main');
	Route::get('/teachers', 'App\Http\Controllers\Moderator\TeacherController@index')->name('moderator.teachers');
	// =============================================================================
    Route::any('/s_teachers', 'App\Http\Controllers\Moderator\TeacherController@s_index')->name('moderator.s_teachers');
	// ============================ end =================================================
    Route::post('teachers/active/{teacher?}', 'App\Http\Controllers\Moderator\TeacherController@active')->name('teachers.active');
	Route::post('teachers/blocked/{teacher?}', 'App\Http\Controllers\Moderator\TeacherController@blocked')->name('teachers.blocked');
	Route::get('/students', 'App\Http\Controllers\Moderator\StudentController@index')->name('moderator.students');
	// =============================================================================
	Route::any('/s_students', 'App\Http\Controllers\Moderator\StudentController@s_index')->name('moderator.s_students');
	// ============================= end ================================================
	Route::post('students/active/{student?}', 'App\Http\Controllers\Moderator\StudentController@active')->name('students.active');
	Route::post('students/blocked/{student?}', 'App\Http\Controllers\Moderator\StudentController@blocked')->name('students.blocked');
	Route::get('/courses', 'App\Http\Controllers\Moderator\CourseController@index')->name('moderator.courses');
	// =============================================================================
	Route::any('/s_courses', 'App\Http\Controllers\Moderator\CourseController@s_index')->name('moderator.s_courses');
	// ================================ end =============================================
	Route::post('courses/active/{course?}', 'App\Http\Controllers\Moderator\CourseController@active')->name('moderator.courses.active');
	Route::post('courses/blocked/{course?}', 'App\Http\Controllers\Moderator\CourseController@blocked')->name('moderator.courses.blocked');
	Route::post('courses/popular/{course?}', 'App\Http\Controllers\Moderator\CourseController@popular')->name('moderator.courses.popular');
	Route::post('courses/recommended/{course?}', 'App\Http\Controllers\Moderator\CourseController@recommended')->name('moderator.courses.recommended');
	Route::get('/rates', 'App\Http\Controllers\Moderator\RateController@index')->name('moderator.rates');
	Route::get('/profile/{user?}', 'App\Http\Controllers\Moderator\ModeratorController@profile')->name('moderator.profile');
	Route::put('/profile/save/{user?}', 'App\Http\Controllers\Moderator\ModeratorController@profile_save')->name('moderator.profile_save');
	Route::resource('/teach_types', 'App\Http\Controllers\Moderator\Teach_typeController');
	Route::resource('/categories', 'App\Http\Controllers\Moderator\CategoryController');
	Route::resource('/sub_categories', 'App\Http\Controllers\Moderator\Sub_categoryController');
	Route::resource('/cities', 'App\Http\Controllers\Moderator\CityController');
	Route::resource('/districts', 'App\Http\Controllers\Moderator\DistrictController');
	Route::resource('/news', 'App\Http\Controllers\Moderator\NewsController');
});

Route::group(['prefix' => 'economist', 'middleware' => 'economist'], function () {
	Route::get('/main', 'App\Http\Controllers\Economist\EconomistController@index')->name('economist.main');
	Route::get('/profile/{user?}', 'App\Http\Controllers\Economist\EconomistController@profile')->name('economist.profile');
	Route::put('/profile/save/{user?}', 'App\Http\Controllers\Economist\EconomistController@profile_save')->name('economist.profile_save');
	Route::get('/b_pluses_t', 'App\Http\Controllers\Economist\EconomistController@b_pluses_t')->name('economist.b_pluses_t');
	Route::get('/b_pluses_s', 'App\Http\Controllers\Economist\EconomistController@b_pluses_s')->name('economist.b_pluses_s');
	Route::post('/s_b_pluses_t', 'App\Http\Controllers\Economist\EconomistController@s_b_pluses_t')->name('economist.s_b_pluses_t');
	Route::post('/s_b_pluses_s', 'App\Http\Controllers\Economist\EconomistController@s_b_pluses_s')->name('economist.s_b_pluses_s');
	Route::get('/b_minuses_t', 'App\Http\Controllers\Economist\EconomistController@b_minuses_t')->name('economist.b_minuses_t');
	Route::get('/b_minuses_s', 'App\Http\Controllers\Economist\EconomistController@b_minuses_s')->name('economist.b_minuses_s');
	Route::post('/s_b_minuses_t', 'App\Http\Controllers\Economist\EconomistController@s_b_minuses_t')->name('economist.s_b_minuses_t');
	Route::post('/s_b_minuses_s', 'App\Http\Controllers\Economist\EconomistController@s_b_minuses_s')->name('economist.s_b_minuses_s');

	Route::get('/list_price', 'App\Http\Controllers\Economist\EconomistController@list_price')->name('economist.list_price');
	Route::get('/edit_price_t', 'App\Http\Controllers\Economist\EconomistController@edit_price_t')->name('economist.edit_price_t');
	Route::get('/edit_price_s', 'App\Http\Controllers\Economist\EconomistController@edit_price_s')->name('economist.edit_price_s');

	Route::post('/s_price_t', 'App\Http\Controllers\Economist\EconomistController@s_price_t')->name('economist.s_price_t');
	Route::post('/s_price_s', 'App\Http\Controllers\Economist\EconomistController@s_price_s')->name('economist.s_price_s');
});

});


