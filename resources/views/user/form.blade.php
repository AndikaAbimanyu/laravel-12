<form action="{!! route('user.store') !!}" method="POST">
    @csrf
    <div>
        <label for="name">Name:</label>
        <input type="text" name="name" id="{{ old('name') }}">
        @error('name')
        <div style="color:red">{{$message}}</div>
        @enderror
    </div>
    <div>
        <label for="email">Email:</label>
        <input type="email" name="email" id="{{ old('email') }}">
        @error('name')
        <div style="color:red">{{$message}}</div>
        @enderror
    </div>
    <div>
        <label for="password">Password:</label>
        <input type="password" name="password" id="{{ old('password') }}">
        @error('name')
        <div style="color:red">{{$message}}</div>
        @enderror
    <div>
        <label for="password_confirmation">Confirm Password:</label>
        <input type="password" name="password_confirmation" 
                id="password_confirmation">
    </div>
    <button type="submit">Submit</button>
</form>