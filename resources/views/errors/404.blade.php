<x-layout>
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card mt-5">
                    <div class="card-header text-center bg-danger text-white">
                        Erreur 404 - Page non trouvée
                    </div>
                    <div class="card-body text-center">
                        <h1 class="display-1">404</h1>
                        <h2 class="mb-4">Oups ! Cette page n'existe pas.</h2>
                        <p class="lead">
                            La page que vous recherchez n'a pas été trouvée ou a été déplacée.
                        </p>
                        <a href="{{ url('/') }}" class="btn btn-dark mt-3">
                            Retour à l'accueil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
