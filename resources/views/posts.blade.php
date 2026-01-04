<x-layout :title="$title">
    {{-- @dd($posts) --}}
    {{-- The Content of Blog --}}
    <div class="py-4 px-4 mx-auto max-w-screen-xl  lg:px-6">


        <form class="mb-8 max-w-md mx-auto">
            @if (request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            @if (request('author'))
                <input type="hidden" name="author" value="{{ request('author') }}">
            @endif
            <label for="search" class="block mb-2.5 text-sm font-medium text-heading sr-only ">Search</label>
            <div class="relative">
                <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                    <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                            d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                    </svg>
                </div>
                <input type="search" id="search"
                    class="block w-full p-3 ps-9 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body"
                    placeholder="Search Post Title" autofocus autocomplete="off" name="search" />
                <button type="submit"
                    class="absolute end-1.5 bottom-1.5 text-white bg-brand hover:bg-brand-strong box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded text-xs px-3 py-1.5 focus:outline-none">Search</button>
            </div>
        </form>

        <div class="mb-6 grid gap-8 lg:grid-cols-3 md:grid-cols-2 sm:grid-cols-1">
            {{-- Looping Postingan  --}}
            @forelse ($posts as $post)
                <article
                    class="p-6 bg-white rounded-lg border border-gray-200 shadow-md dark:bg-gray-800 dark:border-gray-700">
                    <div class="flex justify-between items-center mb-5 text-gray-500">
                        <a href="/posts?category={{ $post->category->slug }}">
                            <span
                                class="{{ $post->category->color }} text-gray-600 text-xs font-medium inline-flex items-center px-2.5 py-0.5 rounded dark:bg-primary-200 dark:text-primary-800">
                                {{ $post->category->name }}
                            </span>
                        </a>
                        <span class="text-sm">{{ $post->created_at->diffForHumans() }}</span>
                    </div>
                    <h2 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white"><a
                            href="/posts/{{ $post['slug'] }}">{{ $post['title'] }}</a></h2>
                    <div class="mb-5 font-light text-gray-500 dark:text-gray-400">{!! Str::limit($post['body'], 100) !!}</div>
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-4">

                            <img class="w-7 h-7 rounded-full"
                            {{-- {{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : asset('img/Avatar.png') }} --}}
                                src="{{ $post->author->avatar ? asset('storage/' . $post->author->avatar) : asset('img/Avatar.png') }}"
                                alt="{{ $post->author->name }}" />
                            <a href="/posts?author={{ $post->author->username }}">
                                <span class="font-medium text-xs dark:text-white">
                                    {{ $post->author->name }}
                                </span>
                            </a>
                        </div>
                        <a href="/posts/{{ $post['slug'] }}"
                            class="inline-flex items-center font-medium text-xs text-primary-600 dark:text-primary-500 hover:underline">
                            Read more
                            <svg class="ml-2 w-4 h-4" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </a>
                    </div>
                </article>
            @empty
                {{-- Container utama harus span ke semua kolom (3 kolom di LG, 2 di MD) --}}
                <div class="col-span-1 sm:col-span-2 lg:col-span-3 py-10">

                    {{-- Wrapper Relative agar kita bisa atur posisi absolute di dalamnya --}}
                    <div class="relative flex items-center justify-center h-full">

                        {{-- Tombol Back: Posisi Absolute di Kiri Mentok --}}
                        <a href="/posts"
                            class="absolute left-0 inline-flex items-center text-blue-500 hover:underline font-medium">
                            &larr; Back to Posts
                        </a>

                        {{-- Teks Not Found: Secara natural akan di tengah karena flex justify-center --}}
                        <p class="text-xl font-semibold text-gray-600 dark:text-gray-400">
                            No Post Found.
                        </p>

                    </div>
                </div>
            @endforelse
        </div>
        {{ $posts->links() }}
    </div>


</x-layout>
