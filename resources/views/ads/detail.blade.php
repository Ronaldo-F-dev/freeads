<x-layout>
    <main class="main">
        <div class="page-title light-background">

            <!-- Page Title -->
            <div class="page-title light-background">
                <div class="container d-lg-flex justify-content-between align-items-center">
                    <h1 class="mb-2 mb-lg-0"> Détails Annonce</h1>
                    <nav class="breadcrumbs">
                        <ol>
                            <li><a href="{{ route('home') }}">Accueil</a></li>
                            <li class="current"> Détails Annonce</li>
                        </ol>
                    </nav>
                </div>
            </div><!-- End Page Title -->

            <!-- Product Details Section -->
            <section id="product-details" class="product-details section">

                <div class="container" data-aos="fade-up" data-aos-delay="100">
                    @include('components/flash-messages')
                    <div class="row g-4">
                        <!-- Product Gallery -->
                        <div class="col-lg-7" data-aos="zoom-in" data-aos-delay="150">
                            <div class="product-gallery">
                                <div class="main-showcase">
                                    <div class="">
                                        <img src="{{ asset('storage/' . $annonce->image) }}" alt="{{ $annonce->title }}"
                                            class="img-fluid " id="main-product-image"
                                            data-zoom="{{ $annonce->image }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Product Details -->
                        <div class="col-lg-5 " data-aos="fade-left" data-aos-delay="200">
                            <div class="product-details mt-2">
                                <div class="product-badge-container">
                                    <span class="badge-category">{{ $annonce->category->name }} </span>
                                    <div class="rating-group">
                                        <div class="stars">
                                            <p>Publié par : <span
                                                    class="review-text">{{ $annonce->user->id === Auth::id() ? 'vous' : $annonce->user->name ?? 'Anonyme' }}</span>
                                            </p>
                                        </div>

                                    </div>
                                </div>

                                <h1 class="product-name">{{ $annonce->title }}</h1>

                                <div class="pricing-section">
                                    <div class="price-display">
                                        <span class="sale-price">{{ $annonce->price }} FCFA</span>
                                        {{-- <span class="regular-price">$239.99</span> --}}
                                    </div>
                                    <div class="savings-info">
                                        <span class="save-amount">Emplacement: </span>
                                        <span class="discount-percent">{{ $annonce->location }}</span>
                                    </div>
                                </div>

                                <div class="product-description">
                                    <p>{{ $annonce->description }}</p>
                                </div>

                                <!-- Purchase Options -->
                                <div class="purchase-section">
                                    @if ($annonce->user->id === Auth::id())
                                        <div class="action-buttons ">
                                            <a href="{{ route('ads.edit', $annonce->id) }}">
                                                <button class="btn btn-warning text-light ">
                                                    <i class="bi bi-pencil"></i>
                                                    Modifier
                                                </button>
                                            </a>

                                            <a href="#"
                                                onclick="if(confirm('Attention ! Supprimer ? ')){document.getElementById('deleteForm{{ $annonce->id }}').submit();}">
                                                <button class="btn btn-danger">
                                                    <i class="bi bi-trash"></i>
                                                    Supprimer
                                                </button>
                                            </a>
                                            <form method="post" action="{{ route('ads.delete', $annonce->id) }}"
                                                id="deleteForm{{ $annonce->id }}">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </div>
                                    @endif

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </section><!-- /Product Details Section -->


        </div>

    </main>
</x-layout>
