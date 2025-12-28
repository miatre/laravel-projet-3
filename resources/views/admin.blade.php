<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Admin Dashboard</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">Accueil</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="filiereDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Filières
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="filiereDropdown">
                            <li><a class="dropdown-item" href="{{ route('filiere.index') }}">Lister les Filières</a></li>
                            <li><a class="dropdown-item" href="{{ route('filiere.create') }}">Créer une Filière</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="utilisateurDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Utilisateurs
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="utilisateurDropdown">
                            <li><a class="dropdown-item" href="{{ route('utulisateur.index') }}">Lister les Utilisateurs</a></li>
                            <li><a class="dropdown-item" href="{{ route('utulisateurs.create') }}">Créer un Utilisateur</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="moduleDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Modules
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="moduleDropdown">
                            <li><a class="dropdown-item" href="{{ route('module.index') }}">Lister les Modules</a></li>
                            <li><a class="dropdown-item" href="{{ route('module.create') }}">Créer un Module</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="courDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Cours
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="courDropdown">
                            <li><a class="dropdown-item" href="{{ route('cour.index') }}">Lister les Cours</a></li>
                            <li><a class="dropdown-item" href="{{ route('cour.create') }}">Créer un Cours</a></li>
                        </ul>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('utulisateurs.showlogin') }}">Se Déconnecter</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container my-5">
        <h1>Admin Dashboard</h1>
        <p>Bienvenue dans le panneau d'administration. Utilisez la navbar pour gérer les Filières, Utilisateurs, Modules et Cours.</p>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
