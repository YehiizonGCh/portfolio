@extends('admin.layout')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:28px;">
    <div>
        <h1 style="font-size:22px; font-weight:600; color:#0f172a; margin:0 0 4px;">Experiencia</h1>
        <p style="font-size:13.5px; color:#94a3b8; margin:0;">{{ $experiences->count() }} registros</p>
    </div>
    <a href="{{ route('admin.experiences.create') }}" class="btn-primary">+ Nueva</a>
</div>

@forelse($experiences as $exp)
<div class="admin-card" style="margin-bottom:12px; display:flex; justify-content:space-between; align-items:start; gap:16px;">
    <div style="flex:1;">
        <p style="font-size:15px; font-weight:600; color:#0f172a; margin:0 0 2px;">{{ $exp->position }}</p>
        <p style="font-size:13px; color:#6366f1; margin:0 0 4px;">{{ $exp->company }}@if($exp->location) · {{ $exp->location }}@endif</p>
        <p style="font-size:12px; color:#94a3b8; margin:0;">{{ $exp->start_date }} → {{ $exp->end_date ?? 'Presente' }}</p>
    </div>
    <div style="display:flex; gap:8px; flex-shrink:0;">
        <a href="{{ route('admin.experiences.edit', $exp) }}" class="btn-secondary" style="padding:6px 14px; font-size:12.5px;">Editar</a>
        <form method="POST" action="{{ route('admin.experiences.destroy', $exp) }}">
            @csrf @method('DELETE')
            <button onclick="return confirm('¿Eliminar?')" class="btn-danger" style="padding:6px 14px; font-size:12.5px;">Eliminar</button>
        </form>
    </div>
</div>
@empty
    <div class="admin-card" style="text-align:center; color:#94a3b8; padding:48px;">
        <p style="font-size:32px; margin:0 0 8px;">💼</p>
        <p style="margin:0;">No hay experiencias aún.</p>
    </div>
@endforelse
@endsection