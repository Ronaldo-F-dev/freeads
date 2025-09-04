<x-layout>
    <main class="main">
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Modifier {{$ads->title}}</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="/">Accueil</a></li>
                        <li class="current">Modifier publication</li>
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
                                    <p>Modifier votre publication</p>
                                </div>
                                @include('components/flash-messages')
                                <form class="auth-form-content" method="post" action="{{route('ads.update',$ads->id)}}" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    <div class="input-group mb-3">
                                        <select class="form-select" name="category_id" id="category_id" required>
                                            @foreach ($category as $cat)
                                                <option value="{{ $cat->id }}" {{ $ads->category_id == $cat->id ? 'selected' : '' }}>
                                                    {{ $cat->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('category_id')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                    <div class="input-group mb-3">
                                        <span class="input-icon"><i class="bi bi-pencil"></i></span>
                                        <input type="text" class="form-control" placeholder="titre de la publication"
                                               required="" name="title" value="{{old('title', $ads->title)}}">
                                    </div>
                                    @error('title')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror

                                    <div class="col-12 mb-3">
                                        <div class="form-group">
                                            <div class="input-with-icon">
                                                <textarea class="form-control" name="description" placeholder="description" style="height: 180px" required="">{{old('description', $ads->description)}}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    @error('description')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror

                                    <div class="input-group mb-3">
                                        <input type="file" class="form-control" name="image" accept="image/*">
                                    </div>
                                    @if($ads->image)
                                        <img src="{{asset('storage/' . $ads->image)}}" alt="{{$ads->title}}" style="width:100px;" class="mb-3"/>
                                        <p class="text-muted">Image actuelle - Laissez vide pour conserver</p>
                                    @endif
                                    @error('image')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror

                                    <div class="input-group mb-3">
                                        <span class="input-icon"><i class="bi bi-cash"></i></span>
                                        <input type="number" step="0.01" class="form-control" placeholder="prix"
                                               required="" name="price" value="{{old('price', $ads->price)}}">
                                    </div>
                                    @error('price')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror

                                    <div class="input-group mb-3">
                                        <span class="input-icon"><i class="bi bi-geo-alt"></i></span>
                                        <input type="text" class="form-control" placeholder="Adresse"
                                               required="" name="location" value="{{old('location', $ads->location)}}">
                                    </div>
                                    @error('location')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror

                                    <button type="submit" class="auth-btn primary-btn mb-3">
                                        Modifier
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
