<x-layout>
    <form action="{{ route('register')}}" method="POST">
        @csrf
        <main class="main">
            <div class="page-title light-background">
                <div class="container d-lg-flex justify-content-between align-items-center">
                    <h1 class="mb-2 mb-lg-0">Se connecter</h1>
                    <nav class="breadcrumbs">
                        <ol>
                            <li><a href="/">Accueil</a></li>
                            <li class="current">Inscription</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <section id="login" class="login section">
                <div class="container" data-aos="fade-up" data-aos-delay="100">
                    <div class="row justify-content-center">
                        <div class="col-lg-8 col-md-10">
                            <div class="auth-container" data-aos="fade-in" data-aos-delay="200">
                                <div class="auth-form login-form active">
                                    <div class="form-header">
                                        <h3>S'inscrire</h3>
                                        <p>Créer votre compte</p>
                                    </div>

                                    <div class="input-group mb-3">
                                        <span class="input-icon">
                                            <i class="bi bi-person-fill"></i>
                                        </span>
                                        <input type="text" name="name" class="form-control" placeholder="Nom" value="{{ old('name') }}" required autocomplete="on">
                                    </div>                                   
                                    
                                    <div class="input-group mb-3">
                                        <span class="input-icon">
                                            <i class="bi bi-envelope"></i>
                                        </span>
                                        <input type="email" name="email" class="form-control" placeholder="Adresse email" value="{{ old('email') }}" required autocomplete="email">
                                    </div>
                                    
                                    <div class="input-group mb-3">
                                        <span class="input-icon">
                                            <i class="bi bi-telephone"></i>
                                        </span>
                                        <input type="tel" name="number" class="form-control" placeholder="Numéro de téléphone" required autocomplete="on">
                                    </div> 
                                    
                                    <div class="input-group mb-3">
                                        <span class="input-icon">
                                            <i class="bi bi-lock"></i>
                                        </span>
                                        <input type="password" name="password" class="form-control" placeholder="Mot de passe" required autocomplete="current-password">
                                        <span class="password-toggle">
                                            <i class="bi bi-eye"></i>
                                        </span>
                                    </div>
                                    
                                    <div class="input-group mb-3">
                                        <span class="input-icon">
                                            <i class="bi bi-lock"></i>
                                        </span>
                                        <input type="password" name="password_confirmation" class="form-control" placeholder="Confirmation du mot de passe" required autocomplete="current-password">
                                        <span class="password-toggle">
                                            <i class="bi bi-eye"></i>
                                        </span>
                                    </div>                                    

                                    <button type="submit" class="auth-btn primary-btn mb-3">
                                        Créer votre compte
                                        <i class="bi bi-arrow-right"></i>
                                    </button>

                                    <div class="divider">
                                        <span>ou</span>
                                    </div>

                                    <button type="button" class="auth-btn social-btn">
                                        <i class="bi bi-google"></i>
                                        Continuer avec Google
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </form>
</x-layout>
