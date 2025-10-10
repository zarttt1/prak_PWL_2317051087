<nav class="navbar">
    <div class="container">
        <h2 class="logo">Aplikasi Data Siswa</h2>
        <ul>
            <li><a href="{{ route('user.index') }}">Daftar User</a></li>
            <li><a href="{{ route('user.create') }}">Tambah User</a></li>
            <li><a href="#">Profil</a></li>
        </ul>
    </div>
</nav>

<style>
.navbar {
    background-color: #2563eb;
    color: white;
    padding: 15px 30px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
}
.navbar .container {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.navbar .logo {
    font-size: 20px;
    font-weight: bold;
}
.navbar .nav-links {
    list-style: none;
    display: flex;
    gap: 20px;
}
.navbar .nav-links a {
    color: white;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.2s;
}
.navbar .nav-links a:hover {
    color: #93c5fd;
}
</style>
