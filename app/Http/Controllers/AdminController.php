<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\support\Facades\Auth;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function addpost()
    {
        return view('admin.addpost');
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
            return redirect()->route('admin.dashboard.addpost')->with('status', 'Post created successfully');
        }
    }
    
}
