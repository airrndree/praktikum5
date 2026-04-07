<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aku & Kamu</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .bg-hydrangea-purple { background-color: #E6E6FA; }
        .bg-hydrangea-green { background-color: #F0FFF0; }
        .text-hydrangea-purple { color: #9370DB; }
        .text-hydrangea-green { color: #32CD32; }
    </style>
</head>

<body class="bg-hydrangea-purple flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-md">
        
        <!-- Title -->
        <h2 class="text-3xl font-bold text-center text-hydrangea-purple mb-6">
            Aku & Kamu
        </h2>
        <p class="text-center text-gray-600 mb-6">
            Silakan login untuk melanjutkan
        </p>

        <!-- Form -->
        <form method="POST" action="cek_login.php" class="space-y-4">
            
            <input 
                type="text" 
                name="username" 
                placeholder="Username"
                class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-300"
                required
            >

            <input 
                type="password" 
                name="password" 
                placeholder="Password"
                class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-300"
                required
            >

            <button 
                type="submit"
                class="w-full bg-hydrangea-green text-black py-3 rounded-lg font-semibold hover:bg-green-400 transition">
                Login
            </button>

        </form>

    </div>

</body>
</html>