<?php

namespace App\Http\Controllers;



use Illuminate\Http\Request;
use App\Http\Requests\NewPostRequest;
use App\Models\posts;
use App\Models\sliders;
use App\Models\users;
use App\Models\mybooks;
use App\Models\transactions;
use App\Models\comments;
use App\Models\bookcategory;
use App\Models\authors;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Str;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;


class NewPost extends Controller
{



public function categoriesshow(){


if(Auth::check() && Auth::user()->role === 'admin'){

	$categories = DB::table('bookcategory')
    ->select('bookcategory.*')
    ->orderBy('bookcategory.categoryname', 'asc')
    ->get();

return view('categories', ['data'=>$categories]);}
else{
return response()->view('errors.403', [], 403);
}
}

public function usersbalancesshow(){


if(Auth::check() && Auth::user()->role === 'admin'){

	$usersbills = DB::table('users')
    ->select('users.*')
    ->orderBy('users.name', 'asc')
    ->get();

return view('usersbalance', ['data'=>$usersbills]);}
else{
return response()->view('errors.403', [], 403);
}
}

public function authorsshow(){


if(Auth::check() && Auth::user()->role === 'admin'){

	$authors = DB::table('authors')
    ->select('authors.*')
    ->orderBy('authors.authorname', 'asc')
    ->get();

return view('authors', ['data'=>$authors]);}
else{
return response()->view('errors.403', [], 403);
}
}


public function categorydelete(Request $req) {
    $id = $req->idcategory;

    try {
        DB::table('bookcategory')
            ->where('id', $id)
            ->delete();

        return redirect()->route('categories')->with('success', 'Категория удалена!');
    } catch (QueryException $e) {
        // Код ошибки SQL 1451 означает, что удаление невозможно из-за связей
        if ($e->getCode() == '23000') {
            return redirect()->route('categories')->with('success', 'Категория не может быть удалена, есть книги с этой категорией!');
        }

        // Для других ошибок — можно вывести общее сообщение
        return redirect()->route('categories')->with('success', 'Произошла ошибка при удалении категории.');
    }
}

public function authordelete(Request $req) {
    $id = $req->idcategory;

    try {
        DB::table('authors')
            ->where('id', $id)
            ->delete();

        return redirect()->route('authors')->with('success', 'Автор удален!');
    } catch (QueryException $e) {
        // Код ошибки SQL 1451 означает, что удаление невозможно из-за связей
        if ($e->getCode() == '23000') {
            return redirect()->route('authors')->with('success', 'Автор не может быть удален, есть книги с этим автором!');
        }

        // Для других ошибок — можно вывести общее сообщение
        return redirect()->route('authors')->with('success', 'Произошла ошибка при удалении автора.');
    }
}


public function modifycategory(Request $req) {
  $id = $req->idcategory;

             $category = bookcategory::find($id);
             $category->categoryname = $req->categoryname;
             $category->save();
             return redirect()->route('categories')->with('success', 'Изменения сохранены!');

}

public function modifyauthor(Request $req) {
  $id = $req->idcategory;

             $author = authors::find($id);
             $author->authorname = $req->categoryname;
             $author->save();
             return redirect()->route('authors')->with('success', 'Изменения сохранены!');

}

public function newcategory(Request $req) {

             $newcategory = bookcategory::create([
	           'categoryname' =>$req->categoryname
]);

             return redirect()->route('categories')->with('success', 'Новая категория добавлена!');

}

public function newauthor(Request $req) {

             $newauthor = authors::create([
	           'authorname' =>$req->categoryname
]);

             return redirect()->route('authors')->with('success', 'Новый автор добавлен!');

}


public function newpostshow(){

	$categories = DB::table('bookcategory')
    ->select('bookcategory.*')
    ->orderBy('bookcategory.categoryname', 'asc')
    ->get();


    $authors = DB::table('authors')
    ->select('authors.*')
    ->orderBy('authors.authorname', 'asc')
    ->get();

return view('newpublication', ['data'=>$categories, 'authors'=>$authors]);
}



