@props([
    "message"=>"default",
    "status"=>"default",
])
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-5" role="alert">
    <strong class="font-bold">{{$message}}</strong>
    <span class="block sm:inline">{{$status}}</span>
    <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
        <i class="fa fa-x" role="button"></i>

  </span>
</div>

