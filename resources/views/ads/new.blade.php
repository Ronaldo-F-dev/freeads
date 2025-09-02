<x-layout>
    <main class="main">
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Nouvelle publication</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="/">Accueil</a></li>
                        <li class="current">Nouvelle publication</li>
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
                                    <h3>Publication</h3>
                                    <p>Ajouter une nouvelle publication</p>
                                </div>

                                <form class="auth-form-content">
                                    <div class="input-group mb-3">
                    <span class="input-icon">
                      <i class="bi bi-envelope"></i>
                    </span>
                                        <input type="email" class="form-control" placeholder="Adresse email" required=""
                                               autocomplete="email">
                                    </div>

                                    <div class="input-group mb-3">
                    <span class="input-icon">
                      <i class="bi bi-lock"></i>
                    </span>
                                        <input type="password" class="form-control" placeholder="Mot de passe"
                                               required=""
                                               autocomplete="current-password">
                                        <span class="password-toggle">
                      <i class="bi bi-eye"></i>
                    </span>
                                    </div>

                                    <div class="form-options mb-4">
                                        <div class="remember-me">
                                            <input type="checkbox" id="rememberLogin">
                                            <label for="rememberLogin">Garder ma session active</label>
                                        </div>
                                        <a href="#" class="forgot-password">Mot de passe oublié ?</a>
                                    </div>

                                    <button type="submit" class="auth-btn primary-btn mb-3">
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
