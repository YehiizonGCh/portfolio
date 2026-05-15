@extends('admin.layout')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:28px;">
    <div>
        <h1 style="font-size:22px; font-weight:600; color:#0f172a; margin:0 0 4px;">Habilidades</h1>
        <p style="font-size:13.5px; color:#94a3b8; margin:0;">{{ $skills->count() }} registros</p>
    </div>
    <a href="{{ route('admin.skills.create') }}" class="btn-primary">+ Nueva</a>
</div>

@php $currentCategory = null; @endphp

@forelse($skills as $skill)
    @if($currentCategory !== $skill->category)
        @if($currentCategory !== null) </div> @endif
        <p style="font-size:11px; font-weight:600; color:#94a3b8; text-transform:uppercase; letter-spacing:0.08em; margin:20px 0 8px;">{{ $skill->category }}</p>
        <div style="display:flex; flex-direction:column; gap:8px;">
        @php $currentCategory = $skill->category; @endphp
    @endif

    <div class="admin-card" style="padding:16px 20px; display:flex; align-items:center; gap:16px;">
        <div style="flex:1;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                <p style="font-size:14px; font-weight:500; color:#0f172a; margin:0;">{{ $skill->name }}</p>
                <p style="font-size:13px; color:#6366f1; font-weight:600; margin:0;">{{ $skill->percentage }}%</p>
            </div>
            <div style="height:5px; background:#f1f5f9; border-radius:99px; overflow:hidden;">
                <div style="height:5px; background:#6366f1; border-radius:99px; width:{{ $skill->percentage }}%;"></div>
            </div>
        </div>
        <div style="display:flex; gap:8px; flex-shrink:0;">
            <a href="{{ route('admin.skills.edit', $skill) }}" class="btn-secondary" style="padding:6px 14px; font-size:12.5px;">Editar</a>
            <form method="POST" action="{{ route('admin.skills.destroy', $skill) }}">
                @csrf @method('DELETE')
                <button onclick="return confirm('¿Eliminar?')" class="btn-danger" style="padding:6px 14px; font-size:12.5px;">Eliminar</button>
            </form>
        </div>
    </div>
@empty
    <div class="admin-card" style="text-align:center; color:#94a3b8; padding:48px;">
        <p style="font-size:32px; margin:0 0 8px;">⚙️</p>
        <p style="margin:0;">No hay habilidades aún.</p>
    </div>
@endforelse
@if($skills->count()) </div> @endif
@endsection