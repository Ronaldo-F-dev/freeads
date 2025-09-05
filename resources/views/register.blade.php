<x-layout>
    <main class="main">
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                @include('components/flash-messages')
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
                                    <h3>S'inscrire</h3>
                                    <p>Créer votre compte</p>
                                </div>

                                <form class="auth-form-content" action="{{ route('register') }}" method="POST">
                                    @csrf
                                    <div class="input-group mb-3">
                                        <span class="input-icon">
                                            <i class="bi bi-person-fill"></i>
                                        </span>
                                        <input type="text" class="form-control" placeholder="name" name="name"
                                            required="" value="{{ old('name') }}">
                                    </div>
                                    <div class="input-group mb-3">
                                        <span class="input-icon">
                                            <i class="bi bi-envelope"></i>
                                        </span>
                                        <input type="email" class="form-control" placeholder="Adresse email"
                                            required="" name="email" value="{{ old('email') }}">
                                    </div>
                                    <div class="input-group mb-3">
                                        <span class="input-icon">
                                            <i class="bi bi-telephone"></i>
                                        </span>
                                        <input type="tel" class="form-control" placeholder="Téléphone"
                                            name="number" required="" value="{{ old('number') }}">
                                    </div>
                                    <div class="input-group mb-3">
                                        <span class="input-icon">
                                            <i class="bi bi-lock"></i>
                                        </span>
                                        <input type="password" class="form-control" placeholder="Mot de passe"
                                            required="" name="password"
                                            pattern="(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{8,}">
                                        <span class="password-toggle">
                                            <i class="bi bi-eye"></i>
                                        </span>
                                    </div>
                                    <div class="input-group mb-3">
                                        <span class="input-icon">
                                            <i class="bi bi-lock"></i>
                                        </span>
                                        <input type="password" class="form-control"
                                            placeholder="Confirmation de Mot de passe" required=""
                                            name="password_confirmation"
                                            pattern="(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{8,}">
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
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</x-layout>
