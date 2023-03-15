@props([
"title"=>'default',
"button"=>'default',
"rota"=>'default'
]
)

<div class="flex justify-between m-6">
    <h1 class="text-4xl font-medium text-gray-900 text-dark">{{$title}}</h1>
    <a href="{{$rota}}" type="button" class="focus:outline-none text-white bg-purple-700 hover:bg-purple-800 focus:ring-4 focus:ring-purple-300 font-medium rounded-lg text-sm px-5 py-2.5 mb-2 dark:bg-purple-600 dark:hover:bg-purple-700 dark:focus:ring-purple-900">{{$button}}</a>
</div>
<hr class="h-px my-4 bg-gray-200 border-0 dark:bg-gray-700">
