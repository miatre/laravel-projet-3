<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etudiant Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('etudiant.dashboard') }}">Etudiant Dashboard</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('etudiant.dashboard') }}">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#cours">Mes Cours</a>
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
        <h1>Etudiant Dashboard</h1>
        <p>Bienvenue dans votre espace étudiant. Consultez les cours disponibles ci-dessous.</p>

        <h2 id="cours">Cours Disponibles</h2>
        @if($cours->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Description</th>
                            <th>Type</th>
                            <th>Module</th>
                            <th>Filière</th>
                            <th>Professeur</th>
                            <th>Fichier</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cours as $cour)
                            <tr>
                                <td>{{ $cour->titre }}</td>
                                <td>{{ $cour->description }}</td>
                                <td>{{ $cour->type }}</td>
                                <td>{{ $cour->module ? $cour->module->nom : 'N/A' }}</td>
                                <td>{{ $cour->filiere ? $cour->filiere->nom : 'N/A' }}</td>
                                <td>{{ $cour->professeur ? $cour->professeur->name : 'N/A' }}</td>
                                <td>
                                    @if($cour->fichier)
                                        <a href="{{ asset('storage/' . $cour->fichier) }}" target="_blank">Télécharger</a>
                                    @else
                                        Aucun fichier
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p>Aucun cours disponible pour le moment.</p>
        @endif
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
