<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen bg-gradient-to-br from-purple-700 to-blue-600">

    <div class="relative flex flex-col m-6 space-y-8 bg-white shadow-2xl rounded-2xl md:flex-row md:space-y-0 overflow-hidden max-w-4xl w-full">
        
        <div class="relative flex flex-col justify-center p-8 md:p-14 bg-gradient-to-tr from-blue-500 to-purple-600 md:w-1/2">
            
            <div class="absolute top-0 left-0 w-full h-full opacity-10 bg-repeat" style="background-image: url('https://www.transparenttextures.com/patterns/cubes.png');"></div>
            
            <div class="relative z-10">
                <div class="mb-6">
                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <span class="text-white font-bold text-xl mt-2 block">LOGO</span>
                </div>

                <h2 class="text-4xl font-bold text-white mb-2">Welcome to Page</h2>
                <p class="text-blue-100 mb-6">Sign in to continue access</p>
                <p class="text-xs text-blue-200 mt-10">www.sekolah.id</p>
            </div>
        </div>

        <div class="flex flex-col justify-center p-8 md:p-14 md:w-1/2">
            
            <div class="mb-8 text-center">
                <h3 class="font-bold text-2xl text-gray-800">Login</h3>
            </div>

            @if($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                
                <div class="mb-6 relative">
                    <span class="absolute bottom-3 left-0 text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </span>
                    <input type="text" name="login" class="w-full py-2 pl-8 border-b-2 border-gray-300 focus:border-purple-600 focus:outline-none transition-colors" placeholder="Email or Username" required>
                </div>

                <div class="mb-2 relative">
                    <span class="absolute bottom-3 left-0 text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </span>
                    <input type="password" name="password" class="w-full py-2 pl-8 border-b-2 border-gray-300 focus:border-purple-600 focus:outline-none transition-colors" placeholder="Type your password" required>
                </div>

                <div class="mb-8 text-right">
                    <a href="#" class="text-xs text-gray-400 hover:text-purple-600">Forgot password?</a>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-cyan-400 to-purple-600 text-white font-bold py-3 rounded-full shadow-lg hover:shadow-xl hover:opacity-90 transition duration-300">
                    LOGIN
                </button>

            </form>

            <div class="mt-8 text-center">
                <p class="text-xs text-gray-400 mb-4">Or Sign up using</p>
                <div class="flex justify-center space-x-4">
                    <button class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center shadow-md hover:bg-blue-700 transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.791-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </button>
                    <button class="w-10 h-10 rounded-full bg-sky-400 text-white flex items-center justify-center shadow-md hover:bg-sky-500 transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                    </button>
                    <button class="w-10 h-10 rounded-full bg-red-500 text-white flex items-center justify-center shadow-md hover:bg-red-600 transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M7 11v2.4h3.97c-.16 1.029-1.2 3.02-3.97 3.02-2.39 0-4.34-1.979-4.34-4.42 0-2.44 1.95-4.42 4.34-4.42 1.36 0 2.27.58 2.79 1.08l1.9-1.83c-1.22-1.14-2.8-1.83-4.69-1.83-3.87 0-7 3.13-7 7s3.13 7 7 7c4.04 0 6.721-2.84 6.721-6.84 0-.46-.051-.81-.111-1.16h-6.61zm0 0 17 2h-3v3h-2v-3h-3v-2h3v-3h2v3h3v2z" fill-rule="evenodd" clip-rule="evenodd"/></svg>
                    </button>
                </div>
            </div>

        </div>
    </div>

</body>
</html>