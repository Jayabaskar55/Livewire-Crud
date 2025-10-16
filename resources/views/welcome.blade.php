<!DOCTYPE html>
<html>
<head>
    <title>Laravel Livewire CRUD</title>
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous"> -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>

    
    <div class="mt-2">
        <h1 class="text-2xl text-white font-bold mb-4 text-center">Livewire CRUD</h1>
           <div class="flex justify-end mb-4">
        <a href="/about" 
   class="bg-blue-500 text-white font-semibold py-2 px-4 rounded inline-block">
    About
</a>

        </div>
        <x-toast position="toast-top toast-center"/>
        @livewire('posts')

        
         
    </div>
    @livewireScripts
</body>
</html>