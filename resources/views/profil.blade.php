<x-layout>
<main class="main">
    <div class="page-title light-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Compte</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="{{ route('home') }}">Accueil</a></li>
            <li class="current">Compte</li>
          </ol>
        </nav>
      </div>
    </div>
    <section id="account" class="account section">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="mobile-menu d-lg-none mb-4">
          <button class="mobile-menu-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#profileMenu">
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
                <h4>AWADEME Ronaldo</h4>
                <div class="user-status">
                  <i class="bi bi-award"></i>
                  <span>Membre depuis -----</span>
                </div>
              </div>

              <nav class="menu-nav">
                <ul class="nav flex-column" role="tablist">
                  <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#orders">
                      <i class="bi bi-box-seam"></i>
                      <span>Mes Annonces</span>
                      <span class="badge">3</span>
                    </a>
                  </li>
                  
                  
                  
                  <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#addresses">
                      <i class="bi bi-geo-alt"></i>
                      <span>Adresse</span>
                    </a>
                  </li>
                  
                </ul>

                <div class="menu-footer">
                  
                  <a href="#" class="logout-link">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Déconnexion</span>
                  </a>
                </div>
              </nav>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
</x-layout>