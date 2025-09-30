<form action="{{ route('login') }}" method="POST" class="space-y-6">
    @csrf
    <div>
        <label for="username" class="block text-sm/6 font-medium text-gray-100">Username</label>
        <div class="mt-2">
            <input id="username" type="text" name="username" required autocomplete="username"
                class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 
                -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 
                focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
        </div>
    </div>

    <div>
        <label for="password" class="block text-sm/6 font-medium text-gray-100">Password</label>
        <div class="mt-2">
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 
                -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 
                focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
        </div>
    </div>

    {{-- Captcha --}}
    <div class="mt-4">
        {!! NoCaptcha::display() !!}
        @if ($errors->has('g-recaptcha-response'))
            <span class="text-red-500 text-sm">
                {{ $errors->first('g-recaptcha-response') }}
            </span>
        @endif
    </div>

    <div>
        <button type="submit"
            class="flex w-full justify-center rounded-md bg-indigo-500 px-3 py-1.5 text-sm/6 
            font-semibold text-white hover:bg-indigo-400 focus-visible:outline-2 
            focus-visible:outline-offset-2 focus-visible:outline-indigo-500">
            Sign in
        </button>
    </div>
</form>
@if ($errors->any())
    <div class="mt-4 p-3 bg-red-100 text-red-800 rounded">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>