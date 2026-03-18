<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Company;

class UserController extends Controller
{
    //
    // This method retrieves the user associated with a specific company (company with ID 2 in this case)
    public function getUser() {
        $company = Company::findorFail(4);
        return $company->user;
    }

    // This method retrieves all companies associated with a specific user (user with ID 2 in this case)
    public function getCompany() {
        $user = User::findorFail(2);
        return $user->company;
    }

    public function index($user) {
        echo "Hello from UserController for user: " . $user;
        echo "\n";
        return [
            'name'=> "ABC", 
            'age'=>45,
            'email' => $user . "@example.com"
        ];
    }

    public function loadView($user) {
        $data = ['YLLoo', 'Peter', 'Nigel'];
        return view('user', 
        [
            'user' => $user, 
            'users' => $data
        ]);
    }

    public function testdata() {
        // return DB::select('SELECT * FROM users');
        $data = User::paginate(5);
        return view('user', ['users' => $data]);
    }

    public function addUser(Request $request) {
        // Create a new user instance and save to the database
        $user = new User();
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->save();

        // Redirect to the datatest page with a success message
        return redirect('datatest')->with('success', "User added successfully!");
    }

    public function deleteUser($id) {
        $user = User::find($id);
        if ($user) {
            $user->delete();
            return redirect('datatest')->with('success', "User deleted successfully");
        } else {
            return redirect('datatest')->with('error', "User not found");
        }
    }

    public function updateUser($id) {
        $user = User::find($id);
        if (!$user) {
            return redirect('datatest')->with('error', "User not found");
        }
        return view('updateUser', ['user' => $user]);
    }

    public function storeUser(Request $request) {
        $user = User::find($request->input('id'));
        if (!$user) {
            return redirect('datatest')->with('error', "User not found");
        }
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->save();

        return redirect('datatest')->with('success', "User updated successfully!");
    }

    public function signup(Request $request) {
        $data=$request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => [
                'required', 
                'min:8', 
                'max:12', 
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,12}$/'
            ],
            'confirm_password' => 'required|same:password',
        ]);

        $request->session()->flash('user', $request->name);

        $data=$request->all();
        $data['is_admin'] = 0;
        User::create($data);
        return redirect('/signup');
    }

    public function login(Request $request) {
        $data = $request->validate([
            'username' => 'required',
            'password' => 'required|min:6|max:255',
        ]);

        $data=$request->input();
        $request->session()->put('user', $data['username']); // flash will only put the name for one time, while put will store the name until we remove it or clear the session
        return redirect('/');
    }

    // Mass assignment vs manual assignment
    // Mass assignment allows you to create a new user by passing an array of attributes to the create method, while manual assignment requires you to set each attribute individually before saving the user to the database

    // When to use mass assignment:
    // When you have a large number of attributes to set for a model, mass assignment can save you time and reduce the amount of code you need to write. It can also make your code more concise and easier to read.

    // When to use manual assignment:
    // When you need to perform additional logic or validation before setting an attribute, manual assignment can give you more control over the process. It can also be useful when you only need to set a few attributes for a model, as it can be more straightforward than using mass assignment.
}
