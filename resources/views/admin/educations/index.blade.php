@extends('admin.layout')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:28px;">
    <div>
        <h1 style="font-size:22px; font-weight:600; color:#0f172a; margin:0 0 4px;">Educación</h1>
        <p style="font-size:13.5px; color:#94a3b8; margin:0;">{{ $educations->count() }} registros</p>
    </div>
    <a href="{{ route('admin.educations.create') }}" class="btn-primary">+ Nueva</a>
</div>

@forelse($educations as $edu)
<div class="admin-card" style="margin-bottom:12px; display:flex; justify-content:space-between; align-items:start; gap:16px;">
    <div style="flex:1;">
        <p style="font-size:14px; font-weight:600; color:#0f172a; margin:0 0 2px;">{{ $edu->degree }}</p>
        <p style="font-size:13px; color:#6366f1; margin:0 0 4px;">{{ $edu->institution }}</p>
        <p style="font-size:12px; color:#94a3b8; margin:0;">{{ $edu->start_date }} → {{ $edu->end_date ?? 'Presente' }}</p>
    </div>
    <div style="display:flex; gap:8px; flex-shrink:0;">
        <a href="{{ route('admin.educations.edit', $edu) }}" class="btn-secondary" style="padding:6px 14px; font-size:12.5px;">Editar</a>
        <form method="POST" action="{{ route('admin.educations.destroy', $edu) }}">
            @csrf @method('DELETE')
            <button onclick="return confirm('¿Eliminar?')" class="btn-danger" style="padding:6px 14px; font-size:12.5px;">Eliminar</button>
        </form>
    </div>
</div>
@empty
    <div class="admin-card" style="text-align:center; color:#94a3b8; padding:48px;">
        <p style="font-size:32px; margin:0 0 8px;">🎓</p>
        <p style="margin:0;">No hay educación registrada aún.</p>
    </div>
@endforelse
@endsection