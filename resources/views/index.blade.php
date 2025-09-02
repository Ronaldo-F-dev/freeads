<x-layout>
<main class="main">
    <div class="page-title light-background">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0">Ads</h1>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="#">Home</a></li>
                    <li class="current">Ads</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-lg-4 sidebar">
                <div class="widgets-container">
                    <div class="product-categories-widget widget-item">
                        <h3 class="widget-title">Categories</h3>


                    </div>
                    <div class="pricing-range-widget widget-item">

                        <h3 class="widget-title">Prix</h3>

                        <div class="price-range-container">
                            <div class="current-range mb-3">
                                <span class="min-price">$0</span>
                                <span class="max-price float-end">$1000</span>
                            </div>

                            <div class="range-slider">
                                <div class="slider-track"></div>
                                <div class="slider-progress"></div>
                                <input type="range" class="min-range" min="0" max="1000" value="0" step="10">
                                <input type="range" class="max-range" min="0" max="1000" value="500" step="10">
                            </div>

                            <div class="price-inputs mt-3">
                                <div class="row g-2">
                                    <div class="col-6">
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text">$</span>
                                            <input type="number" class="form-control min-price-input" placeholder="Min"
                                                   min="0" max="1000" value="0" step="10">
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text">$</span>
                                            <input type="number" class="form-control max-price-input" placeholder="Max"
                                                   min="0" max="1000" value="500" step="10">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="filter-actions mt-3">
                                <button type="button" class="btn btn-sm btn-primary w-100">Appliquer le Filtre</button>
                            </div>
                        </div>

                    </div>

                    <div class="brand-filter-widget widget-item">

                        <h3 class="widget-title">Filtrer par adresse</h3>

                        <div class="brand-filter-content">
                            <div class="brand-search">
                                <input type="text" class="form-control" placeholder="Search brands...">
                                <i class="bi bi-search"></i>
                            </div>

                            <div class="brand-actions">
                                <button class="btn btn-sm btn-outline-primary">Appliquer le filtre</button>
                                <button class="btn btn-sm btn-link">Effacer tout</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <section id="category-header" class="category-header section">
                    <div class="container" data-aos="fade-up">
                        <div class="filter-container mb-4" data-aos="fade-up" data-aos-delay="100">
                            <div class="row g-3">
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="filter-item">
                                        <label for="sortBy" class="form-label">Trier par</label>
                                        <select class="form-select" id="sortBy">
                                            <option selected="">Titre A-Z</option>
                                            <option>Titre Z-A</option>
                                            <option>Date(Croissant)</option>
                                            <option>Date(Décroissant)</option>
                                        </select>
                                    </div>
                                </div>
                                @include('components/flash-messages')
                            </div>
                        </div>
                    </div>
                </section>
                <section id="category-product-list" class="category-product-list section">
                    <div class="container" data-aos="fade-up" data-aos-delay="100">
                        <div class="row g-4">
                            <div class="col-6 col-xl-4">
                                <div class="product-card" data-aos="zoom-in">
                                    <div class="product-image">
                                        <img src="{{asset('assets/img/product/product-f-1.webp')}}" class="main-image img-fluid"
                                             alt="Product">
                                        <img src="{{asset('assets/img/product/product-f-2.webp')}}" class="hover-image img-fluid"
                                             alt="Product Variant">
                                    </div>
                                    <div class="product-badge sale">300$</div>
                                    <div class="product-details">
                                        <div class="product-category">Catégorie</div>
                                        <h4 class="product-title"><a href="#">Titre</a></h4>
                                        <p class="produit-description">Description</p>
                                        <div class="product-meta">
                                            <div class="product-price">Par auteur</div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <section id="category-pagination" class="category-pagination section">

                    <div class="container">
                        <nav class="d-flex justify-content-center" aria-label="Page navigation">
                            <ul>
                                <li>
                                    <a href="#" aria-label="Previous page">
                                        <i class="bi bi-arrow-left"></i>
                                        <span class="d-none d-sm-inline">Précédent</span>
                                    </a>
                                </li>

                                <li><a href="#" class="active">1</a></li>
                                <li><a href="#">2</a></li>
                                <li><a href="#">3</a></li>
                                <li class="ellipsis">...</li>
                                <li><a href="#">8</a></li>
                                <li><a href="#">9</a></li>
                                <li><a href="#">10</a></li>

                                <li>
                                    <a href="#" aria-label="Next page">
                                        <span class="d-none d-sm-inline">Suivant</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>

                </section>

            </div>

        </div>
    </div>

</main>
</x-layout>
