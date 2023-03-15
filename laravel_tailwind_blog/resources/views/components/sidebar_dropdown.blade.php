@props([
    "title"=> "title",
    "routeAll"=>"#",
    "routeCreate"=>"#",
    "nameAll"=>"Item 1",
    "nameCreate"=>"Item 2",
    "icon"=>"fa-solid fa-users",
    "background"=>" ",
    "colorIcon"=> " ",
])

@can('admin')
<li class="mt-0.5 w-full ">
    <div x-data="{open :false}"  @click.outside="open = false">
        <button @click ="open = !open" @keydown.escape="open= false"   class="py-2.7 text-sm ease-nav-brand my-0 mx-4 flex items-center whitespace-nowrap px-4 transition-colors " >
            <div class="{{$background}} shadow-soft-2xl mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-white bg-center stroke-0 text-center xl:p-2.5">
                <i class="{{$colorIcon}} {{$icon}}"></i>
            </div>
            <span>{{$title}}</span>
        </button>
        <div class="flex flex-wrap" x-show = 'open' x-collapse  >
            <a href="{{$routeAll}}" class="text-lg text-purple-600 font-bold text-center my-2  w-full hover:text-purple-400">{{$nameAll}}</a>
            <a href="{{$routeCreate}}" class="text-lg text-purple-600 font-bold text-center my-2 w-full hover:text-purple-400">{{$nameCreate}}</a>
        </div>
    </div>
</li>
@endcan

