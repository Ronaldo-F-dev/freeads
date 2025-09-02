<x-layout>
    <main class="main">
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Se connecter</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="/">Accueil</a></li>
                        <li class="current">Connexion</li>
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
                                    <h3>Bon retour</h3>
                                    <p>Connectez-vous à votre compte</p>

                                    @if($errors->any())
                                    <div class="bg-red p-3">
                                        <p class="text-red-700">Erreur: </p>
                                        <span class="text-red-700">
                                            {{$errors->first()}}
                                        </span>
                                        <br>
                                    </div>
                                    @endif
                                </div>

<<<<<<< HEAD
                                <form class="auth-form-content" method="post">
=======
                                <form class="auth-form-content" method="POST" action="{{route('login.submit')}}">
                                <!-- pour proteger les donnees contre les attaques crsf    -->
                                @csrf
>>>>>>> login
                                    <div class="input-group mb-3">
                                        <span class="input-icon">
                                        <i class="bi bi-envelope"></i>
                                        </span>
                                        <input type="email" class="form-control" name="email" placeholder="Adresse email" required=""
                                               autocomplete="email" value="{{old('email')}}">
                                               <!-- @error('email')
                                               <p class="text-red mt-3"> {{$message}} </p>
                                               @enderror -->
                                    </div>

                                    <div class="input-group mb-3">
                                        <span class="input-icon">
                                        <i class="bi bi-lock"></i>
                                        </span>
                                        <input type="password" class="form-control" name="password" placeholder="Mot de passe"
                                               required=""
                                               autocomplete="current-password" value="{{old('password')}}">
                                        <span class="password-toggle">
                                        <i class="bi bi-eye"></i>
                                        </span>

                                        @error('password')
                                        <p class="text-red mt-3"> {{$message}} </p>
                                        @enderror
                                    </div>

                                    <div class="form-options mb-4">
                                        <div class="remember-me">
                                            <input type="checkbox" id="rememberLogin">
                                            <label for="rememberLogin">Garder ma session active</label>
                                        </div>
                                        <a href="#" class="forgot-password">Mot de passe oublié ?</a>
                                    </div>

                                    <button type="submit" name="submit" class="auth-btn primary-btn mb-3">
                                        Se connecter
                                        <i class="bi bi-arrow-right"></i>
                                    </button>

                                    <div class="divider">
                                        <span>ou</span>
                                    </div>

                                    <button type="button" class="auth-btn social-btn">
                                        <i class="bi bi-google"></i>
                                        Continuer avec Google
                                    </button>

                                    <div class="switch-form">
                                        <span>Pas de compte ?</span>
                                        <button type="button" class="switch-btn" data-target="register">Créer un compte
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</x-layout>
