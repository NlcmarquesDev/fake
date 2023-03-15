<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\Photo;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminUsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function __construct(){
        $this->middleware('auth');
    }



    public function index()
    {
        //
        $users = User::with(['roles','photo'])->withTrashed()->paginate(10);

        return view ("admin.users.index", compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $roles = Role::pluck("name", "id")->all();
        return view("admin.users.create", compact("roles"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        //
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->is_active = $request->is_active;
        if($file = $request->file('photo_id')){
            $name = time(). $file->getClientOriginalName();
            $file->move('images', $name);
            $photo = Photo::create(['file'=>$name]);
            $user->photo_id = $photo->id;
        }


        $user->password = Hash::make($request->password);
        $user->save();

        $user->roles()->sync($request->roles, false);

        return redirect()->route('users.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $user = User::findOrFail($id);
        $roles = Role::pluck('name', 'id')->all();
        return view ('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        request()->validate([
            'name'=>['required', 'max:255', 'min:3'],
            'email'=>['required', 'email', ],
            'roles'=>['required', Rule::exists('roles', 'id')],
            'is_active'=>'required',
        ]);




        $user = User::findOrFail($id);
        if(trim($request->password)== ''){
            $input = $request->except('password');
        }else{
            $input = $request->all();
            $input['password'] = Hash::make($request->password);
        }

        if($request->hasFile('photo_id')) {
            $oldPhoto = $user->photo;
            $path = request()->file('photo_id')->store('users');
            if ($oldPhoto) {
                unlink(public_path($oldPhoto->file));
                $oldPhoto->update(['file' => $path]);
                $input['photo_id'] = $oldPhoto->id;

            } else {
                $photo = Photo::create(['file' => $path]);
                $input['photo_id'] = $photo->id;
            }
        }
        $user->update($input);
        $user->roles()->sync($request->roles, true);
        return redirect('/admin/users')->with('status', 'User updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $user = User::findOrFail($id);
        $user->is_active = 0;
        $user->save();
        $user->delete();
        return redirect()->route('users.index');
    }

    protected function userRestore($id)
    {




         $user = User::onlyTrashed()
            ->where("id", $id)
            ->restore();
        $user = User::findOrFail($id);
        $user->is_active = 1;
        $user->save();

        // return redirect('/admin/users');
        // return redirect()->route("admin.users");
        return back();
    }

}
