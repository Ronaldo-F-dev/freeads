<x-layout>
    <main class="main">
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Annonces</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('home') }}">Accueil</a></li>
                        <li class="current">Annonces</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-lg-4 sidebar">
                    <div class="widgets-container">
                        <div class="product-categories-widget widget-item">
                            <h3 class="widget-title">Catégories</h3>
                            <div class="categories-list">
                                <div class="category-item">
                                    <a href="#" class="category-filter active" data-category="">
                                        <span>Toutes catégories</span>
                                    </a>
                                </div>
                                @foreach ($categories as $category)
                                    <div class="category-item">
                                        <a href="{{ route('ads.search', ['category_id' => $category->id]) }}"
                                            class="category-filter" data-category="{{ $category->id }}">
                                            <span>{{ $category->name }}</span>
                                            <span class="count">({{ $category->ads_count }})</span>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="pricing-range-widget widget-item">
                            <h3 class="widget-title">Prix</h3>
                            <form method="GET" action="{{ route('ads.search') }}">
                                <div class="price-range-container">
                                    <div class="current-range mb-3">
                                        <span class="min-price">0 FCFA</span>
                                        <span class="max-price float-end">1000000 FCFA</span>
                                    </div>

                                    <div class="range-slider">
                                        <div class="slider-track"></div>
                                        <div class="slider-progress"></div>
                                        <input type="range" class="min-range" min="0" max="1000000"
                                            value="{{ request('min_price') }}" step="5000" name="min_price">
                                        <input type="range" class="max-range" min="0" max="1000000"
                                            value="{{ request('max_price') }}" step="5000" name="max_price">
                                    </div>

                                    <div class="price-inputs mt-3">
                                        <div class="row g-2">
                                            <div class="col-6">
                                                <div class="input-group input-group-sm">
                                                    <input type="number" class="form-control min-price-input"
                                                        placeholder="Min" min="0" max="1000000" value="0"
                                                        step="5000">
                                                    <span class="input-group-text">FCFA</span>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="input-group input-group-sm">
                                                    <input type="number" class="form-control max-price-input"
                                                        placeholder="Max" min="0" max="1000000" value="1000000"
                                                        step="5000">
                                                    <span class="input-group-text">FCFA</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="filter-actions mt-3">
                                        <button type="submit" class="btn btn-sm btn-primary w-100">Appliquer le
                                            filtre</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="brand-filter-widget widget-item">
                            <h3 class="widget-title">Filtrer par adresse</h3>
                            <div class="brand-filter-content">
                                <form method="GET" action="{{ route('ads.search') }}">
                                    @csrf
                                    <div class="brand-search">
                                        <input type="text" class="form-control" placeholder="Rechercher une ville..."
                                            value="{{ request('address') }}">
                                        <i class="bi bi-search"></i>
                                    </div>
                                    <div class="brand-actions">
                                        <button type="submit" class="btn btn-sm btn-outline-primary">Appliquer le
                                            filtre</button>
                                        <button type="reset" class="btn btn-sm btn-link">Effacer tout</button>
                                    </div>
                                </form>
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
                                            <form method="GET" action="{{ route('ads.search') }}">
                                                <input type="hidden" name="annonce"
                                                    value="{{ request('annonce') }}">
                                                <input type="hidden" name="min_price"
                                                    value="{{ request('min_price') }}">
                                                <input type="hidden" name="max_price"
                                                    value="{{ request('max_price') }}">
                                                <input type="hidden" name="address"
                                                    value="{{ request('address') }}">
                                                <input type="hidden" name="category_id"
                                                    value="{{ request('category_id') }}">
                                                <select class="form-select" name="sortBy" id="sortBy"
                                                    onchange="this.form.submit()">
                                                    <option value="" disabled
                                                        {{ request('sortBy') == '' ? 'selected' : '' }}>Choisir
                                                    </option>
                                                    <option value="Date(Décroissant)"
                                                        {{ request('sortBy') == 'Date(Décroissant)' ? 'selected' : '' }}>
                                                        Plus récent</option>
                                                    <option value="Date(Croissant)"
                                                        {{ request('sortBy') == 'Date(Croissant)' ? 'selected' : '' }}>
                                                        Plus ancien</option>
                                                    <option value="Titre A-Z"
                                                        {{ request('sortBy') == 'Titre A-Z' ? 'selected' : '' }}>Titre
                                                        A-Z</option>
                                                    <option value="Titre Z-A"
                                                        {{ request('sortBy') == 'Titre Z-A' ? 'selected' : '' }}>Titre
                                                        Z-A</option>
                                                    <option value="Prix(Croissant)"
                                                        {{ request('sortBy') == 'Prix(Croissant)' ? 'selected' : '' }}>
                                                        Prix croissant</option>
                                                    <option value="Prix(Décroissant)"
                                                        {{ request('sortBy') == 'Prix(Décroissant)' ? 'selected' : '' }}>
                                                        Prix décroissant</option>
                                                </select>
                                            </form>

                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 col-lg-6">
                                        <div class="results-info">
                                            <p id="results-info" class="mb-0 pt-4">
                                                {{ count($ads) }} annonce(s) trouvée(s)
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @include('components/flash-messages')
                        </div>
                    </section>
                    <section id="category-product-list" class="category-product-list section">
                        <div class="container" data-aos="fade-up" data-aos-delay="100">
                            <div class="row g-4" id="ads-container">
                                @forelse($ads as $ad)
                                    <div class="col-6 col-xl-4">
                                        <div class="product-card" data-aos="">
                                            <a href="{{ route('annonce.detail', $ad->id) }}">
                                                <div class="product-image">
                                                    <img src="{{ asset('storage/' . $ad->image) }}"
                                                        class=" img-fluid" alt="{{ $ad->title }}">

                                                    @if ($ad->image2)
                                                        <img src="{{ asset('storage/' . $ad->image2) }}"
                                                            class="hover-image img-fluid" alt="Product Variant">
                                                    @else
                                                    @endif
                                                </div>
                                            </a>
                                            <div class="product-badge sale">
                                                {{ number_format($ad->price, 0, ',', ' ') }} FCFA</div>
                                            <div class="product-details">
                                                <div class="product-category">{{ $ad->category->name }}</div>
                                                <h4 class="product-title">
                                                    <a href="#">{{ Str::limit($ad->title, 30) }}</a>
                                                </h4>
                                                <p class="produit-description">{{ Str::limit($ad->description, 60) }}
                                                </p>
                                                <div class="product-meta">
                                                    <small class="text-muted">Par
                                                        {{ $ad->user->id === Auth::id() ? 'vous' : $ad->user->name ?? 'Anonyme' }}</small>
                                                </div>
                                                @if ($ad->user->id === Auth::id())
                                                    <div class="d-flex justify-content-between mx-auto">
                                                        <a href="{{ route('ads.edit', $ad->id) }}"><i
                                                                class="text text-warning bi bi-pencil"></i></a>
                                                        <a href="#"
                                                            onclick="if(confirm('Attention ! Supprimer ? ')){document.getElementById('deleteForm{{ $ad->id }}').submit();}">
                                                            <i class="text text-danger bi bi-trash"></i>
                                                        </a>
                                                        <form method="post"
                                                            action="{{ route('ads.delete', $ad->id) }}"
                                                            id="deleteForm{{ $ad->id }}">
                                                            @csrf
                                                            @method('DELETE')
                                                        </form>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="no-results text-center py-5">
                                            <i class="bi bi-search fs-1 text-muted"></i>
                                            <h4 class="mt-3">Aucune annonce trouvée</h4>
                                            <p class="text-muted">Aucune annonce disponible pour le moment.</p>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </section>

                    {{ $ads->links() }}

                </div>
            </div>
        </div>
    </main>
    <script></script>
</x-layout>
