<x-main-layout title="Blog Posts">

    <div class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 min-h-screen py-12 transition-colors duration-300 relative overflow-hidden">
        <!-- Decorative background blobs -->
        <div class="absolute top-10 left-10 w-72 h-72 bg-indigo-500/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-purple-500/5 rounded-full blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

            <!-- Welcome Hero Section -->
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold tracking-tight bg-gradient-to-r from-indigo-600 via-purple-600 to-rose-600 dark:from-indigo-400 dark:via-purple-400 dark:to-rose-400 bg-clip-text text-transparent pb-3">Insights for Developers</h1>
                <p class="mt-4 text-lg sm:text-xl text-slate-600 dark:text-slate-400 font-light">
                    Discover in-depth technical guides, frontend design trends, and architectural deep dives.
                </p>

                <!-- Search and Filter Bar -->
                <form action="{{ route('blog.index') }}" method="GET" class="mt-8 flex flex-col sm:flex-row gap-3 max-w-xl mx-auto">

                    @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
                    <div class="relative flex-grow">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search articles..."
                            class="w-full pl-12 pr-4 py-3.5 border border-slate-200 dark:border-slate-800 rounded-2xl bg-white dark:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm shadow-md shadow-indigo-500/5 dark:shadow-none text-slate-850 dark:text-white transition-all duration-200">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"> <svg class="w-5 h-5" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg> </span>
                    </div>
                    <button type="submit" class="px-6 py-3.5 bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white rounded-2xl text-sm font-semibold transition-all duration-200 shadow-md shadow-indigo-600/10 hover:shadow-indigo-600/20 hover:scale-[1.02]">Search</button>
                    @if(request('search') || request('category'))
                    <a href="{{ route('blog.index') }}"
                        class="px-4 py-3.5 text-center bg-slate-200/60 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-350 rounded-2xl text-sm font-medium transition-colors duration-200">
                        Clear
                    </a>
                    @endif
                </form>
            </div>

            <!-- Categories Navigation -->
            <div class="mb-12">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-4 text-center sm:text-left">
                    Filter by Category
                </h2>
                <div class="flex flex-wrap gap-2 justify-center sm:justify-start">
                    <a href="{{ route('blog.index', request()->only('search')) }}"
                        class="px-4 py-2 rounded-xl text-sm font-medium border transition-all duration-200 {{!request('category') ? 'bg-indigo-600 border-indigo-600 text-white shadow-md shadow-indigo-500/10' : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800 hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-650 dark:text-slate-300' }}">
                        All Topics
                    </a>

                    @foreach($categories as $category)
                    @php
                    $colorClasses = [
                    'indigo' => 'hover:border-indigo-500/50 hover:text-indigo-600 dark:hover:text-indigo-400',
                    'violet' => 'hover:border-violet-500/50 hover:text-violet-600 dark:hover:text-violet-400',
                    'rose' => 'hover:border-rose-500/50 hover:text-rose-600 dark:hover:text-rose-400',
                    'amber' => 'hover:border-amber-500/50 hover:text-amber-600 dark:hover:text-amber-400',
                    'emerald' => 'hover:border-emerald-500/50 hover:text-emerald-600
                    dark:hover:text-emerald-400',
                    ][$category->color] ?? 'hover:border-indigo-500/50';

                    $activeClasses = [
                    'indigo' => 'bg-indigo-600 border-indigo-600 text-white shadow-md shadow-indigo-500/10',
                    'violet' => 'bg-violet-600 border-violet-600 text-white shadow-md shadow-violet-500/10',
                    'rose' => 'bg-rose-600 border-rose-600 text-white shadow-md shadow-rose-500/10',
                    'amber' => 'bg-amber-600 border-amber-600 text-white shadow-md shadow-amber-500/10',
                    'emerald' => 'bg-emerald-600 border-emerald-600 text-white shadow-md shadow-emerald-500/10',
                    ][$category->color] ?? 'bg-indigo-600 border-indigo-600 text-white shadow-md';
                    @endphp
                    <a href="{{ route('blog.index', array_merge(request()->only('search'), ['category' => $category->slug])) }}"
                        class="px-4 py-2 rounded-xl text-sm font-medium border transition-all duration-200 flex items-center space-x-1.5 {{ request('category') === $category->slug ? $activeClasses : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800 text-slate-650 dark:text-slate-300 ' . $colorClasses }}">
                        <span>{{ $category->name }}</span>
                        <span class="inline-block text-[10px] px-1.5 py-0.5 rounded-full {{ request('category') === $category->slug ? 'bg-white/20 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400' }}">{{-- $category->posts_count --}}</span></a>
                    @endforeach
                </div>
            </div>
            <!-- Grid Feed Section -->
            <div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-8 border-b border-slate-200/50 dark:border-slate-800/50 pb-3 flex items-center justify-between">
                    <span>All Articles</span>
                    @if(request('category') || request('search'))
                    <span class="text-xs font-normal text-slate-450 dark:text-slate-500">
                        Found {{ $posts->total() }} results
                    </span>
                    @endif
                </h3>

                @if($posts->isEmpty())
                <div class="text-center py-20 bg-white dark:bg-slate-900/30 backdrop-blur-xl border border-slate-250/20 dark:border-slate-800/50 rounded-3xl">
                    <svg class="w-12 h-12 text-slate-300 dark:text-slate-650 mx-auto mb-4" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h4 class="text-lg font-bold text-slate-700 dark:text-slate-300">No posts found</h4>
                    <p class="text-sm text-slate-450 dark:text-slate-500 mt-1">Try checking another category or refining your search parameters.</p>
                </div>
                @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($posts as $post)
                    <!-- Post Card -->
                    <article class="bg-white dark:bg-slate-900/40 backdrop-blur-xl border border-slate-200/50 dark:border-slate-800/50 rounded-3xl overflow-hidden shadow-md hover:shadow-xl hover:scale-[1.01] transition-all duration-300 flex flex-col h-full group">
                        <!-- Cover Image -->
                        <div class="h-48 w-full overflow-hidden relative">
                            <img src="/storage/{{ $post->cover_image }}" alt="{{ $post->title }}"
                                class="w-full h-full object-cover group-hover:scale-[1.04] transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/30 to-transparent"></div>
                        </div>
                        <!-- Content -->
                        <div class="p-6 flex-grow flex flex-col justify-between">
                            <div>
                                <div class="flex items-center space-x-2 text-xs text-slate-400 mb-3">
                                    <span>{{ $post->published_at->format('M d, Y') }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $post->read_time }} min read</span>
                                </div>
                                <h4 class="text-xl font-bold text-slate-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors duration-200 line-clamp-2 leading-snug mb-3">
                                    <a href="{{ route('blog.show', $post->slug) }}"> {{ $post->title }} </a>
                                </h4>
                                <p class="text-slate-600 dark:text-slate-400 text-xs leading-relaxed line-clamp-3 mb-6">
                                    {{ $post->excerpt }}
                                </p>
                            </div>

                            <div class="pt-4 border-t border-slate-100 dark:border-slate-850/60 flex items-center justify-between">
                                <div class="flex items-center space-x-2.5">
                                    <span class="w-7 h-7 rounded-full bg-slate-200 dark:bg-slate-800 flex items-center justify-center text-slate-700 dark:text-slate-350 font-bold text-[11px]">{{substr($post->user->name, 0, 1)}}</span>
                                    <span class="text-xs font-medium text-slate-700 dark:text-slate-300">{{$post->user->name}}</span>
                                </div>
                                <!-- Likes and Views counters -->
                                <div class="flex items-center space-x-3 text-[11px] text-slate-400">
                                    <span class="flex items-center space-x-1"> <svg class="w-3.5 h-3.5 text-slate-450" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round"
                                                stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <span>{{ $post->views_count }}</span>
                                    </span>
                                    <span class="flex items-center space-x-1 {{ $post->likes_count ? 'text-rose-500' : '' }}">
                                        <svg class="w-3.5 h-3.5" fill="{{ $post->likes_count ? 'currentColor' : 'none' }}" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                        <span>{{ $post->likes_count }}</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </article>
                    @endforeach
                </div>

                <!-- Pagination area -->
                <div class="mt-16">
                    {{ $posts->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>


    <x-main.footer />

</x-main-layout>