<x-layout>
    <main class="main">
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Profil</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('home') }}">Accueil</a></li>
                        <li class="current">Profil</li>
                    </ol>
                </nav>
            </div>
        </div>
        <section id="account" class="account section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="mobile-menu d-lg-none mb-4">
                    <button class="mobile-menu-toggle" type="button" data-bs-toggle="collapse"
                        data-bs-target="#profileMenu">
                        <i class="bi bi-grid"></i>
                        <span>Menu</span>
                    </button>
                </div>
                <div class="row g-4">
                    <div class="col-lg-3">
                        <div class="profile-menu collapse d-lg-block" id="profileMenu">
                            <div class="user-info" data-aos="fade-right">
                                <div class="user-avatar">
                                    <img src="assets/img/person/person-f-1.webp" alt="Profile" loading="lazy">
                                    <span class="status-badge"><i class="bi bi-shield-check"></i></span>
                                </div>
                                <h4>{{ $user->name }}</h4>
                                <div class="user-status">
                                    <i class="bi bi-award"></i>
                                    <span>Membre {{ $user->created_at->diffForHumans() }}</span>
                                </div>
                            </div>

                            <nav class="menu-nav">
                                <div class="menu-footer">
                                    <a href="#" class="btn btn-danger"
                                        onclick="if(confirm('Voulez-vous déconnecter ? ')){document.getElementById('deconnexionForm').submit();}">
                                        <i class="bi bi-box-arrow-right text-white"></i>
                                        <span class="text text-white">Déconnexion</span>
                                    </a>
                                    <form id="deconnexionForm" method="post" action="{{ route('logout') }}">
                                        @csrf
                                    </form>
                                </div>
                            </nav>
                        </div>
                    </div>
                    <div class="col-lg-9">
                        <div class="content-area">
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="orders">
                                    <div class="section-header" data-aos="fade-up">
                                        <h2>Paramètre du compte</h2>

                                    </div>
                                    <div class="settings-content">
                                        <div class="settings-section" data-aos="fade-up">
                                            <h3>Informations Personnelles</h3>
                                            <form class="php-email-form settings-form" method="post"
                                                action="{{ route('update.profil') }}">
                                                @method('PUT')
                                                @csrf
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label for="lastName" class="form-label">Nom complet</label>
                                                        <input type="text" name="name" class="form-control"
                                                            id="lastName" value="{{ $user->name }}" required="">
                                                    </div>
                                                    @error('name')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                    <div class="col-md-6">
                                                        <label for="email" class="form-label">Email</label>
                                                        <input type="email" name="email" class="form-control"
                                                            id="email" value="{{ $user->email }}" required="">
                                                    </div>
                                                    @error('email')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                    <div class="col-md-6">
                                                        <label for="phone" class="form-label">Phone</label>
                                                        <input type="tel" name="phone" class="form-control"
                                                            id="phone" value="+229 0199653843">
                                                    </div>
                                                </div>

                                                <div class="form-buttons">
                                                    <button type="submit" class="btn-save">Appliquer les
                                                        modifications</button>
                                                </div>
                                            </form>
                                        </div>
                                        @include('components/flash-messages')
                                        <div class="settings-section" data-aos="fade-up" data-aos-delay="200">
                                            <h3>Securité</h3>
                                            <form class="php-email-form settings-form" method="post"
                                                action="{{ route('update.password') }}">
                                                @method('PUT')
                                                @csrf
                                                <div class="row g-3">
                                                    <div class="col-md-12">
                                                        <label for="currentPassword" class="form-label">Mot de passe
                                                            actuel</label>
                                                        <input type="password" name="current_password"
                                                            class="form-control" id="currentPassword" required="">
                                                    </div>
                                                    @error('current_password')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                    <div class="col-md-6">
                                                        <label for="newPassword" class="form-label">Nouveau mot de
                                                            passe</label>
                                                        <input type="password" name="new_password"
                                                            class="form-control" id="newPassword" required="">
                                                    </div>
                                                    @error('new_password')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                    <div class="col-md-6">
                                                        <label for="confirmPassword" class="form-label">Confirmer le
                                                            nouveau mot de passe</label>
                                                        <input type="password" name="password_confirmation"
                                                            class="form-control" id="confirmPassword" required="">
                                                    </div>
                                                    @error('password_confirmation')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="form-buttons">
                                                    <button type="submit" class="btn-save">Changer mon mot de
                                                        passe</button>
                                                </div>

                                            </form>
                                        </div>
                                        <div class="settings-section danger-zone" data-aos="fade-up"
                                            data-aos-delay="300">
                                            <h3>Supprimer mon compte</h3>
                                            <form action="{{ route('profil.destroy', Auth::id()) }}" method="POST"
                                                id="deleteProfil">
                                                @method('DELETE')
                                                @csrf
                                            </form>
                                            <div class="danger-zone-content">
                                                <p>Une fois votre compte supprimé, vous ne pourrez plus revenir en
                                                    arrière. Soyez-en sûr.</p>
                                                <button class="btn-danger" href="#"
                                                    onclick="if(confirm('êtes-vous sûr de supprimer votre compte ? Cette action est irréversible.')){document.getElementById('deleteProfil').submit();}">Supprimer
                                                    mon
                                                    compte</button>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </section>
    </main>
</x-layout>
