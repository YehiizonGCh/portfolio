@extends('admin.layout')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:28px;">
    <div>
        <h1 style="font-size:22px; font-weight:600; color:#0f172a; margin:0 0 4px;">Proyectos</h1>
        <p style="font-size:13.5px; color:#94a3b8; margin:0;">{{ $projects->count() }} registros</p>
    </div>
    <a href="{{ route('admin.projects.create') }}" class="btn-primary">+ Nuevo</a>
</div>

@forelse($projects as $project)
<div class="admin-card" style="margin-bottom:12px; display:flex; gap:16px; align-items:center;">
    @if($project->image)
        <img src="{{ Storage::url($project->image) }}"
             style="width:72px; height:48px; object-fit:cover; border-radius:8px; flex-shrink:0;">
    @else
        <div style="width:72px; height:48px; background:#f1f5f9; border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">🚀</div>
    @endif
    <div style="flex:1; min-width:0;">
        <p style="font-size:14px; font-weight:600; color:#0f172a; margin:0 0 2px;">{{ $project->name }}</p>
        <p style="font-size:12.5px; color:#94a3b8; margin:0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $project->description }}</p>
        @if($project->tags)
            <div style="display:flex; gap:4px; margin-top:6px; flex-wrap:wrap;">
                @foreach($project->tags as $tag)
                    <span style="font-size:11px; padding:2px 8px; background:#ede9fe; color:#6366f1; border-radius:99px;">{{ $tag }}</span>
                @endforeach
            </div>
        @endif
    </div>
    <div style="display:flex; gap:8px; flex-shrink:0;">
        <a href="{{ route('admin.projects.edit', $project) }}" class="btn-secondary" style="padding:6px 14px; font-size:12.5px;">Editar</a>
        <form method="POST" action="{{ route('admin.projects.destroy', $project) }}">
            @csrf @method('DELETE')
            <button onclick="return confirm('¿Eliminar?')" class="btn-danger" style="padding:6px 14px; font-size:12.5px;">Eliminar</button>
        </form>
    </div>
</div>
@empty
    <div class="admin-card" style="text-align:center; color:#94a3b8; padding:48px;">
        <p style="font-size:32px; margin:0 0 8px;">🚀</p>
        <p style="margin:0;">No hay proyectos aún.</p>
    </div>
@endforelse
@endsection