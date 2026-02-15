@extends('layout.app')
@section('title')
   show
@endsection
@section('content')
    
<div class="card mt-5 container">
  <h5 class="card-header">post infi</h5>
  <div class="card-body">
    <h5 class="card-title">Title: {{$post->title}}</h5>
    <p class="card-text">Description: {{$post->description}} </p>
  </div>
</div>

<div class="card mt-5 container">
  <h5 class="card-header">Featured</h5>
  <div class="card-body">
    <h5 class="card-title">Name:  {{$post->user ? $post->user->name : "not found"}}</h5>
    <p class="card-text">Email:  {{$post->user ?  $post->user->email : 'not found'}} </p>
    <p class="card-text">created_at:  {{$post->user ? $post->user->created_at : "not found"}}</p>
  </div>
</div>
@endsection

