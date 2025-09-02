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
                                <form class="auth-form-content" method="post">
                                    <div class="input-group mb-3">
                                        <select class="form-select" id="sortBy">
                                            <option selected="">Featured</option>
                                            <option>Price: Low to High</option>
                                            <option>Price: High to Low</option>
                                            <option>Customer Rating</option>
                                            <option>Newest Arrivals</option>
                                        </select>
                                    </div>

                                    <div class="input-group mb-3">
                                        <span class="input-icon"><i class="bi bi-pencil"></i></span>
                                        <input type="text" class="form-control" placeholder="titre de la publication"
                                               required="" name="title">
                                    </div>

                                    <div class="col-12 mb-3">
                                        <div class="form-group">
                                            <div class="input-with-icon">
                                                <textarea class="form-control" name="description" placeholder="description" style="height: 180px" required=""></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="input-group mb-3">
                                        <input type="file" class="form-control" required="" name="image">
                                    </div>
                                    <div class="input-group mb-3">
                                        <span class="input-icon"><i class="bi bi-cash"></i></span>
                                        <input type="number" class="form-control" placeholder="prix"
                                               required="" name="price">
                                    </div>
                                    <div class="input-group mb-3">
                                        <span class="input-icon"><i class="bi bi-telegram"></i></span>
                                        <input type="text" class="form-control" placeholder="Adresse"
                                               required="" name="adresse">
                                    </div>
                                    @csrf
                                    <button type="submit" class="auth-btn primary-btn mb-3">
                                        Publier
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
