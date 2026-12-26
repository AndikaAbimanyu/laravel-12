<div>
<h1>Halaman Login</h1>
<form method="POST" action="/login">
    @csrf
    <div>
        <input type="email" id="email" name="email" placeholder="email" required>
        @error('email')
            <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>
    <div>
        <input type="password" id="password" name="password" 
placeholder="password" required>
    </div>
    <button type="submit">Login</button>
</form>
</div>
