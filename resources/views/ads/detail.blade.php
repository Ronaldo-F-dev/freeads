<x-layout>
<main class="main">
    <div class="page-title light-background">

    <!-- Page Title -->
    <div class="page-title light-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0"> Détails Annonce</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="{{route('home')}}">Accueil</a></li>
            <li class="current"> Détails Annonce</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Product Details Section -->
    <section id="product-details" class="product-details section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row g-4">
          <!-- Product Gallery -->
          <div class="col-lg-7" data-aos="zoom-in" data-aos-delay="150">
            <div class="product-gallery">
              <div class="main-showcase">
                <div class="image-zoom-container">
                  <img src="{{ $annonce->image }}" alt="Product Main" class="img-fluid main-product-image drift-zoom" id="main-product-image" data-zoom="{{ $annonce->image }}">

                  <div class="image-navigation">
                    <button class="nav-arrow prev-image image-nav-btn prev-image" type="button">
                      <i class="bi bi-chevron-left"></i>
                    </button>
                    <button class="nav-arrow next-image image-nav-btn next-image" type="button">
                      <i class="bi bi-chevron-right"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Product Details -->
          <div class="col-lg-5" data-aos="fade-left" data-aos-delay="200">
            <div class="product-details">
              <div class="product-badge-container">
                <span class="badge-category">{{ $annonce->name }} </span>
                <div class="rating-group">
                  <div class="stars">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-half"></i>
                  </div>
                  <span class="review-text">(127 reviews)</span>
                </div>
              </div>

              <h1 class="product-name">{{ $annonce->title }}</h1>

              <div class="pricing-section">
                <div class="price-display">
                  <span class="sale-price">${{ $annonce->price }}</span>
                  <span class="regular-price">$239.99</span>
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
                 @if($ads->user->id === Auth::id())
                <div class="action-buttons">
                  <a href="{{route('ads.edit', $ads->id)}}">
                  <button class="btn primary-action">
                    <i class="bi bi-pencil"></i>
                    Modifier
                  </button>
                  </a>

                  <a href="#" onclick="if(confirm('Attention ! Supprimer ? ')){document.getElementById('deleteForm{{$ads->id}}').submit();}">
                  <button class="btn secondary-action">
                    <i class="bi bi-trash"></i>
                    Supprimer
                  </button>
                  </a>
                   <form method="post" action="{{route('ads.delete',$ads->id)}}" id="deleteForm{{$ads->id}}">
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
