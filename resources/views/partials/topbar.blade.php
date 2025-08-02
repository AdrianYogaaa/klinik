<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="{{ asset('css/topbar.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="top-bar">
        <div class="search-box">
            <form action="" method="GET">
            </form>
        </div>
        <div class="user-info">
            <span class="username">{{ auth()->user()->pegawai->nama_lengkap ?? auth()->user()->username }}</span>
            <div class="dropdown">
                <button class="user-avatar-btn" type="button" id="userMenuButton">
                    <i class="fas fa-user-circle"></i>
                </button>
                <div class="user-menu">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Alternatif dengan click event untuk mobile friendly
        document.addEventListener('DOMContentLoaded', function() {
            const userBtn = document.getElementById('userMenuButton');
            const userMenu = document.querySelector('.user-menu');
            
            userBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                const isVisible = userMenu.style.opacity === '1';
                userMenu.style.opacity = isVisible ? '0' : '1';
                userMenu.style.visibility = isVisible ? 'hidden' : 'visible';
                userMenu.style.transform = isVisible ? 'translateY(10px)' : 'translateY(0)';
            });

            // Close menu when clicking outside
            document.addEventListener('click', function() {
                userMenu.style.opacity = '0';
                userMenu.style.visibility = 'hidden';
                userMenu.style.transform = 'translateY(10px)';
            });
        });
    </script>
</body>
</html>