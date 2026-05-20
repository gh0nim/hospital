<h1>
    {{"welcome users"}}

</h1>
<h1>
    {{ Auth::user()->email }}
</h1>
<form  method="POST" action="{{ route('logout') }}">
    @csrf

    <x-responsive-nav-link :href="route('logout')"
        onclick="event.preventDefault();
                        this.closest('form').submit();">
        {{ __('translation.LogOut') }}

    </x-responsive-nav-link>
</form>