	public function buybook(Request $req){
		$user = Auth::user();
		$buyerid =$user->id;
		$userbalance =$user->balance;

////////Book's price  and id /////////////////////
$bookprice = $req->price;
$bookid = $req->bookid;

/////////////////////////////////////////////
if ($userbalance>=$bookprice){

$newbalance = $userbalance - $bookprice;

$newtransaction = transactions::create([
			'userid' =>$buyerid,
			'cost' =>$bookprice,
			'comment' => 'Покупка книги',
			'transactiontype' => 'deduction',
			'purchasebookid' =>$bookid
			]);

$newbook = mybooks::create([
	'userid' =>$buyerid,
	'bookid' =>$bookid
]);

 $userprofile = User::find($buyerid);
 $userprofile->balance = $newbalance;
 $userprofile->save();
 return redirect()->route('myprofile')->with('success', 'Вы успешно купили книгу!');

} else{

 return redirect()->route('myprofile')->with('error', 'На балансе не хватает средств!');

}


	}

	public function newpost(NewPostRequest $req){
		$user = Auth::user();
		$userid =$user->id;
		/// Валидация в laravel встроенная
		$post = posts::create([
			'userid' =>$userid,
			'caption' => $req->caption,
			'content' => $req->content,
			'tags' => mb_strtolower($req->tags),
			'price' => $req->price,
			'status' => $req->status,
			'author' => $req->author,
			'avb' => $req->is_available,
			'category' => $req->category,
			'publicyear' => $req->year

			]);




	//Проверка есть ли изображение
		if ($req->hasFile('postimg')){
			$extension = $req -> file('postimg')-> getClientOriginalExtension();
			///Создание имя файла
			$filename = $post->id. '.'.$extension;
			/////Сохранение в паку
			

			
			//////
		$path =$req->file('postimg')->storeAs('public/postimages', $filename);
			
			
			rename(
    storage_path('app/public/postimages/' . $filename),
    public_path('storage/postimages/' . $filename));

	$post-> update(['postimg'=> 'postimages/'.$filename]);
		}




		else{
			
			$post-> update(['postimg'=> 'postimages/'.'default.png']);
			return	redirect()->route('myprofile')->with('success', 'Ваш пост опубликован!');}




		//Проверка есть ли файл книги
		
		if ($req->hasFile('bookfile')){
			$extension = $req -> file('bookfile')-> getClientOriginalExtension();
			///Создание имя файла
			$filename = $post->id. '.'.$extension;
			/////Сохранение в паку



			//////
		$path =$req->file('bookfile')->storeAs('public/postbooks', $filename);


			rename(
    storage_path('app/public/postbooks/' . $filename),
    public_path('storage/postbooks/' . $filename)
);



		/// Сохранение пути в таблице


			$post-> update(['bookfile'=> 'postbooks/'.$filename]);
			return	redirect()->route('myprofile')->with('success', 'Ваш пост опубликован!');



		}
	
		 
	}
	// Мои посты
	public function myposts(){
    $user = Auth::user();
    $userid = $user->id;

    $feed = DB::table('posts')
        ->leftJoin('subscribers', function ($join) use ($userid) {
            $join->on('subscribers.hosterid', '=', 'posts.userid')
                 ->where('subscribers.subscriberid', '=', $userid);
        })
        ->leftJoin('usersrequests', function ($join) use ($userid) {
            $join->on('usersrequests.hosterid', '=', 'posts.userid')
                 ->where('usersrequests.senderid', '=', $userid);
        })
        ->join('users', 'users.id', '=', 'posts.userid')
        ->where(function ($query) {
            $query->whereNotNull('subscribers.subscriberid') // ты подписан
                  ->orWhere('usersrequests.hosterack', '=', 1); // тебе дали доступ
        })
        ->select('posts.*', 'users.name')
        ->orderBy('posts.updated_at', 'desc') // 🔥 Сортировка по обновлению
        ->paginate(6);

    return view('myposts', ['data' => $feed]);
}



public function index(Request $request)
{
    $search = strtolower($request->input('search'));
    $category = $request->input('category');
    $author = $request->input('author');
    $year = $request->input('year');

    $query = DB::table('posts')
        ->join('users', 'users.id', '=', 'posts.userid')
        ->join('bookcategory', 'bookcategory.id', '=', 'posts.category')
        ->join('authors', 'authors.id', '=', 'posts.author')
        ->select('posts.*', 'users.name', 'bookcategory.categoryname', 'authors.authorname')
        ->orderByDesc('posts.updated_at');

    if (!empty($search)) {
        $keywords = explode(' ', $search);
        $query->where(function ($q) use ($keywords) {
            foreach ($keywords as $word) {
                $q->orWhere('posts.caption', 'like', "%$word%")
                  ->orWhere('posts.content', 'like', "%$word%")
                  ->orWhere('posts.tags', 'like', "%$word%")
                  ->orWhere('bookcategory.categoryname', 'like', "%$word%")
                  ->orWhere('authors.authorname', 'like', "%$word%");
            }
        });
    }

    if (!empty($category)) {
        $query->where('bookcategory.id', $category);
    }

    if (!empty($author)) {
        $query->where('authors.id', $author);
    }

    if (!empty($year)) {
        $query->where('posts.publicyear', $year);
    }

    $data = $query->paginate(6)->withQueryString();

    return view('posts', compact('data'));
}


