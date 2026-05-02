@include('components.head')

<body class="bg-white dark:bg-gray-950">
    <div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8">
        <div class="absolute inset-x-0 top-[-10rem] -z-10 transform-gpu overflow-hidden blur-3xl sm:top-[-20rem]" aria-hidden="true">
            <div class="relative left-1/2 -z-10 aspect-1155/678 w-[36.125rem] max-w-none -translate-x-1/2 rotate-[30deg] bg-linear-to-tr from-[#ff80b5] to-[#9089fc]  opacity-30 sm:left-[calc(50%-40rem)] sm:w-[72.1875rem]" style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)"></div>
          </div>
        <div class="sm:mx-auto sm:w-full sm:max-w-sm">
            <a href="{{ route('index') }}"><img src="./images/logo.png" alt="" class="mx-auto h-40 w-auto"></a>
            
            <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-gray-900 dark:text-white">Create an account</h2>
             @if (session()->has("error"))
            <p class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-red-600">{{ session()->get("error") }}</p>
            @endif
        </div>

        <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
            <form class="space-y-6" action=" {{ route('signupPost')}} " method="POST">
                @csrf
                <div>
                    @if ($errors->has('password'))
                        <span class="text-red">{{ $errors->first('password') }}</span>
                    @endif
                    <label for="email" class="block text-sm/6 font-medium text-gray-900 dark:text-white">Email address</label>
                    <div class="mt-2">
                        <input type="email" name="email" id="email" autocomplete="email" required
                            class="block w-full rounded-md bg-white dark:bg-gray-950 dark:bg-gray-950 dark:text-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-teal-600 sm:text-sm/6">
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between">
                        <label for="password" class="block text-sm/6 font-medium text-gray-900 dark:text-white">Password</label>
                        <div class="text-sm">
                            <a href="{{-- {{ route('forgotPassword')}} --}}" class="font-semibold text-teal-600 hover:text-teal-500">Forgot
                                password?</a>
                        </div> 
                    </div>
                    <div class="mt-2">
                        <input type="password" name="password" id="password" autocomplete="current-password" required
                            class="block w-full rounded-md bg-white dark:bg-gray-950 dark:text-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-teal-600 sm:text-sm/6">
                    </div>
                </div>

                <div>
                    <button type="submit"
                        class="flex w-full justify-center rounded-md bg-teal-600 px-3 py-1.5 text-sm/6 font-semibold text-white shadow-xs hover:bg-teal-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-600">Create
                        account</button>
                </div>
            </form>

        </div>
    </div>

</body>

</html>
