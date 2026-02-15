@extends('layout.app')
@section('title')   edit @endsection
@section('content')
   
@if($errors->any())
 <div class="alert alert-danger">
      <ul>
           @foreach ($errors->all() as $error)
                <li>{{$error}}</li>
           @endforeach
      </ul>
 </div>
 @endif

<form method="POST" action="{{route('posts.update', $post->id)}}">
    @csrf
    @method('put')
    <div class="mb-3">
    <label for="exampleFormControlInput1" class="form-label">Title</label>
    <input class="form-control form-control-lg" name="title" value="{{$post->title}}" type="text" >
    </div>
    <div class="mb-3">
    <label  class="form-label">Description</label>
    <textarea class="form-control" name="description" rows="3" >{{$post->description}}</textarea>
    </div>

    <div class="md-3">
    <label  class="form-label">post creat</label>
    <select class="form-select" name="post_creat">
        @foreach ($users as $user)
            <option @selected($post->user_id == $user->id) value="{{$user->id}}">{{$user->name}}</option>
        @endforeach
          
   </select>
    </div>

    
    <button class="btn btn-primary mt-5">Update</button>
    
</form>

@endsection