    public function indexsearch(Request $request){
      $search = strtolower($request->input('search'));
    $category = $request->input('category');
    $author = $request->input('author');
    $year = $request->input('year');


      $query = DB::table('posts')
        ->join('users', 'users.id', '=', 'posts.userid')
        ->join('bookcategory', 'bookcategory.id', '=', 'posts.category')
        ->join('authors', 'authors.id', '=', 'posts.author')


        ->select('posts.*', 'users.name', 'bookcategory.categoryname', 'authors.authorname')
        ->where('posts.status', '=','active')
        ->where('posts.avb', '=',1)

        ->orderBy('posts.updated_at', 'desc');

        if (!empty($search)) {
        $keywords = explode(' ', $search);
        $query->where(function ($q) use ($keywords) {
            foreach ($keywords as $word) {
                $q->orWhere('posts.caption', 'like', "%$word%")
                  ->orWhere('posts.content', 'like', "%$word%")
                  ->orWhere('posts.tags', 'like', "%$word%")
                  ->orWhere('bookcategory.categoryname', 'like', "%$word%")
                  ->orWhere('authors.authorname', 'like', "%$word%");
            }
        });
    }

    if (!empty($category)) {
        $query->where('bookcategory.id', $category);
    }

    if (!empty($author)) {
        $query->where('authors.id', $author);
    }

    if (!empty($year)) {
        $query->where('posts.publicyear', $year);
    }

    $data = $query->paginate(6)->withQueryString();

    return view('posts', compact('data'));



    }
	
	


public function allposts(Request $request){
    $myid = auth()->id();

    $query = DB::table('posts')
        ->join('users', 'users.id', '=', 'posts.userid')
        ->join('bookcategory', 'bookcategory.id', '=', 'posts.category')
        ->join('authors', 'authors.id', '=', 'posts.author')


        ->select('posts.*', 'users.name', 'bookcategory.categoryname', 'authors.authorname')


        ->orderBy('posts.updated_at', 'desc');

    if ($request->filled('tags')) {
        $tags = explode(' ', strtolower($request->input('tags')));
        $query->where(function ($q) use ($tags) {
            foreach ($tags as $tag) {
                $q->where('posts.tags', 'like', "%$tag%");
            }
        });
    }

    $data = $query->paginate(6)->withQueryString();

    if ($request->ajax()) {
        return view('partials.postlist', ['data' => $data])->render();
    }

    return view('posts', ['data' => $data]);
}

