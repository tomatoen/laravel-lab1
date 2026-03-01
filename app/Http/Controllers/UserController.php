<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $users = \App\Models\User::paginate(10);
        return view('users.index', compact('users'));
        

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Валідація даних (перевірка, чи все правильно введено)
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        // Збереження користувача в базу з хешуванням пароля
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Повернення на головну сторінку з повідомленням про успіх
        return redirect()->route('users.index')->with('success', 'Користувача успішно створено!');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        // Валідація даних
        // Зверни увагу: для email ми додаємо виняток, щоб він не сварився на поточний email користувача
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8', // nullable означає, що поле не обов'язкове
        ]);

        // Оновлюємо ім'я та email
        $user->name = $validated['name'];
        $user->email = $validated['email'];

        // Перевіряємо, чи ввів користувач новий пароль
        if ($request->filled('password')) {
            // Якщо ввів — хешуємо і оновлюємо
            $user->password = Hash::make($validated['password']);
        }

        // Зберігаємо зміни в базу
        $user->save();

        return redirect()->route('users.index')->with('success', 'Дані користувача успішно оновлено!');
    }
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        // Видаляємо користувача з бази
        $user->delete();

        // Повертаємося до таблиці з повідомленням
        return redirect()->route('users.index')->with('success', 'Користувача успішно видалено!');
    }
}
