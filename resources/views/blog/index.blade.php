<div>
    <!-- We must ship. - Taylor Otwell -->
     <h1>Posts List</h1>
        <ul>
            @foreach ($posts as $post)
                <li><a href="/blog/{{ $post->slug }}">{{ $post->title }}</a></li>
            @endforeach
        </ul>
</div>
