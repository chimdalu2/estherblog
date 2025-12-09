@extends('layouts.app')

@section('content')
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @if(Auth::check() && Auth::user()->usertype=='admin')
            {{ __('Admin Dashboard') }}
            @else
            {{ __('User Dashboard') }}
            @endif
        </h2>
    

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900" style="text-align: center; 
                border: 1px solid black; padding: 10px;">
                    @if (session('status'))
                        <div style="background-color: aqua;" class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                        <form action ="{{ route('admin.createpost') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <input type="text" name="title" placeholder="Enter Post Title here"><br><br>
                            <textarea style="width: 350px; height: 200px;" 
                            name="description" id="">
                                write your post
                            </textarea><br><br>
                            <input type="file" name="image"><br><br>    
                            <input style="border: 1px solid black; text-align: center; 
                            padding: 10px;" type="submit"name=submit value="Add Post">
                        </form>

                </div>
            </div>
        </div>
    </div>

@endsection

