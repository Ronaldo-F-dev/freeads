<x-layout>
    <form action="{{ route('register')}}" method="POST">
        
    <h2>Register for an Account</h2>
    <label for="name">Name :</label>
    <input 
     type="text"
     name="name"
     required
     value="{{old('name')}}"
    
    >

    <label for="email">Email :</label>
    <input 
     type="email"
     name="email"
     required
     value="{{old('email')}}"
    
    >

    <label for="number">Number :</label>
    <input 
     type="tel"
     name="number"
     required
     
    >

    <label for="password">Password :</label>
    <input 
     type="password"
     name="password"
     required
     
    >

    <label for="Password_confirmation">Email</label>
    <input 
     type="Password"
     name="Password_confirmation"
     required
    
    >
    @csrf
    <button type="submit" class="btn mt-4">Register</button>

    </form>
</x-layout>


