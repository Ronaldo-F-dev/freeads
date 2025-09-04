<x-layout>
    <main class="main">
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Nouveau mot de passe</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="/">Accueil</a></li>
                        <li class="current">Nouveau mot de passe</li>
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
                                    <h3>Nouveau mot de passe</h3>
                                    <p>Nous allons vous aider à accéder à votre compte</p>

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
                                @include('components/flash-messages')
                                <form class="auth-form-content" method="POST" action="{{route('password.update')}}">
                                @csrf
                                    <input type="hidden" name="token" value="{{ $token }}">
                                    <input type="hidden" name="email" value="{{ $email }}">
                                    <div class="input-group mb-3">
                                        <span class="input-icon">
                                        <i class="bi bi-envelope"></i>
                                        </span>
                                        <input type="password" class="form-control" name="password" placeholder="nouveau mot de passe" required="">
                                               <!-- @error('email')
                                               <p class="text-red mt-3"> {{$message}} </p>
                                               @enderror -->
                                    </div>
                                    <div class="input-group mb-3">
                                        <span class="input-icon">
                                        <i class="bi bi-envelope"></i>
                                        </span>
                                        <input type="password" class="form-control" name="password_confirmation" placeholder="confirmer le nouveau mot de passe" required="">
                                        <!-- @error('email')
                                        <p class="text-red mt-3"> {{$message}} </p>
                                        @enderror -->
                                    </div>




                                    <button type="submit" name="submit" class="auth-btn primary-btn mb-3">
                                        Envoyer le lien
                                        <i class="bi bi-arrow-right"></i>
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
