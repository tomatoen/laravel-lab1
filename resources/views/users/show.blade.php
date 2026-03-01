<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Перегляд користувача</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; max-width: 600px; margin: 0 auto; }
        .card { border: 1px solid #ccc; padding: 20px; border-radius: 5px; background-color: #f9f9f9; }
        .back-link { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #007bff; }
        p { font-size: 16px; margin-bottom: 10px; }
        strong { color: #333; }
    </style>
</head>
<body>

    <a href="{{ route('users.index') }}" class="back-link">← Назад до списку</a>
    
    <h1>Деталі користувача</h1>

    <div class="card">
        <p><strong>ID:</strong> {{ $user->id }}</p>
        <p><strong>Ім'я:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Дата створення:</strong> {{ $user->created_at }}</p>
    </div>

</body>
</html>