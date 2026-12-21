<nav class="border-b border-border px-10">
    <div class="max-w-7xl mx-auto h-16 flex items-center justify-between">


        <a href="/" class="flex">


            <img src="{{ asset('images/logo.png') }}" alt="logo" width="40">
            <p class="pt-5 font-bold"> Idea</p>


        </a>

        <div class="flex gap-x-5">
            @auth
                <a href="{{ route('profile.edit')}}">Edit Profile</a>

                <form method="POST" action="/logout">
                    @csrf

                    <button class="btn">Log Out</button>
                </form>
            @endauth

            @guest
                <a href="/login">Sign In</a>
                <a href="/register" class="btn item-center">Register</a>
            @endguest

        </div>
    </div>
</nav>
