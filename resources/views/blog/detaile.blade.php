<x-main-layout title="{{ $post->title }}">
<div>
    <!-- He who is contented is rich. - Laozi -->
     <h1>{{ $post->title }}</h1>
     <p>{{ $post->content }}</p>  
</div>
<x-main.footer />
</x-main-layout>
