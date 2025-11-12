@extends('layouts.main')

@section('content')
<div class="d-flex flex-column align-items-center" style="background-color: blanchedalmond; min-height: 100vh; padding-top: 50px;">
    
    <h1 class="m-3">Submit Akun</h1>

    <form class="m-4 p-4 shadow bg-white rounded" method="POST" action="{{ route('login.post') }}" style="width: 100%; max-width: 400px;">
        @csrf 
        <div class="mb-3">
            <label for="inputEmail" class="form-label">Email address</label>
            <input type="email" class="form-control" id="inputEmail" name="email" required>
        </div>
        
        <div class="mb-3">
            <label for="inputPassword" class="form-label">Password</label>
            <input type="password" class="form-control" id="inputPassword" name="password" required>
        </div>
        
        <button type="submit" class="btn btn-success w-100">
            Submit Akun
        </button>
    </form>
</div>
@endsection
