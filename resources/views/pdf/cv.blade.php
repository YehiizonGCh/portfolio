<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        @page {
                margin-top: 40px;
                margin-bottom: 40px;
                margin-left: 0;
                margin-right: 0;
            }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10.5px;
            color: #1a1a1a;
            background: #fff;
        }

        /* HEADER */
        .header {
            background: #1a1a1a;
            color: #fff;
            padding: 28px 36px;
            margin-bottom: 0;
        }
        .header-inner {
            width: 100%;
        }
        .header-photo {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 4px;
            border: 2px solid #fff;
            float: left;
            margin-right: 20px;
        }
        .header-info {
            overflow: hidden;
        }
        .header-name-first {
            font-size: 20px;
            font-weight: normal;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            line-height: 1;
            color: #ccc;
        }
        .header-name-last {
            font-size: 30px;
            font-weight: bold;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            line-height: 1.1;
        }
        .header-title {
            font-size: 9.5px;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: #aaa;
            margin-top: 6px;
            margin-bottom: 12px;
        }
        .header-contacts {
            font-size: 9px;
            color: #ccc;
            line-height: 1.8;
        }
        .header-contacts span {
            margin-right: 16px;
        }
        .clearfix::after {
            content: ""; display: table; clear: both;
        }

        /* BODY */
        .body {
            padding: 24px 36px;
            padding-top: 32px;
        }

        /* SECCIÓN */
        .section {
            margin-bottom: 20px;
        }
        .section-title {
            font-size: 9.5px;
            font-weight: bold;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #1a1a1a;
            border-bottom: 2px solid #1a1a1a;
            padding-bottom: 4px;
            margin-bottom: 12px;
        }

        /* BIO */
        .bio {
            font-size: 10.5px;
            color: #333;
            line-height: 1.7;
        }

        /* GRID DOS COLUMNAS PARA EXPERIENCIA/EDUCACION */
        .two-col {
            width: 100%;
        }
        .two-col td {
            vertical-align: top;
            padding: 0;
        }
        .two-col .col-a { width: 48%; padding-right: 16px; }
        .two-col .col-b { width: 48%; padding-left: 16px; border-left: 1px solid #e5e5e5; }

        /* EXPERIENCIA */
        .exp-item {
            margin-bottom: 14px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f0f0f0;
        }
        .exp-item:last-child { border-bottom: none; margin-bottom: 0; }
        .exp-position { font-weight: bold; font-size: 11px; }
        .exp-company { font-size: 10px; color: #555; margin-top: 1px; }
        .exp-date {
            font-size: 9px; color: #888;
            margin-top: 1px; margin-bottom: 4px;
        }
        .exp-desc { font-size: 10px; color: #444; line-height: 1.6; }
        .exp-tag {
            font-size: 8px; background: #eee;
            padding: 2px 6px; border-radius: 2px; margin-right: 3px;
        }

        /* EDUCACIÓN */
        .edu-item { margin-bottom: 10px; }
        .edu-degree { font-weight: bold; font-size: 10px; }
        .edu-inst { font-size: 9.5px; color: #555; }
        .edu-date { font-size: 9px; color: #888; margin-bottom: 2px; }

        /* SKILLS GRID */
        .skills-table { width: 100%; }
        .skills-table td { vertical-align: top; width: 25%; padding: 0 8px 8px 0; }
        .skill-name { font-size: 9.5px; margin-bottom: 3px; }
        .skill-bar-bg { height: 4px; background: #e0e0e0; border-radius: 2px; }
        .skill-bar-fill { height: 4px; background: #1a1a1a; border-radius: 2px; }
        .skill-pct { font-size: 8.5px; color: #888; margin-top: 1px; }

        /* CERTIFICACIONES */
        .cert-grid { width: 100%; }
        .cert-grid td { vertical-align: top; width: 50%; padding: 0 12px 8px 0; }
        .cert-name { font-weight: bold; font-size: 10px; }
        .cert-issuer { font-size: 9px; color: #666; }

        /* FOOTER */
        .footer {
            margin-top: 20px;
            padding: 12px 36px;
            background: #f4f4f4;
            border-top: 2px solid #1a1a1a;
            font-size: 9px;
            color: #888;
            text-align: center;
            letter-spacing: 0.05em;
        }
    </style>
</head>
<body>

{{-- HEADER --}}
<div class="header clearfix">
    @if($profile->photo)
        <img class="header-photo" src="{{ public_path('storage/' . $profile->photo) }}" alt="">
    @endif
    <div class="header-info">
        @php
            $parts = explode(' ', trim($profile->name), 2);
            $firstName = $parts[0] ?? '';
            $lastName  = $parts[1] ?? '';
        @endphp
        <div class="header-name-first">{{ $firstName }}</div>
        <div class="header-name-last">{{ $lastName }}</div>
        @if($profile->title)
            <div class="header-title">{{ $profile->title }}</div>
        @endif
        <div class="header-contacts">
            @if($profile->email)
                <span>✉ {{ $profile->email }}</span>
            @endif
            @if($profile->whatsapp)
                <span>✆ +{{ $profile->whatsapp }}</span>
            @endif
            @if($profile->github)
                <span>⌥ {{ $profile->github }}</span>
            @endif
            @if($profile->linkedin)
                <span>in {{ $profile->linkedin }}</span>
            @endif
        </div>
    </div>
</div>

<div class="body">

    {{-- PERFIL --}}
    @if($profile->bio)
    <div class="section">
        <div class="section-title">Perfil Profesional</div>
        <div class="bio">{{ $profile->bio }}</div>
    </div>
    @endif

    {{-- EXPERIENCIA Y EDUCACIÓN EN DOS COLUMNAS --}}
    <div class="section">
        <table class="two-col">
            <tr>
                {{-- Experiencia --}}
                <td class="col-a">
                    @if($experiences->count())
                    <div class="section-title">Experiencia</div>
                    @foreach($experiences as $exp)
                    <div class="exp-item">
                        <div class="exp-position">{{ $exp->position }}</div>
                        <div class="exp-company">
                            {{ $exp->company }}@if($exp->location) · {{ $exp->location }}@endif
                        </div>
                        <div class="exp-date">
                            {{ $exp->start_date }} — {{ $exp->end_date ?? 'Presente' }}
                        </div>
                        <div class="exp-desc">{{ $exp->description }}</div>
                        @if($exp->technologies)
                            <div style="margin-top:5px;">
                                @foreach($exp->technologies as $tech)
                                    <span class="exp-tag">{{ $tech }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    @endforeach
                    @endif
                </td>

                {{-- Educación --}}
                <td class="col-b">
                    @if($educations->count())
                    <div class="section-title">Educación</div>
                    @foreach($educations as $edu)
                    <div class="edu-item">
                        <div class="edu-degree">{{ $edu->degree }}</div>
                        <div class="edu-inst">{{ $edu->institution }}</div>
                        <div class="edu-date">
                            {{ $edu->start_date }} — {{ $edu->end_date ?? 'Presente' }}
                        </div>
                        @if($edu->description)
                            <div style="font-size:9px; color:#666;">{{ $edu->description }}</div>
                        @endif
                    </div>
                    @endforeach
                    @endif
                </td>
            </tr>
        </table>
    </div>

    {{-- HABILIDADES --}}
    @if($skills->count())
    <div class="section">
        <div class="section-title">Habilidades</div>
        @php $skillChunks = $skills->chunk(4); @endphp
        @foreach($skillChunks as $chunk)
        <table class="skills-table" style="margin-bottom:4px;">
            <tr>
                @foreach($chunk as $skill)
                <td>
                    <div class="skill-name">{{ $skill->name }}</div>
                    <div class="skill-bar-bg">
                        <div class="skill-bar-fill" style="width:{{ $skill->percentage }}%"></div>
                    </div>
                    <div class="skill-pct">{{ $skill->percentage }}%</div>
                </td>
                @endforeach
                {{-- Rellenar celdas vacías si el chunk no tiene 4 --}}
                @for($i = $chunk->count(); $i < 4; $i++)
                    <td></td>
                @endfor
            </tr>
        </table>
        @endforeach
    </div>
    @endif

    {{-- CERTIFICACIONES --}}
    @if($certifications->count())
    <div class="section">
        <div class="section-title">Certificaciones</div>
        @php $certChunks = $certifications->chunk(2); @endphp
        @foreach($certChunks as $chunk)
        <table class="cert-grid" style="margin-bottom:4px;">
            <tr>
                @foreach($chunk as $cert)
                <td>
                    <div class="cert-name">{{ $cert->name }}</div>
                    <div class="cert-issuer">{{ $cert->issuer }} · {{ $cert->year }}</div>
                </td>
                @endforeach
                @if($chunk->count() < 2)<td></td>@endif
            </tr>
        </table>
        @endforeach
    </div>
    @endif

</div>

{{-- FOOTER --}}
<div class="footer">
    {{ $profile->name }} — {{ $profile->title }} — Generado {{ date('d/m/Y') }}
</div>

</body>
</html>