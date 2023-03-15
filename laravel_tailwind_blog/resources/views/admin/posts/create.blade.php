
<x-admin title="all user" >

    <x-heading_table title="Create Post" button="All Posts"  rota="{{route('posts.index')}}"></x-heading_table>

    @if(session('status'))
        <x-flash_message message="Success!" status="{{session('status')}}"></x-flash_message>
    @endif


</x-admin>
