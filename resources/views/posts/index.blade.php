@extends('layout.app')
@section('title')
    index
@endsection
@section('content')
  

<div class="text-center">
  <a  class="btn btn-success" href="{{route('posts.create')}}">Create Post</a>
</div>

   <table class="table mt-4">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">TiTle</th>
      <th scope="col">Posted By</th>
      <th scope="col">Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($posts as $post)
        <tr>
      <th scope="row">{{$post->id}}</th>
      <td>{{$post->title}}</td>
      <td>{{$post->user ? $post->user->name : "not found"}}</td>
      <td>{{$post->created_at}}</td>
      <td>
        <a href="{{route('posts.show' , $post->id)}}" class="btn btn-primary">view</a>
        <a href="{{route('posts.edit' , $post->id)}}" class="btn btn-info">Edit</a>

        <form style="display:inline" action="{{route('posts.destroy' , $post->id)}}" method="POST">
          @csrf
          @method('delete')
        <button type="submit" class="btn btn-danger">Delete</button>
        </form>
     
      </td>
    </tr>
    @endforeach
    
  </tbody>
</table>
@endsection