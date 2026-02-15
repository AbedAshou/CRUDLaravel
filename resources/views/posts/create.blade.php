@extends('layout.app')
@section('title')   create @endsection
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
   
<form method="POST" action="{{route('posts.store')}}">
    @csrf
    <div class="mb-3">
    <label for="exampleFormControlInput1" class="form-label">Title</label>
    <input class="form-control form-control-lg" name="title" type="text" value="{{old('title')}}">
    </div>
    <div class="mb-3">
    <label  class="form-label">Description</label>
    <textarea class="form-control" name="description" rows="3" >{{old('description')}}</textarea>
    </div>

    <div class="md-3">
    <label  class="form-label">post creat</label>
    <select class="form-select" name="post_creat">
       
       @foreach ($users as $user)
              <option value="{{$user->id}}">{{$user->name}}</option>
       @endforeach
             
      
        
   </select>
    </div>

    
    <button class="btn btn-success mt-5">submit</button>
    
</form>


@endsection