@extends('layout.app')

@section('content')
    {{-- Navbar --}}
    @include('components.navbar')

    <div class="form-container">
        <h1>Buat Pengguna Baru</h1>
        <form action="{{ route('user.store') }}" method="POST">
            @csrf
            <label for="nama">Nama:</label><br>
            <input type="text" id="nama" name="nama"><br><br>

            <label for="npm">NPM:</label><br>
            <input type="text" id="npm" name="npm"><br><br>

            <label for="kelas">Kelas:</label><br>
            <select name="kelas" id="kelas">
                @foreach ($kelas as $kelasItem)
                    <option value="{{ $kelasItem->id }}">{{ $kelasItem->nama_kelas }}</option>
                @endforeach
            </select><br><br>

            <button type="submit">Submit</button>
        </form>
    </div>

    {{-- Footer --}}
    @include('components.footer')
@endsection

@section('style')
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #f8f9fa, #e3f2fd);
        margin: 0;
        padding: 0;
    }

    .form-container {
        max-width: 600px;
        margin: 120px auto;
        background: #fff;
        padding: 40px 50px;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        animation: fadeIn 0.6s ease-in-out;
    }

    h1 {
        text-align: center;
        color: #333;
        margin-bottom: 30px;
    }

    label {
        font-weight: 600;
        color: #555;
    }

    input[type="text"],
    select {
        width: 100%;
        padding: 12px;
        margin-top: 8px;
        border: 1px solid #ccc;
        border-radius: 6px;
        outline: none;
        transition: 0.3s;
        font-size: 15px;
    }

    input[type="text"]:focus,
    select:focus {
        border-color: #007bff;
        box-shadow: 0 0 6px rgba(0, 123, 255, 0.4);
    }

    button {
        background-color: #007bff;
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
        font-weight: 500;
        width: 100%;
        transition: 0.3s;
    }

    button:hover {
        background-color: #0056b3;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Navbar */
    nav {
        background-color: #007bff;
        padding: 15px 40px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1000;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }

    nav .logo {
        font-weight: 600;
        font-size: 20px;
        letter-spacing: 1px;
    }

    nav ul {
        list-style: none;
        display: flex;
        gap: 20px;
    }

    nav ul li a {
        color: white;
        text-decoration: none;
        font-weight: 500;
        transition: 0.3s;
    }

    nav ul li a:hover {
        color: #dfe9f3;
    }

    /* Footer */
    footer {
        text-align: center;
        padding: 20px 0;
        background-color: #007bff;
        color: white;
        position: relative;
        margin-top: 60px;
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;
    }
</style>
@endsection
