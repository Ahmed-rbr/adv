<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'GymPro') }}</title>

                  @vite(['resources/css/app.css', 'resources/js/app.js'])

    </head>
    <body class="bg-white text-[#1b1b18] flex p-6 lg:p-8 items-center justify-center min-h-screen flex-col">
        
       
<div class="flex flex-col gap-4 items-center">
       <h2 class="text-black text-4xl font-medium">My Gym</h2>

    @auth
                        <a
                            href="{{ url('/dashboard') }}"
                            class="inline-block px-5 py-1.5  border-[#19140035] hover:border-[#1915014a] border  bg-black text-white rounded-sm text-sm leading-normal"
                        >
                            Dashboard
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-block px-5 py-1.5  bg-black text-white border border-transparent hover:border-[#19140035]  rounded-sm text-sm leading-normal"
                        >
                            Log in
                        </a>

                     
                    @endauth
</div>
    </body>
</html>
