
<x-admin title="all user"  >

    <x-heading_table title="All User" button="Create User"  rota="{{route('users.create')}}"></x-heading_table>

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
                    Photo User
                </th>
                <th scope="col" class="px-4 py-3">
                    Name
                </th>
                <th scope="col" class="px-4 py-3">
                    E-mail
                </th>
                <th scope="col" class="px-4 py-3">
                    Role
                </th>
                <th scope="col" class="px-4 py-3">
                    Active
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
            @if($users)
             @foreach($users as $user)
            <tr class=" {{$user->deleted_at ? 'bg-red-300 text-black': 'bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600'}}">
                <th scope="row" class="px-4 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                    {{$user->id}}
                </th>
                <td class="px-4 py-4">
                    <img class="rounded-full" src="{{$user->photo ? asset($user->photo->file) : 'http://via.placeholder.com/62x62'}}" width="62" height="62" alt="{{$user->name}}">
                </td>
                <td class="px-4 py-4">
                    <a href="{{route('users.edit', $user->id)}}">{{$user->name}}</a>

                </td>
                <td class="px-4 py-4">
                    {{$user->email}}
                </td>
                <td class="px-4 py-4">
                    @foreach($user->roles as $role)
                    <span class="bg-blue-100 text-blue-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded-full dark:bg-blue-900 dark:text-blue-300">{{$role->name}}</span>
                    @endforeach
                </td>
                <td class="px-4 py-4 {{$user->is_active == 1 ?'text-green-400' : 'text-red-400'}} ">
                    {{$user->is_active ==1 && $user->deleted_at ==null  ?'Active' : 'Not Active'}}
                </td>
                <td class="px-4 py-4">
                    {{$user->created_at}}
                </td>
                <td class="px-4 py-4">
                    {{$user->updated_at}}
                </td>
                <td class="px-4 py-4">
                    {{$user->deleted_at}}
                </td>
                <td class="px-4 py-4">

                    <div class="flex justify-center">
                        <div
                            x-data="{
            open: false,
            toggle() {
                if (this.open) {
                    return this.close()
                }

                this.$refs.button.focus()

                this.open = true
            },
            close(focusAfter) {
                if (! this.open) return

                this.open = false

                focusAfter && focusAfter.focus()
            }
        }"
                            x-on:keydown.escape.prevent.stop="close($refs.button)"
                            x-on:focusin.window="! $refs.panel.contains($event.target) && close()"
                            x-id="['dropdown-button']"
                            class="relative"
                        >
                            <!-- Button -->
                            <button
                                x-ref="button"
                                x-on:click="toggle()"
                                :aria-expanded="open"
                                :aria-controls="$id('dropdown-button')"
                                type="button"
                                class="flex items-center gap-2 bg-white px-5 py-2.5 rounded-md shadow"
                            >
                                <i class="fa-solid fa-bars"></i>
                            </button>

                            <!-- Panel -->
                            <div
                                x-ref="panel"
                                x-show="open"
                                x-transition.origin.top.left
                                x-on:click.outside="close($refs.button)"
                                :id="$id('dropdown-button')"
                                style="display: none;"
                                class="absolute z-10 right-0 mt-2 w-40 rounded-md bg-white shadow-md "
                            >
                                @if($user->deleted_at != null)
                                    <form method="POST" action="{{action('App\Http\Controllers\AdminUsersController@userRestore', $user->id)}}">
                                        @method('POST')
                                        @csrf

                                        <button type="submit" class="flex items-center gap-2 w-full first-of-type:rounded-t-md last-of-type:rounded-b-md px-4 py-2.5 text-left text-sm hover:red-50 text-yellow-500"><i class="fa-solid fa-trash-can-arrow-up"></i> Restore</button>
                                    </form>
                                @else
                                <form method="POST" action="{{action('App\Http\Controllers\AdminUsersController@destroy', $user->id)}}">
                                    @method('DELETE')
                                    @csrf

                                    <button type="submit" class="flex items-center gap-2 w-full first-of-type:rounded-t-md last-of-type:rounded-b-md px-4 py-2.5 text-left text-sm hover:red-50 text-red-500"><i class="fa-solid fa-trash me-2"></i>Delete</button>
                                </form>

                                <a href="{{route('users.edit', $user->id)}}" class="flex items-center gap-2 w-full first-of-type:rounded-t-md last-of-type:rounded-b-md px-4 py-2.5 text-left text-sm hover:bg-gray-50 text-blue-500"><i class="fa-solid fa-user-pen"></i>Edit</a>
                                @endif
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
{{$users->links()}}
</x-admin>
