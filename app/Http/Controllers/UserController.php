<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
class UserController extends Controller
{
    public function ShowDataInHome(){
        $post=Post::all();
        return view('home', compact('post'));
    }
    public function showFullPost($id){
        $post=Post::findOrFail($id);
        return view('fullpost', compact('post'));
    }
    public function profile(Request $request)
    {
        return view('profile', ['user' => $request->user()]);
    }
    
    public function index(Request $request)
    {
            return view('dashboard');
    }
       
     public function admin(Request $request)
    {
            return view('admin.dashboard');
    }
        public function addpost()
    {
        return view('addpost');
    }
    public function createpost(Request $request){
        $post=new Post();
        $post->title=$request->title;
        $post->description=$request->description;
        $image=$request->image;
        $imagename = time().'.'.$image->getClientOriginalExtension();
        
        $post->image=$imagename;
        $post->user_name=Auth::user()->name;
        $post->user_id=Auth::user()->id;
        $post->save();
        if($post){
            $request->image->move('img', $imagename);
            return redirect()->route('dashboard.addpost')->with('status', 'Post created successfully');
        }
    }
}
