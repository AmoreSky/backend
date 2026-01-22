<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function home()
    {
        $food = 'Pounded Yam and Egusi';
        $students = ['Lola', 'Bola', 'Tola', 'Fola'];

        // methods of sending variables as parameters
        // 1. sending variables to files - with method
        // return view('home')->with('food', $food);

        //2. compact method
        // return view('home', compact('students'));

        //3. Direct method
        return view('home', [
            'students' => $students
        ]);
    }

    // request is a class that holds the values from forms.
    public function register(Request $request)
    {
        // validation using the inbuilt validation class

       $validator =  Validator::make($request->all(), [
            'fullname'=> 'required|min:2',
            'email' => ['required', 'email', 'unique:users'],
            'password' => ['min:8', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/']
        ]);

        // return $validator->errors();

        if($validator->fails()){
            return view('home')->with('errors', $validator->errors());
        }

       $createUser =  User::create([
            'name'=> $request->fullname,
            'email'=> $request->email,
            'password'=> $request->password
        ]);

        if($createUser){
           return view('home', [
            'status' => true,
            'message' => 'User created successfully'
           ]);
        //    echo 'User craeted successfully';
        } else{
             return view('home', [
            'status' => false,
            'message' => 'Failed to craete user'
           ]);
            // echo 'Error ooo';
        }
        // return $request;
    }
}
