<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showRegister()
    {
        try {
            $roles = Role::where('name', '!=', 'admin')->get();
            $classes = SchoolClass::all();
        } catch (\Exception $e) {
            // Si la base de données n'est pas accessible, utiliser des données par défaut
            $roles = collect([
                (object)['id' => 2, 'name' => 'student'],
                (object)['id' => 3, 'name' => 'teacher']
            ]);
            $classes = collect([
                (object)['id' => 1, 'name' => '6ème A', 'level' => '6ème'],
                (object)['id' => 2, 'name' => '6ème B', 'level' => '6ème'],
                (object)['id' => 3, 'name' => '5ème A', 'level' => '5ème'],
                (object)['id' => 4, 'name' => '5ème B', 'level' => '5ème']
            ]);
        }
        
        return view('auth.register', compact('roles', 'classes'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role_id' => 'required|exists:roles,id',
            'phone' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'address' => 'nullable|string|max:500',
            'class_id' => 'nullable|exists:classes,id',
        ]);

        // Vérifier que l'utilisateur ne s'inscrit pas en tant qu'admin
        $role = Role::find($request->role_id);
        if ($role->name === 'admin') {
            return back()->withErrors(['role_id' => 'Vous ne pouvez pas vous inscrire en tant qu\'administrateur.']);
        }

        // Vérifier que les élèves ont une classe assignée
        if ($role->name === 'student' && !$request->class_id) {
            return back()->withErrors(['class_id' => 'Les élèves doivent être assignés à une classe.']);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
            'class_id' => $request->class_id,
            'phone' => $request->phone,
            'birth_date' => $request->birth_date,
            'address' => $request->address,
        ]);

        // Connecter automatiquement l'utilisateur après inscription
        Auth::login($user);

        // Rediriger selon le rôle
        if ($user->isStudent()) {
            return redirect()->route('student.dashboard')->with('success', 'Compte créé avec succès !');
        } elseif ($user->isTeacher()) {
            return redirect()->route('teacher.dashboard')->with('success', 'Compte créé avec succès !');
        }

        return redirect()->route('dashboard')->with('success', 'Compte créé avec succès !');
    }
}
