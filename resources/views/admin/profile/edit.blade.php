@extends('admin.layout')

@section('content')
<div style="max-width:640px;">

    <div style="margin-bottom:28px;">
        <h1 style="font-size:22px; font-weight:600; color:#0f172a; margin:0 0 4px;">Perfil</h1>
        <p style="font-size:13.5px; color:#94a3b8; margin:0;">Tu información personal y de contacto.</p>
    </div>

    <form method="POST" action="{{ route('admin.profile.update', $profile) }}"
          enctype="multipart/form-data" class="admin-card" style="display:flex; flex-direction:column; gap:20px;">
        @csrf
        @method('PUT')

        <div>
            <label>Nombre</label>
            <input type="text" name="name" value="{{ old('name', $profile->name) }}" placeholder="Tu nombre completo">
            @error('name') <p style="color:#ef4444; font-size:12px; margin-top:4px;">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Cargo / Título</label>
            <input type="text" name="title" value="{{ old('title', $profile->title) }}" placeholder="Full Stack Developer">
            @error('title') <p style="color:#ef4444; font-size:12px; margin-top:4px;">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Bio</label>
            <textarea name="bio" rows="4" placeholder="Cuéntanos sobre ti...">{{ old('bio', $profile->bio) }}</textarea>
            @error('bio') <p style="color:#ef4444; font-size:12px; margin-top:4px;">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $profile->email) }}" placeholder="tu@email.com">
            @error('email') <p style="color:#ef4444; font-size:12px; margin-top:4px;">{{ $message }}</p> @enderror
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div>
                <label>GitHub URL</label>
                <input type="url" name="github" value="{{ old('github', $profile->github) }}" placeholder="https://github.com/...">
            </div>
            <div>
                <label>LinkedIn URL</label>
                <input type="url" name="linkedin" value="{{ old('linkedin', $profile->linkedin) }}" placeholder="https://linkedin.com/in/...">
            </div>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div>
                <label>Facebook URL</label>
                <input type="url" name="facebook" value="{{ old('facebook', $profile->facebook) }}" placeholder="https://facebook.com/...">
            </div>
            <div>
                <label>Instagram URL</label>
                <input type="url" name="instagram" value="{{ old('instagram', $profile->instagram) }}" placeholder="https://instagram.com/...">
            </div>
        </div>

        <div>
            <label>WhatsApp <span style="color:#94a3b8; font-weight:400;">(con código de país, sin + ni espacios)</span></label>
            <input type="text" name="whatsapp" value="{{ old('whatsapp', $profile->whatsapp) }}" placeholder="51987654321">
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div>
                <label>Foto de perfil</label>
                @if($profile->photo)
                    <img src="{{ Storage::url($profile->photo) }}"
                         style="width:56px; height:56px; border-radius:50%; object-fit:cover; margin-bottom:8px; border:2px solid #e2e8f0;">
                @endif
                <input type="file" name="photo" accept="image/*">
            </div>
            <div>
                <label>CV (PDF)</label>
                @if($profile->cv)
                    <a href="{{ Storage::url($profile->cv) }}" target="_blank"
                       style="display:inline-flex; align-items:center; gap:4px; font-size:12px; color:#6366f1; margin-bottom:8px; text-decoration:none;">
                        📄 Ver CV actual
                    </a><br>
                @endif
                <input type="file" name="cv" accept=".pdf">
            </div>
        </div>

        <div style="display:flex; gap:10px; padding-top:8px; border-top:1px solid #f1f5f9;">
            <button type="submit" class="btn-primary">Guardar cambios</button>
        </div>

    </form>
</div>
@endsection