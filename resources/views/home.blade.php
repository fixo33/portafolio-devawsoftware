<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Portfolio</title>
    <link rel="stylesheet" href="{{asset('css/app.css')}}">
    <link rel="stylesheet" href="{{asset('css/styles.css')}}">
    <link rel="stylesheet" href="{{asset('vendor/fontawesome-free/css/all.min.css')}}">
    <script src="https://code.iconify.design/3/3.1.0/iconify.min.js"></script>
    <style>
        .portfolio {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            align-items: center;
            margin: 0 auto;
            width: 80%;
        }
        .row-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            margin: auto;
            width: 80%;
        }
        .card-skill {
            /* flex-direction: row;
            width: var(--square-size);
            height: var(--square-size);
            margin: 7px;
            text-align: center;
            background-color: var(--secondary-color);
            box-shadow: var(--third-color) 0px 10px 20px;
            color: var(--fifth-color);
            border-radius: 10px;
            padding: 20px; */
            /* align-content: space-around; */
        }
    </style>
</head>
<body>
    @php
        $skills = \App\Models\Skill::all();
        $words = "Hi, I'm Fabian, web developer";
        // dd(str_split($words));
    @endphp
    <header>
        <nav>
            <div class="content-nav content">
                <div class="logo">
                    {{-- <img src="https://vportfolio.easydelbd.com/uploads/logo.png" alt="logo"> --}}
                    <img src="{{asset('images/logo.svg')}}" alt="logo">
                </div>
                <a href="javascript:void(0);" class="icon fa fa-bars"></a>
                <ul>
                    <li class="active"><a href="#home">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#portfolio">Portfolio</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>
        </nav>
    </header>
    <main>
        <section id="home" style="">
            <div id="particle"></div>
            <div class="home-content">
                <div class="words">
                    <h1 aria-label="Hi, I'm Fabian,web developer." class="blast-root">
                        Hi, <br> I'm <span class="space"></span>
                        Fabian, <br>
                        web<span class="space"></span>developer.
                    {{-- @foreach (str_split($words) as $letter)
                        <span aria-hidden="true" class="rubberBand">{{$letter}}</span>
                    @endforeach --}}
                    </h1>
                </div>
            </div>
        </section>
        <section id="about">
            <div class="about-area content">
                <div class="title">
                    <h2>About <span>Me</span></h2>
                </div>
                <div class="main-area">
                    <div class="info">
                        <div class="info-description">My name is Fabian, I am a web developer from Guayaquil, Ecuador. I have experience building and customizing websites made in Laravel and other tenologies.</div>
                        <div class="info-content">
                            <h2>Personal Info</h2>
                            <div class="info-item">
                                <h3>Name : <span>Fabian</span></h3>
                            </div>
                            <div class="info-item">
                                <h3>Freelance : <span>Available</span></h3>
                            </div>
                            <div class="info-item">
                                <h3>Location : <span>Guayaquil, Ecuador</span></h3>
                            </div>
                            <div class="info-item">
                                <h3>Skill : <span>Front-End & Back-End</span></h3>
                            </div>
                            <div class="info-item">
                                <h3>Language : <span>Spanish, English</span></h3>
                            </div>
                            <div class="info-item">
                                <h3>Experience : <span>5 Years</span></h3>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
        <section id="skill">
            <div class="skill-area content">
                <div class="title">
                    <h2><span>My</span> Skills</h2>
                </div>
                <div class="main-area">
                    <div class="items">
                        @foreach ($skills as $skill)
                        <div class="card-skill">
                            <div class="image">
                                <img src="{{$skill->image}}" alt="{{$skill->name}}">
                            </div>
                            <div class="name">
                                {{ Str::upper($skill->name) }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
        <section id="portfolio">
            <div class="portfolio-area content">
                <div class="title">
                    <h2><span>My</span> Portfolio</h2>
                </div>
                <div class="main-area">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        @foreach($user->portfolios as $portfolio)
                        <div class="group relative overflow-hidden rounded-xl bg-white shadow-lg transition-all duration-300 hover:shadow-xl">
                            <!-- Imagen -->
                            <div class="aspect-video overflow-hidden">
                                <img src="{{$portfolio->image}}" 
                                     alt="{{$portfolio->title}}" 
                                     class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                            </div>
                            
                            <!-- Overlay con contenido -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                                <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                                    <!-- Título -->
                                    <h3 class="text-xl font-bold mb-2">{{$portfolio->title}}</h3>
                                    
                                    <!-- Descripción -->
                                    @if($portfolio->description)
                                    <p class="text-sm text-gray-200 mb-3 line-clamp-2">{{$portfolio->description}}</p>
                                    @endif
                                    
                                    <!-- Skills -->
                                    <div class="flex flex-wrap gap-2 mb-4">
                                        @foreach ($portfolio->skills as $skill)
                                        <span class="inline-block px-2 py-1 text-xs bg-blue-500/80 rounded-full">{{$skill->name}}</span>
                                        @endforeach
                                    </div>
                                    
                                    <!-- Botones -->
                                    <div class="flex gap-2">
                                        @if($portfolio->link && $portfolio->link !== '#')
                                        <a href="{{$portfolio->link}}" 
                                           target="{{$portfolio->target}}" 
                                           class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors">
                                            <span class="iconify mr-2" data-icon="mdi:open-in-new" data-width="16" data-height="16"></span>
                                            View
                                        </a>
                                        @endif
                                        
                                        @if($portfolio->github_repo)
                                        <a href="{{$portfolio->github_repo}}" 
                                           target="_blank" 
                                           class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-gray-800 rounded-lg hover:bg-gray-900 transition-colors">
                                            <span class="iconify mr-2" data-icon="mdi:github" data-width="16" data-height="16"></span>
                                            GitHub
                                        </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
        <section id="contact">
            <div class="contact-area content">
                <div class="title">
                    <h2>Contact <span>Me</span></h2>
                </div>
                <div class="main-area">
                    <div class="contact-info">
                        <div class="contact-info-content">
                            <i class="fas fa-mobile-alt"></i>
                            <div class="contact-info-text">
                                <div class="info-title">phone</div>
                                <div class="info-text">{{$user->mobile}}</div>
                            </div>
                        </div>
                        <div class="contact-info-content">
                            <i class="far fa-envelope"></i>
                            <div class="contact-info-text">
                                <div class="info-title">email</div>
                                <div class="info-text">{{$user->email_address}}</div>
                            </div>
                        </div>
                        <div class="contact-info-content">
                            <i class="fas fa-map-marker-alt"></i>
                            <div class="contact-info-text">
                                <div class="info-title">address</div>
                                <div class="info-text">Guayaquil, Ecuador</div>
                            </div>
                        </div>
                    </div>
                    {{-- <div class="description">Lorem ipsum dolor sit amet consectetur adipisicing elit. Minima autem illo ea necessitatibus, aliquam suscipit, similique minus harum in vel fuga non earum voluptatum quos. Consequatur, minus! Reiciendis, esse itaque.</div> --}}
                    <div id="form"></div>

                </div>
            </div>
        </section>
    </main>
    <footer>
        <div class="socials">
            @foreach($user->socials as $social)
                <a href="{{$social->link}}" target="_blank" class="{{$social->class_name}}"></a>
            @endforeach
        </div>
        <div class="copyright">
            <p>{{ date('Y') }} &copy; All Rights Reserved</p>
        </div>
    </footer>

    {{-- TRABAJOS --}}
    {{-- <h2>Portfolio</h2>
    <div class="portfolio">
        <div class="portfolio__item">
            <img src="{{$skills[0]->image}}" alt="" srcset="">
        </div>
        <div class="portfolio__item">
            <img src="{{asset('images/no-image.png')}}" alt="" srcset="">
        </div>
        <div class="portfolio__item">
            <img src="{{asset('images/no-image.png')}}" alt="" srcset="">
        </div>
    </div> --}}
    {{-- CONTACT --}}
    {{-- <h2>Contacto</h2> --}}
    {{-- script jquery --}}
    <script src="{{ asset('js/jquery.js')}}"></script>
    <script src="{{ asset("js/particles/particles.min.js")}}"></script>
    <script src="{{ asset("js/blast.js")}}"></script>
    <script src="{{ asset("js/frontend.js")}}"></script>
    <script>
        /* particlesJS.load(@dom-id, @path-json, @callback (optional)); */
        particlesJS.load('particle', '{{ asset('js/particles/particles.json') }}', function() {
        console.log('callback - particles.js config loaded');
        });



        // const spans = document.querySelectorAll('.words .letter');
        // spans.forEach((span, idx) => {
        //     span.addEventListener('mouseover', (e) => {
        //         e.target.classList.add('rubberBand');
        //     });
        //     span.addEventListener('animationend', (e) => {
        //         e.target.classList.remove('rubberBand');
        //     });
        // });
    </script>
</body>
</html>
