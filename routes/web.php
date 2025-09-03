<?php

use Illuminate\Support\Facades\Route;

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



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

require __DIR__.'/auth.php';


Route::get('/', function () {
    return view('home');
})->name("home");






/*Route::get('/newpublication', function () {
    return view('newpublication');
})->name("newpublication");*/



Route::get('/newpublication', 'App\Http\Controllers\NewPost@newpostshow')->name('newpublication');
Route::get('/usersbalance', 'App\Http\Controllers\NewPost@usersbalancesshow')->name('usersbalance');
Route::get('/categories', 'App\Http\Controllers\NewPost@categoriesshow')->name('categories');
Route::post('/categories/delete', 'App\Http\Controllers\NewPost@categorydelete')->name("delete-category");
Route::post('/newcategory', 'App\Http\Controllers\NewPost@newcategory')->name('newcategory');
Route::post('/newauthor', 'App\Http\Controllers\NewPost@newauthor')->name('newauthor');
Route::post('/categories/edit', 'App\Http\Controllers\NewPost@modifycategory')->name("modifycategory");
Route::post('/authors/edit', 'App\Http\Controllers\NewPost@modifyauthor')->name("modifyauthor");
Route::get('/authors', 'App\Http\Controllers\NewPost@authorsshow')->name('authors');
Route::post('/authors/delete', 'App\Http\Controllers\NewPost@authordelete')->name("authordelete");

Route::get('/login', function () {
    return view('loginuser');
})->name("loginuser");

Route::post('/login/submit', 'App\Http\Controllers\Auth\AuthenticatedSessionController@store')->name("log-form");

Route::get('/registration', function () {
    return view('registration');
})->name("registration");




Route::post('/registration/submit', 'App\Http\Controllers\Auth\RegisteredUserController@store')->name("reg-form");

Route::post('/newpublication/submit', 'App\Http\Controllers\NewPost@newpost')->name("newpub-form");
Route::post('/newcomment/submit', 'App\Http\Controllers\CommentsController@newcomment')->name("newcomment-form");
Route::post('/userprofile/submit', 'App\Http\Controllers\ProfileController@subscribetouser')->name("subscribe-form");
Route::post('/userunsubscribe/submit', 'App\Http\Controllers\ProfileController@unsubscribetouser')->name("unsubscribe-form");
Route::post('/requesttouser/submit', 'App\Http\Controllers\ProfileController@requesttouser')->name("requesttouser-form");

Route::post('/incommingrequests/submit', 'App\Http\Controllers\ProfileController@acknowledgerequest')->name("requesttouser-ack");

Route::post('/cancelrequest/submit', 'App\Http\Controllers\ProfileController@rejecterequest')->name("requesttouser-reject");




Route::post('/edittravel/submit', 'App\Http\Controllers\NewPost@onepostmodifysave')->name("modifypub-form");



Route::get('/users', function () {
    return view('users');
});
//Route::get('/posts', 'App\Http\Controllers\NewPost@allpublicposts')->name("publicposts");
Route::get('/bookspublic', 'App\Http\Controllers\NewPost@indexsearch')->name('allposts.indexsearch');
Route::get('/allbooks', 'App\Http\Controllers\NewPost@allposts')->name('allposts');
Route::get('/books', 'App\Http\Controllers\NewPost@index')->name('posts.index');


Route::get('/mytransactions', 'App\Http\Controllers\ProfileController@incomingrequests')->name("incommingrequests");


Route::get('/myfeed', 'App\Http\Controllers\NewPost@myposts')->name("myposts");
//Route::get('/myprofile', 'App\Http\Controllers\ProfileController@showMeMyProfile')->name("myprofilepublic");

Route::get('/books/{id}', 'App\Http\Controllers\NewPost@onepostshow')->name("onepost");


Route::get('user/{id}', 'App\Http\Controllers\ProfileController@showUserProfile')->name("profilepublic");
Route::get('/myprofile', 'App\Http\Controllers\ProfileController@myProfile')->name("myprofile");
Route::post('/editprofile', 'App\Http\Controllers\ProfileController@modifyprofile')->name("edit-profile");

Route::post('/buybook', 'App\Http\Controllers\NewPost@buybook')->name("buybook-form");



Route::get('/editpostbook/{id}', 'App\Http\Controllers\NewPost@onepostmodifyshow')->name("postmodify");


Route::get('/postbookdelete/{id}', 'App\Http\Controllers\NewPost@onepostdelete')->name("postdelete");
