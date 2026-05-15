<!DOCTYPE html>
<html class="dark" lang="es">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>{{ $profile->name ?? 'Portfolio' }} | {{ $profile->title ?? '' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=JetBrains+Mono:wght@400&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <style>
        body { background-color: #13131b; color: #e4e1ed; font-family: 'Inter', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .bento-card { background-color: #1f1f27; border: 1px solid rgba(255,255,255,0.05); transition: border-color 0.3s ease; }
        .bento-card:hover { border-color: rgba(192,193,255,0.3); }
        .glass-card { background: rgba(31,31,39,0.7); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.05); }
    </style>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: { extend: { colors: { primary: '#c0c1ff', secondary: '#4edea3', tertiary: '#ffb783' } } }
        }
    </script>
</head>
<body>

<!-- Navbar -->
<header class="fixed top-0 w-full z-50 backdrop-blur-xl border-b border-white/10 flex items-center justify-between px-6 md:px-12 h-14" style="background:rgba(19,19,27,0.8)">
    <div class="flex items-center gap-2">
        <span class="material-symbols-outlined text-primary">terminal</span>
        <span class="font-bold text-primary text-lg">{{ $profile->name ?? 'Portfolio' }}</span>
    </div>
    <nav class="hidden md:flex items-center gap-8">
        <a href="#intro"          class="text-xs font-bold uppercase tracking-widest text-primary hover:opacity-80">Intro</a>
        <a href="#experience"     class="text-xs font-bold uppercase tracking-widest text-gray-400 hover:text-primary transition-colors">Experiencia</a>
        <a href="#skills"         class="text-xs font-bold uppercase tracking-widest text-gray-400 hover:text-primary transition-colors">Skills</a>
        <a href="#projects"       class="text-xs font-bold uppercase tracking-widest text-gray-400 hover:text-primary transition-colors">Proyectos</a>
        <a href="#certifications" class="text-xs font-bold uppercase tracking-widest text-gray-400 hover:text-primary transition-colors">Certificaciones</a>
        <a href="#contact" class="text-xs font-bold uppercase tracking-widest text-gray-400 hover:text-primary transition-colors">Contacto</a>
    </nav>
    @if($profile && $profile->cv)
        <a href="{{ route('cv.download') }}"
           class="hidden md:flex items-center gap-2 px-4 py-2 bg-primary text-gray-900 rounded-lg font-bold text-sm hover:opacity-90 transition-opacity">
            <span class="material-symbols-outlined text-sm">download</span>
            CV
        </a>
    @endif
</header>

<main class="pt-24 pb-32 max-w-7xl mx-auto px-6 md:px-12">

    {{-- HERO --}}
    <section id="intro" class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start mb-16">
        <div class="md:col-span-5 flex flex-col gap-4">
            <div class="relative group">
                <div class="absolute -inset-1 bg-gradient-to-r from-primary to-secondary rounded-xl blur opacity-20 group-hover:opacity-40 transition duration-1000"></div>
                <div class="relative aspect-square rounded-xl overflow-hidden bento-card">
                    @if($profile && $profile->photo)
                        <img src="{{ Storage::url($profile->photo) }}"
                             alt="{{ $profile->name }}"
                             class="w-full h-full object-cover grayscale hover:grayscale-0 transition-all duration-700">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-6xl" style="background:#1f1f27">
                            👨‍💻
                        </div>
                    @endif
                </div>
            </div>
            
        </div>

        <div class="md:col-span-7 flex flex-col gap-6">
            <div>
                @if($profile)
                    <h2 class="text-primary text-sm font-bold uppercase tracking-widest mb-2">{{ $profile->title }}</h2>
                    <h1 class="text-4xl md:text-5xl font-extrabold leading-tight">{{ $profile->name }}</h1>
                @endif
            </div>
            @if($profile)
                <p class="text-gray-400 max-w-2xl leading-relaxed">{{ $profile->bio }}</p>
            @endif

            {{-- Skills Tags --}}
            <div class="flex flex-wrap gap-2">
                @foreach($skills->take(4) as $skill)
                    <span class="font-mono text-sm px-3 py-1.5 rounded-lg border border-white/5 text-primary" style="background:#34343d">
                        {{ $skill->name }}
                    </span>
                @endforeach
            </div>

            {{-- Botones --}}
            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ route('cv.download') }}"
                   class="px-8 h-12 bg-primary text-gray-900 font-bold rounded-xl flex items-center gap-2 hover:opacity-90 transition-opacity">
                    <span class="material-symbols-outlined">download</span>
                    Descargar CV
                </a>
                @if($profile && $profile->github)
                    <a href="{{ $profile->github }}" target="_blank"
                       class="px-6 h-12 border border-primary/30 text-primary font-bold rounded-xl flex items-center gap-2 hover:bg-primary/5 transition-colors">
                        <span class="material-symbols-outlined">code</span>
                        GitHub
                    </a>
                @endif
                @if($profile && $profile->linkedin)
                    <a href="{{ $profile->linkedin }}" target="_blank"
                       class="w-12 h-12 flex items-center justify-center border border-white/10 rounded-xl hover:bg-white/5 transition-colors">
                        <span class="material-symbols-outlined text-gray-400">share</span>
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- EXPERIENCIA --}}
    @if($experiences->count())
    <section id="experience" class="mb-16">
        <h2 class="text-2xl font-bold mb-8 flex items-center gap-3">
            <span class="material-symbols-outlined text-primary">work</span>
            Experiencia
        </h2>
        <div class="relative pl-8">
            <div class="absolute left-0 top-2 bottom-0 w-0.5" style="background:linear-gradient(to bottom, transparent, #c0c1ff 15%, #c0c1ff 85%, transparent)"></div>
            @foreach($experiences as $exp)
            <div class="relative mb-10">
                <div class="absolute -left-[37px] top-1.5 w-4 h-4 rounded-full border-4 border-gray-900" style="background:{{ $loop->first ? '#8083ff' : '#464554' }}; box-shadow: {{ $loop->first ? '0 0 15px rgba(192,193,255,0.4)' : 'none' }}"></div>
                <div class="glass-card p-6 rounded-xl hover:translate-x-1 transition-transform duration-300">
                    <div class="flex flex-wrap justify-between items-start gap-2 mb-3">
                        <div>
                            <h3 class="font-bold text-lg">{{ $exp->position }}</h3>
                            <p class="text-primary font-bold">{{ $exp->company }}@if($exp->location) • {{ $exp->location }}@endif</p>
                        </div>
                        <span class="text-xs font-mono px-3 py-1 rounded-full text-gray-400" style="background:#292932">
                            {{ $exp->start_date }} — {{ $exp->end_date ?? 'Presente' }}
                        </span>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed">{{ $exp->description }}</p>
                    @if($exp->technologies)
                        <div class="flex flex-wrap gap-2 mt-4">
                            @foreach($exp->technologies as $tech)
                                <span class="text-xs font-mono px-2 py-1 rounded text-primary border border-primary/20" style="background:rgba(192,193,255,0.08)">{{ $tech }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- SKILLS --}}
    @if($skills->count())
    <section id="skills" class="mb-16">
        <h2 class="text-2xl font-bold mb-8 flex items-center gap-3">
            <span class="material-symbols-outlined text-secondary">code</span>
            Habilidades
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @php $grouped = $skills->groupBy('category'); @endphp
            @foreach($grouped as $category => $categorySkills)
            <div class="bento-card p-6 rounded-xl">
                <h3 class="font-bold text-sm uppercase tracking-widest text-secondary mb-5">{{ $category }}</h3>
                <div class="space-y-4">
                    @foreach($categorySkills as $skill)
                    <div>
                        <div class="flex justify-between mb-1.5">
                            <span class="text-sm font-bold uppercase tracking-wider">{{ $skill->name }}</span>
                            <span class="text-primary font-mono text-sm">{{ $skill->percentage }}%</span>
                        </div>
                        <div class="h-1.5 w-full rounded-full" style="background:#34343d">
                            <div class="h-1.5 rounded-full" style="width:{{ $skill->percentage }}%; background:#c0c1ff; box-shadow: 0 0 8px #c0c1ff"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- PROYECTOS --}}
    @if($projects->count())
    <section id="projects" class="mb-16">
        <h2 class="text-2xl font-bold mb-8 flex items-center gap-3">
            <span class="material-symbols-outlined text-tertiary">folder_special</span>
            Proyectos
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($projects as $project)
            <article class="glass-card rounded-xl overflow-hidden flex flex-col group hover:shadow-[0_0_20px_rgba(192,193,255,0.15)] transition-all duration-300">
                <div class="relative h-48 overflow-hidden" style="background:#292932">
                    @if($project->image)
                        <img src="{{ Storage::url($project->image) }}"
                             alt="{{ $project->name }}"
                             class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500 scale-105 group-hover:scale-100">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-4xl">🚀</div>
                    @endif
                    <div class="absolute inset-0" style="background:linear-gradient(to top, #13131b, transparent)"></div>
                    @if($project->tags)
                        <div class="absolute bottom-4 left-4 flex gap-2 flex-wrap">
                            @foreach(array_slice($project->tags, 0, 2) as $tag)
                                <span class="font-mono text-xs px-2 py-1 rounded border border-white/10 text-secondary" style="background:rgba(19,19,27,0.8)">{{ $tag }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div class="p-6 flex flex-col flex-1">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="font-bold text-lg">{{ $project->name }}</h3>
                        <div class="flex items-center gap-3 text-gray-500 text-sm">
                            @if($project->stars)
                                <span class="flex items-center gap-1">
                                    <span class="material-symbols-outlined text-base" style="font-variation-settings:'FILL' 1">star</span>
                                    {{ $project->stars }}
                                </span>
                            @endif
                            @if($project->forks)
                                <span class="flex items-center gap-1">
                                    <span class="material-symbols-outlined text-base">fork_right</span>
                                    {{ $project->forks }}
                                </span>
                            @endif
                        </div>
                    </div>
                    <p class="text-gray-400 text-sm mb-6 flex-1 leading-relaxed">{{ $project->description }}</p>
                    <div class="flex gap-3 mt-auto">
                        @if($project->url_demo)
                            <a href="{{ $project->url_demo }}" target="_blank"
                               class="flex-1 py-2 text-center rounded-lg bg-primary text-gray-900 font-bold text-sm hover:opacity-90 transition-opacity">
                                Live Demo
                            </a>
                        @endif
                        @if($project->url_code)
                            <a href="{{ $project->url_code }}" target="_blank"
                               class="flex-1 py-2 text-center rounded-lg border border-primary/30 text-primary font-bold text-sm hover:bg-primary/5 transition-colors">
                                Ver Código
                            </a>
                        @endif
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </section>
    @endif

    {{-- CERTIFICACIONES --}}
    @if($certifications->count())
    <section id="certifications" class="mb-16">
        <h2 class="text-2xl font-bold mb-8 flex items-center gap-3">
            <span class="material-symbols-outlined text-primary">verified</span>
            Certificaciones
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($certifications as $cert)
            <div class="glass-card p-5 rounded-xl group cursor-pointer hover:border-primary/50 transition-colors border border-transparent">
                @if($cert->image)
                    <div class="mb-4 overflow-hidden rounded-lg h-32">
                        <img src="{{ Storage::url($cert->image) }}"
                             alt="{{ $cert->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                @else
                    <div class="mb-4 h-32 rounded-lg flex items-center justify-center text-4xl" style="background:#292932">🏆</div>
                @endif
                <h4 class="font-bold group-hover:text-primary transition-colors">{{ $cert->name }}</h4>
                <p class="text-xs text-gray-500 font-mono mt-1">{{ $cert->issuer }} • {{ $cert->year }}</p>
                @if($cert->verify_url)
                    <a href="{{ $cert->verify_url }}" target="_blank"
                       class="inline-flex items-center gap-1 text-primary text-sm mt-3 hover:underline">
                        Verificar <span class="material-symbols-outlined text-sm">open_in_new</span>
                    </a>
                @endif
            </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- EDUCACIÓN --}}
    @if($educations->count())
    <section id="education" class="mb-16">
        <h2 class="text-2xl font-bold mb-8 flex items-center gap-3">
            <span class="material-symbols-outlined text-secondary">school</span>
            Educación
        </h2>
        <div class="space-y-4">
            @foreach($educations as $edu)
            <div class="glass-card p-6 rounded-xl border-l-4 border-primary">
                <div class="flex flex-wrap justify-between items-start gap-2">
                    <div>
                        <h3 class="font-bold text-lg">{{ $edu->degree }}</h3>
                        <p class="text-primary">{{ $edu->institution }}</p>
                        @if($edu->description)
                            <p class="text-gray-400 text-sm mt-2">{{ $edu->description }}</p>
                        @endif
                    </div>
                    <span class="text-xs font-mono px-3 py-1 rounded-full text-gray-400" style="background:#292932">
                        {{ $edu->start_date }} — {{ $edu->end_date ?? 'Presente' }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif
{{-- CONTACTO Y REDES --}}
<section id="contact" class="mb-16 mx-auto">
    <h2 class="text-2xl font-bold mb-8 flex items-center gap-3">
        <span class="material-symbols-outlined text-primary">mail</span>
        Contacto
    </h2>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        {{-- Formulario --}}
        <div class="glass-card p-8 rounded-xl">
            <h3 class="font-bold text-lg mb-6">Envíame un mensaje</h3>

            @if(session('contact_success'))
                <div class="mb-6 px-4 py-3 rounded-lg text-sm font-medium"
                     style="background:rgba(78,222,163,0.1); color:#4edea3; border:1px solid rgba(78,222,163,0.2)">
                    ✅ {{ session('contact_success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('contact.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm text-gray-400 mb-1">Nombre</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="w-full rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50"
                           style="background:#292932; border:1px solid rgba(255,255,255,0.08); color:#e4e1ed"
                           placeholder="Tu nombre">
                    @error('name')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm text-gray-400 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="w-full rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50"
                           style="background:#292932; border:1px solid rgba(255,255,255,0.08); color:#e4e1ed"
                           placeholder="tu@email.com">
                    @error('email')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm text-gray-400 mb-1">Asunto</label>
                    <input type="text" name="subject" value="{{ old('subject') }}"
                           class="w-full rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50"
                           style="background:#292932; border:1px solid rgba(255,255,255,0.08); color:#e4e1ed"
                           placeholder="¿En qué puedo ayudarte?">
                </div>

                <div>
                    <label class="block text-sm text-gray-400 mb-1">Mensaje</label>
                    <textarea name="message" rows="5"
                              class="w-full rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50 resize-none"
                              style="background:#292932; border:1px solid rgba(255,255,255,0.08); color:#e4e1ed"
                              placeholder="Cuéntame sobre tu proyecto...">{{ old('message') }}</textarea>
                    @error('message')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full py-3 rounded-lg font-bold text-sm transition-opacity hover:opacity-90"
                        style="background:#c0c1ff; color:#1000a9">
                    Enviar mensaje →
                </button>
            </form>
        </div>

        {{-- Redes sociales e info --}}
        <div class="flex flex-col gap-6">

            {{-- Info de contacto --}}
            <div class="glass-card p-8 rounded-xl">
                <h3 class="font-bold text-lg mb-6">Información de contacto</h3>
                <div class="space-y-4">
                    @if($profile && $profile->email)
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0"
                             style="background:rgba(192,193,255,0.1)">
                            <span class="material-symbols-outlined text-primary text-base">mail</span>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Email</p>
                            <a href="mailto:{{ $profile->email }}"
                               class="text-sm text-gray-300 hover:text-primary transition-colors">
                                {{ $profile->email }}
                            </a>
                        </div>
                    </div>
                    @endif

                    @if($profile && $profile->whatsapp)
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0"
                             style="background:rgba(78,222,163,0.1)">
                            <span class="material-symbols-outlined text-secondary text-base">chat</span>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">WhatsApp</p>
                            <a href="https://wa.me/{{ $profile->whatsapp }}" target="_blank"
                               class="text-sm text-gray-300 hover:text-secondary transition-colors">
                                +{{ $profile->whatsapp }}
                            </a>
                        </div>
                    </div>
                    @endif

                    @if($profile && $profile->github)
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0"
                             style="background:rgba(192,193,255,0.1)">
                            <span class="material-symbols-outlined text-primary text-base">code</span>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">GitHub</p>
                            <a href="{{ $profile->github }}" target="_blank"
                               class="text-sm text-gray-300 hover:text-primary transition-colors">
                                {{ $profile->github }}
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Redes sociales --}}
            <div class="glass-card p-8 rounded-xl">
                <h3 class="font-bold text-lg mb-6">Redes sociales</h3>
                <div class="flex flex-col gap-3">

                    @if($profile && $profile->facebook)
                    <a href="{{ $profile->facebook }}" target="_blank"
                       class="flex items-center gap-4 p-3 rounded-lg transition-colors group"
                       style="background:#292932">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0"
                             style="background:#1877f2">
                            <svg class="w-5 h-5 text-white fill-current" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold group-hover:text-primary transition-colors">Facebook</p>
                            <p class="text-xs text-gray-500">{{ $profile->facebook }}</p>
                        </div>
                        <span class="material-symbols-outlined text-gray-600 ml-auto text-base">open_in_new</span>
                    </a>
                    @endif

                    @if($profile && $profile->instagram)
                    <a href="{{ $profile->instagram }}" target="_blank"
                       class="flex items-center gap-4 p-3 rounded-lg transition-colors group"
                       style="background:#292932">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0"
                             style="background:linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888)">
                            <svg class="w-5 h-5 text-white fill-current" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold group-hover:text-primary transition-colors">Instagram</p>
                            <p class="text-xs text-gray-500">{{ $profile->instagram }}</p>
                        </div>
                        <span class="material-symbols-outlined text-gray-600 ml-auto text-base">open_in_new</span>
                    </a>
                    @endif

                    @if($profile && $profile->whatsapp)
                    <a href="https://wa.me/{{ $profile->whatsapp }}" target="_blank"
                       class="flex items-center gap-4 p-3 rounded-lg transition-colors group"
                       style="background:#292932">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0"
                             style="background:#25d366">
                            <svg class="w-5 h-5 text-white fill-current" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold group-hover:text-secondary transition-colors">WhatsApp</p>
                            <p class="text-xs text-gray-500">+{{ $profile->whatsapp }}</p>
                        </div>
                        <span class="material-symbols-outlined text-gray-600 ml-auto text-base">open_in_new</span>
                    </a>
                    @endif

                </div>
            </div>

        </div>
    </div>
</section>
</main>


{{-- Footer --}}
<footer class="border-t border-white/5 py-8 px-6 md:px-12" style="background:#0d0d15">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">terminal</span>
            <span class="font-bold text-primary">{{ $profile->name ?? 'Portfolio' }}</span>
        </div>
        <p class="text-gray-500 text-sm">© {{ date('Y') }} — Todos los derechos reservados.</p>
        <div class="flex gap-6">
            @if($profile && $profile->github)
                <a href="{{ $profile->github }}" target="_blank" class="text-gray-500 hover:text-primary transition-colors text-sm">GitHub</a>
            @endif
            @if($profile && $profile->linkedin)
                <a href="{{ $profile->linkedin }}" target="_blank" class="text-gray-500 hover:text-primary transition-colors text-sm">LinkedIn</a>
            @endif
            @if($profile && $profile->email)
                <a href="mailto:{{ $profile->email }}" class="text-gray-500 hover:text-primary transition-colors text-sm">Email</a>
            @endif
        </div>
    </div>
</footer>
<script>
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('nav a[href^="#"]');

    function highlightNav() {
        let current = '';

        sections.forEach(section => {
            const sectionTop    = section.offsetTop - 80;
            const sectionHeight = section.offsetHeight;

            if (window.scrollY >= sectionTop && window.scrollY < sectionTop + sectionHeight) {
                current = section.getAttribute('id');
            }
        });

        navLinks.forEach(link => {
            link.classList.remove('text-primary');
            link.classList.add('text-gray-400');

            if (link.getAttribute('href') === '#' + current) {
                link.classList.remove('text-gray-400');
                link.classList.add('text-primary');
            }
        });
    }

    window.addEventListener('scroll', highlightNav);
    highlightNav(); // ejecutar al cargar
</script>
    {{-- Botón flotante WhatsApp --}}
    @if($profile && $profile->whatsapp)
    <a href="https://wa.me/{{ $profile->whatsapp }}" target="_blank"
    class="fixed bottom-8 right-8 w-14 h-14 rounded-full flex items-center justify-center shadow-lg z-50 hover:scale-110 transition-transform"
    style="background:#25d366"
    title="Escríbeme por WhatsApp">
        <svg class="w-7 h-7 text-white fill-current" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
    </a>
    @endif
</body>
</html>