<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

/**
 * The AuthController
 * This handles everything related to users: signing up, logging in, 
 * and logging out.
 */
class AuthController extends Controller
{
    /**
     * showRegister() - Shows the Signup page.
     */
    public function showRegister()
    {
        return view('register');
    }

    /**
     * register() - Takes the data from the signup form and creates a new user.
     */
    public function register(Request $request)
    {
        // 1. Validation: Make sure the email is unique and password is confirmed.
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // 2. Create the User record in the database.
        // We use Hash::make() to encrypt the password so it's not stored as plain text.
        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
        ]);

        // 3. Log the user in automatically after they sign up.
        Auth::login($user);

        // 4. Send them to the homepage with a welcome flag.
        return redirect('/')->with('welcome', true);
    }

    /**
     * showLogin() - Shows the Login page.
     */
    public function showLogin()
    {
        return view('login');
    }

    /**
     * login() - Checks if the user's email and password match.
     */
    public function login(Request $request)
    {
        // 1. Validate input
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // 2. Try to log them in. Auth::attempt() does the heavy lifting:
        // it finds the user, checks the password, and starts a session.
        if (Auth::attempt($credentials)) {
            // Regenerate the session ID for security.
            $request->session()->regenerate();
            return redirect('/')->with('welcome', true);
        }

        // 3. If login fails, go back with an error message.
        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    /**
     * logout() - Ends the user's session.
     */
    public function logout(Request $request)
    {
        // 1. Log the user out of the app.
        Auth::logout();
        
        // 2. Clear the session data.
        $request->session()->invalidate();
        
        // 3. Create a new security token.
        $request->session()->regenerateToken();
        
        // 4. Send them back to the homepage.
        return redirect('/');
    }
}