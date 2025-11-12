@extends('layouts.main')

@section('content')
<div class="d-flex flex-column align-items-center" style="background-color: #f8f9fa; min-height: 100vh; padding-top: 50px;">
    
    <h1 class="m-3">Data Akun yang Dikirim</h1>

    <div class="shadow bg-white rounded p-4" style="width: 100%; max-width: 500px;">
        <table class="table table-bordered text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th scope="col">Email</th>
                    <th scope="col">Password</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $data['email'] }}</td>
                    <td>{{ $data['password'] }}</td>
                </tr>
            </tbody>
        </table>

        <div class="text-center mt-4">
            <a href="{{ route('login') }}" class="btn btn-primary">Kirim Data Baru</a>
        </div>
    </div>

</div>
@endsection
