<div>
<h1>Profile User</h1>
<p>Selamat Datang, {{ Auth::user()->name }}!</p>
<p>Email: {{ Auth::user()->email }}</p>

<form method="POST" action="{!! url('/logout') !!}">
    	@csrf
    		<button style="color:white; background-color:red;">Logout</button>
</form>

</div>
