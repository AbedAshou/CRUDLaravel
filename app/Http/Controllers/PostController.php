<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;

class PostController extends Controller
{
    public function index(){
        $postsFromDB = Post::all();
       
         return view('posts.index' , ['posts' => $postsFromDB ]);
    }
    public function show($postId){
        $singpostsDB = Post::findOrFail($postId); 
      
        return view( 'posts.show', ['post' => $singpostsDB])  ;
    }
    public function create(){
        $users = User::all();
        
        return view('posts.create' ,['users' => $users]);
    }
    public function store(){
        request()->validate([
            'title' => ['required','min:6'],
            'description' => ['required', 'min:10'],
            'post_creat' => ['required' , 'exists:users,id'],
        ]);
        $data = request()->all();
        $title = request()->title;
        $description = request()->description;
        $postCreator = request()->post_creat;

        $post = new Post ;
        $post->title  = $title ;
        $post->description = $description;
        $post->user_id = $postCreator;
        $post->save();
       
        return  to_route('posts.index');
    }
         
    public function edit($postId){
        $users = User::all();
        $singpostsDB = Post::findOrFail($postId); 
        return view('posts.edit', ['users'=> $users , 'post'=> $singpostsDB]) ;
    }
    public function update($postId){
         request()->validate([
            'title' => ['required','min:6'],
            'description' => ['required', 'min:10'],
            'post_creat' => ['required' , 'exists:users,id'],
        ]);
        $data = request()->all();
        $title = request()->title;
        $description = request()->description;
        $postCreator = request()->post_creat;
        

        $singpostsDB = Post::findOrFail($postId); 
        $singpostsDB->update([
            'title' => $title ,
            'description'  => $description,
             'user_id'   =>   $postCreator,
        ]);

         return  to_route('posts.show' ,$postId);
    }
    public function destroy($postId){
        $post = Post::findOrFail($postId); 
        $post->delete();
        return to_route('posts.index'); 
    }
}
