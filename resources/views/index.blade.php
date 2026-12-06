@extends('layout.home')

@section('content')
<table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Title</th>
                <th scope="col">Slug</th>
                <th scope="col">Content</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($posts as $post)
                <tr>
                    <th scope="row">{{ $post->id }}</th>
                    <td>{{ $post->title }}</td>
                    <td><a href="{{ $post->url }}">View</a></td>                    
                    <td>{{ $post->content }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">No posts found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection