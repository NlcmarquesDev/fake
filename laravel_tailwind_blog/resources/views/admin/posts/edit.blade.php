<x-admin>

    <x-heading_table title="Edit user {{$user->name}}" button="All users" rota="{{route('users.index')}}"></x-heading_table>

    {!! Form::open(['method'=>'PATCH', 'action'=>['App\Http\Controllers\AdminUsersController@update', $user->id], 'files'=>true]) !!}
    <div class="grid grid-cols-2 gap-6 mb-6">
        <div class="gap-6 mb-6">
            <div>
                {!! Form::label ('name', 'Name:' ) !!}
                {!! Form::text('name', $user->name, ['class'=>'bg-gray-50 my-2 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500  block w-full p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 ']) !!}
                @error('name')
                <p class="text-red-700"> {{$message}}</p>
                @enderror
            </div>
            <div>
                {!! Form::label ('email', 'E-mail:' ) !!}
                {!! Form::text('email', $user->email, ['class'=>'bg-gray-50 my-2 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500']) !!}
                @error('email')
                <p class="text-red-700"> {{$message}}</p>
                @enderror
            </div>
            <div>
                {!! Form::label ('Select roles (hou de crtl toets ingedrukt om meerdere roles te selecteren)' ) !!}
                {!! Form::select('roles[]', $roles,$user->roles->pluck('id')->toArray(), ['class'=>'bg-gray-50 my-2 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500', 'multiple'=>'multiple']) !!}
                @error('role')
                <p class="text-red-700"> {{$message}}</p>
                @enderror
            </div>
            <div>
                {!! Form::label ('is_active', 'Satus:' ) !!}
                {!! Form::select('is_active', array(1=>'Active', 0=>'Not active'),0, ['class'=>'bg-gray-50 my-2 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500']) !!}
                @error('is_active')
                <p class="text-red-700"> {{$message}}</p>
                @enderror
            </div>
            <div>
                {!! Form::label ('password', 'Password:' ) !!}
                {!! Form::password('password', ['class'=>'bg-gray-50 border border-gray-300 my-2 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500']) !!}
                @error('password')
                <p class="text-red-700"> {{$message}}</p>
                @enderror
            </div>
            <div class=" gap-4 content-center">

                <div>
                    {!! Form::label ('photo_id', 'Photo:' ) !!}
                    {!! Form::file('photo_id', null, ['class'=>'block my-4 w-full text-sm text-slate-500
          file:mr-4 file:py-2 file:px-4
          file:rounded-full file:border-0
          file:text-sm file:font-semibold
          file:bg-violet-50 file:text-violet-700
          hover:file:bg-violet-100']) !!}
                </div>

            </div>
            <div class="flex ">
                {!! Form::submit ('Update user', ['class'=>'text-white my-4 bg-purple-700 hover:bg-purple-800 focus:ring-4 focus:outline-none focus:ring-purple-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-purple-600 dark:hover:bg-purple-700 dark:focus:ring-purple-800']) !!}

                {!! Form::close() !!}


                <form method="POST" action="{{action('App\Http\Controllers\AdminUsersController@destroy', $user->id)}}">
                    @method('DELETE')
                    @csrf

                    <button type="submit" class="text-white ms-3 my-4 bg-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-800">Delete users</button>
                </form>

            </div>


        </div>
        <div class="m-auto">
            <td class="px-4 py-4">
                <img class="rounded-full m-auto object-cover object-fill" src="{{$user->photo ? asset($user->photo->file) : 'http://via.placeholder.com/62x62'}}"  alt="{{$user->name}}">
            </td>
        </div>

        </div>


</x-admin>

