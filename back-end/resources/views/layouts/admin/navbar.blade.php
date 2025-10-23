<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <a class="navbar-brand" href="{{ route('home') }}">{{ config('app.name','Blog') }}</a>
  <div class="collapse navbar-collapse">
    <ul class="navbar-nav ml-auto">
      @guest
        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
      @else
        @if(auth()->user()->is_admin)
          <li class="nav-item"><a class="nav-link" href="#">Admin</a></li>
        @endif
        <li class="nav-item"><a class="nav-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a></li>
        <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display:none">@csrf</form>
      @endguest
    </ul>
  </div>
</nav>