	public function allpublicposts(Request $request){
    $myid = auth()->id();

    $query = DB::table('posts')
        ->join('users', 'users.id', '=', 'posts.userid')
        ->join('bookcategory', 'bookcategory.id', '=', 'posts.category')
        ->join('authors', 'authors.id', '=', 'posts.author')


        ->select('posts.*', 'users.name', 'bookcategory.categoryname', 'authors.authorname')
        ->where('posts.status', '=','active')
        ->where('posts.avb', '=',1)

        ->orderBy('posts.updated_at', 'desc');

    if ($request->filled('tags')) {
        $tags = explode(' ', strtolower($request->input('tags')));
        $query->where(function ($q) use ($tags) {
            foreach ($tags as $tag) {
                $q->where('posts.tags', 'like', "%$tag%");
            }
        });
    }

    $data = $query->paginate(6)->withQueryString();

    if ($request->ajax()) {
        return view('partials.postlist', ['data' => $data])->render();
    }

    return view('posts', ['data' => $data]);
}
	
	public function onepostshow($id){
		
		
		$post = DB::table('posts')
		    -> join('authors', 'authors.id', '=', 'posts.author')
		    -> join('bookcategory', 'bookcategory.id', '=', 'posts.category')
			-> select('posts.*','authors.authorname','bookcategory.categoryname' )
			-> where('posts.id', '=',$id)
			-> orderby('posts.updated_at', 'desc')
			-> first();



		
		$postcomments = DB::table('Comments')
			-> join('users', 'users.id', '=', 'Comments.userid')
			-> select('Comments.*','users.name')
			-> where('Comments.IdPost', '=',$id)
			-> orderby('Comments.updated_at', 'desc')
			-> get();
		

$user = Auth::user();
$userid =$user->id;

		
		$existsbook = mybooks::where('bookid', $id)
    ->where('userid',$userid)
    ->exists();
if ($existsbook) {
			$bokbuyed = "disabled";
			$bookavb ="1";


       } else {

			$bokbuyed = "";
			$bookavb ="0";

        }
		

		return view('onepost', ['data'=>$post, 'comments'=>$postcomments, 'bookbuyed'=>$bokbuyed, 'bookavb'=>$bookavb]);
	
		 
	}
	
	public function onepostmodifyshow($id){
			
		$post = new posts();

		$authors = DB::table('authors')
    ->select('authors.*')
    ->orderBy('authors.authorname', 'asc')
    ->get();

   $categories = DB::table('bookcategory')
    ->select('bookcategory.*')
    ->orderBy('bookcategory.categoryname', 'asc')
    ->get();




		
		
		
		//return view('myposts', ['data'=>$post-> where ('userid','=',$userid)->get()]); 
		return view('postmodify', ['data'=>$post->find($id), 'authors'=>$authors , 'categories'=>$categories]);
	
		 
	}
	public function onepostdelete($id){
	
		
		$post = new posts();
 $posts = DB::table('posts')
			
			-> select('posts.*')
			-> where('posts.id', '=',$id)	
			-> delete();	
		
		//return view('myposts', ['data'=>$post-> where ('userid','=',$userid)->get()]); 
		return	redirect()->route('myprofile')->with('success', 'Ваш пост удален!');}
	
	public function onepostmodifysave(NewPostRequest $req)
{
    $user = Auth::user();
    $userid = $user->id;

    $idpost = $req->post_id;
    $post = posts::find($idpost);

    if (!$post) {
        return redirect()->route('myprofile')->with('error', 'Пост не найден');
    }

if (is_null($req->is_available) ){
$avb =0;
} else{ $avb =1; }

    // Обновление основных данных
    $post->userid = $userid;
    $post->caption = $req->caption;
    $post->content = $req->content;
    $post->tags = mb_strtolower($req->tags);
    $post->category = $req->category;
    $post->author = $req->author;
    $post->avb = $avb;
    $post->status = $req->status;



    // Обработка изображения поста
    if ($req->hasFile('postimg')) {
        $extension = $req->file('postimg')->getClientOriginalExtension();
        $filename = $post->id . '.' . $extension;
        $path = $req->file('postimg')->storeAs('public/postimages', $filename);
        $post->postimg = 'postimages/' . $filename;

        rename(
            storage_path('app/public/postimages/' . $filename),
            public_path('storage/postimages/' . $filename)
        );
    }

    $post->save();



    return redirect()->route('myprofile')->with('success', 'Пост успешно обновлён!');
}
	
		 
	
}
