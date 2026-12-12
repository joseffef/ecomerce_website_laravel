<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - ShopNova</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>

    <div class="dashboard">

        <!-- SIDEBAR -->

        <aside class="sidebar" id="sidebar">

            <div class="logo">
                <i class="fa-solid fa-bag-shopping"></i>
                <span>ShopNova</span>
            </div>

            <div class="menu-title">
                MENU PRINCIPAL
            </div>

            <nav class="menu">

                <a href="{{ route('dashboard') }}" class="active">
                    <i class="fa-solid fa-table-columns"></i>
                    <span>Dashboard</span>
                </a>

            </nav>

            <div class="sidebar-footer">
                © 2026 ShopNova
            </div>

        </aside>

        <!-- PARTIE PRINCIPALE -->

        <div class="main">

            <!-- TOPBAR -->

            <header class="topbar">

                <div class="topbar-left">

                    <button
                        class="menu-btn"
                        onclick="toggleSidebar()"
                        aria-label="Afficher ou masquer le menu"
                    >
                        <i class="fa-solid fa-bars"></i>
                    </button>

                    <h2>Dashboard</h2>

                </div>

                <div class="topbar-right">

                    <div class="profile">
                        <div class="avatar">
                            <i class="fa-regular fa-user"></i>
                        </div>

                        <span>{{ auth()->user()->name }}</span>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="logout-btn">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span>Déconnexion</span>
                        </button>
                    </form>

                </div>

            </header>

            <!-- CONTENU VIDE -->

            <main class="content">

            </main>

        </div>

    </div>

    <script>
        function toggleSidebar() {
            document.getElementById("sidebar")
                .classList.toggle("collapsed");
        }
    </script>

</body>

</html>