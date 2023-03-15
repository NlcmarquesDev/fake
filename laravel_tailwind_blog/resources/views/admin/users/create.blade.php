<x-admin>

    <x-heading_table title="Create a new user" button="All users" rota="{{route('users.index')}}"></x-heading_table>

   @if($errors->any())
        <x-error></x-error>
    @endif



    {!! Form::open(['method'=>'POST', 'action'=>'App\Http\Controllers\AdminUsersController@store', 'files'=>true]) !!}
        <div class="grid gap-6 mb-6">
            <div>
                {!! Form::label ('name', 'Name:' ) !!}
                {!! Form::text('name', null, ['class'=>'bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500']) !!}
            </div>
            <div>
                {!! Form::label ('email', 'E-mail:' ) !!}
                {!! Form::text('email', null, ['class'=>'bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500']) !!}
            </div>
            <div>
                {!! Form::label ('Select roles (hou de crtl toets ingedrukt om meerdere roles te selecteren)' ) !!}
                {!! Form::select('roles[]', $roles,null, ['class'=>'bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500', 'multiple'=>'multiple']) !!}
            </div>
            <div>
                {!! Form::label ('is_active', 'Satus:' ) !!}
                {!! Form::select('is_active', array(1=>'Active', 0=>'Not active'),0, ['class'=>'bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500']) !!}
            </div>
            <div>
                {!! Form::label ('password', 'Password:' ) !!}
                {!! Form::password('password', ['class'=>'bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500']) !!}
            </div>
            <div class=" gap-4 content-center">
                <div class="shrink-0">
                    <img class="h-16 w-16 object-cover rounded-full" src="https://images.unsplash.com/photo-1580489944761-15a19d654956?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1361&q=80" alt="Current profile photo" />
                </div>
                <div>
                    {!! Form::label ('photo_id', 'Photo:' ) !!}
                    {!! Form::file('photo_id', null, ['class'=>'block w-full text-sm text-slate-500
          file:mr-4 file:py-2 file:px-4
          file:rounded-full file:border-0
          file:text-sm file:font-semibold
          file:bg-violet-50 file:text-violet-700
          hover:file:bg-violet-100']) !!}
                </div>

            </div>

        </div>
        {!! Form::submit ('Create user', ['class'=>'text-white bg-purple-700 hover:bg-purple-800 focus:ring-4 focus:outline-none focus:ring-purple-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-purple-600 dark:hover:bg-purple-700 dark:focus:ring-purple-800']) !!}

    {!! Form::close() !!}
</x-admin>
