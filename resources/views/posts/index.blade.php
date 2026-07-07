
@extends('layouts.app')

@section('title')
  index
@endsection


@section('content')
  


        <div class="text-center mt-5">
            <a href="{{route('posts.create')}}" class="btn btn-success">Create Post</a>
        </div>

<table class="table mt-4">
     <thead class="text-center">
           <tr>
                  <th scope="col">#</th>
                  <th scope="col">Title</th>
                  <th scope="col">Posted by</th>
                  <th scope="col">Created at</th>
                  <th scope="col">Actions</th>
            </tr>
     </thead>

    <tbody>

        @foreach ( $posts as $post )
            
        

                 <tr class="text-center">
                         <th scope="row">{{$post->id}}</th>
                         <td>{{$post->title}}</td>
                         <td>{{$post->user->name}}</td>
                         <td>{{$post->created_at}}</td>
                         <td>
                           <a href="{{route('posts.show', $post->id)}}"><button class="btn btn-primary">View</button></a>
                           <a href="{{route('posts.edit', $post->id)}}"><button class="btn btn-info">Edit</button></a>

                           <form style="display: inline;" method="POST" action="{{route('posts.destroy', $post['id'])}}">
                            @csrf
                            @method('DELETE')

                           <button type="submit" class="btn btn-danger">Delete</button>

                           </form>
                         </td>
                 </tr>

        @endforeach      
   
    </tbody>
</table>

@endsection
