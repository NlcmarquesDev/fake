
<x-admin title="all user" >

    <x-heading_table title="All Posts" button="Create Post"  rota="{{route('posts.create')}}"></x-heading_table>

   @if(session('status'))
       <x-flash_message message="Success!" status="{{session('status')}}"></x-flash_message>
    @endif


    <div class="relative overflow-x-auto shadow-md sm:rounded-lg mb-5">
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th scope="col" class="px-4 py-3">
                    id
                </th>
                <th scope="col" class="px-4 py-3">
                    Photo
                </th>
                <th scope="col" class="px-4 py-3">
                    Author
                </th>
                <th scope="col" class="px-4 py-3">
                    Category
                </th>
                <th scope="col" class="px-4 py-3">
                    Title
                </th>
                <th scope="col" class="px-4 py-3">
                    Body
                </th>
                <th scope="col" class="px-4 py-3">
                    Created
                </th>
                <th scope="col" class="px-4 py-3">
                    Updated
                </th>
                <th scope="col" class="px-4 py-3">
                    Deleted
                </th>
                <th scope="col" class="px-4 py-3">
                    Actions
                </th>
            </tr>
            </thead>
            <tbody>
            @if($posts)

                @foreach($posts as $post)
                    <tr class=" {{$post->deleted_at ? 'bg-red-300 text-black': 'bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600'}}">
                        <th scope="row" class="px-4 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                            {{$post->id}}
                        </th>
                        <td class="px-4 py-4">
                            <img class="rounded-full" src="{{$post->photo ? asset($post->photo->file) : 'http://via.placeholder.com/62x62'}}" width="62" height="62" alt="{{$post->name}}">
                        </td>
                        <td class="px-4 py-4">
                            <a href="#">{{$post->user_id ? $post->user->name : 'no name'}}</a>

                        </td>
                        <td class="px-4 py-4">
                            @foreach($post->categories as $category)
                            <span class="bg-blue-100 text-blue-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded dark:bg-blue-900 dark:text-blue-300">{{$category->name}}</span>
                                @endforeach
                        </td>
                        <td class="px-4 py-4">
                            {{$post->title}}
                        </td>
                        <td class="px-4 py-4 ">
                           {{$post->body}}
                        </td>
                        <td class="px-4 py-4">
                            {{$post->created_at ? $post->created_at->diffForHumans() : ''}}
                        </td>
                        <td class="px-4 py-4">
                            {{$post->updated_at ? $post->updated_at->diffForHumans() : ''}}
                        </td>
                        <td class="px-4 py-4">
                            {{$post->deleted_at ? $post->deleted_at->diffForHumans() : ''}}
                        </td>
                        <td class="px-4 py-4">
                            <div x-data="{open :false}"  @click.outside="open = false">
                                <button @click ="open = !open" @keydown.escape="open= false"   class="py-2.7 text-sm ease-nav-brand my-0 mx-4 flex items-center whitespace-nowrap px-4 transition-colors  relative" >
                                    <div class=" shadow-soft-2xl mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-white bg-center stroke-0 text-center xl:p-2.5">
                                        <i class="fa-solid fa-bars"></i>
                                    </div>

                                </button>
                                <div class=" absolute bg-gray-100 rounded-3 right-4 z-30 p-4" x-show = 'open' x-collapse  >
                                    <div >
                                        <a href="" class="text-lg text-blue-600 font-bold my-2  w-1/2 hover:text-blue-400"> <i class="fa-solid fa-pen-to-square mx-3"></i>Edit</a>
                                    </div>
                                    <div class="my-2">
                                        <a href="" class="text-lg text-red-600 font-bold my-2 w-1/2 hover:text-red-400"> <i class="fa-solid fa-trash mx-3"></i>Delete</a>
                                    </div>
                                    <div>
                                        <a href="" class="text-lg text-yellow-600 font-bold my-2 w-1/2 hover:text-yellow-400"> <i class="fa-solid fa-rotate-left mx-3"></i>Restore</a>
                                    </div>
                                </div>
                            </div>

                        </td>
                    </tr>
                @endforeach
            @endif
            </tbody>
        </table>
    </div>
    {{$posts->links()}}

</x-admin>
