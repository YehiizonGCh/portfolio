@extends('admin.layout')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:28px;">
    <div>
        <h1 style="font-size:22px; font-weight:600; color:#0f172a; margin:0 0 4px;">Certificaciones</h1>
        <p style="font-size:13.5px; color:#94a3b8; margin:0;">{{ $certifications->count() }} registros</p>
    </div>
    <a href="{{ route('admin.certifications.create') }}" class="btn-primary">+ Nueva</a>
</div>

@forelse($certifications as $cert)
<div class="admin-card" style="margin-bottom:12px; display:flex; align-items:center; gap:16px;">
    @if($cert->image)
        <img src="{{ Storage::url($cert->image) }}"
             style="width:56px; height:56px; object-fit:cover; border-radius:8px; flex-shrink:0;">
    @else
        <div style="width:56px; height:56px; background:#f1f5f9; border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:24px; flex-shrink:0;">🏆</div>
    @endif
    <div style="flex:1;">
        <p style="font-size:14px; font-weight:600; color:#0f172a; margin:0 0 2px;">{{ $cert->name }}</p>
        <p style="font-size:12.5px; color:#94a3b8; margin:0;">{{ $cert->issuer }} · {{ $cert->year }}</p>
    </div>
    <div style="display:flex; gap:8px; flex-shrink:0;">
        <a href="{{ route('admin.certifications.edit', $cert) }}" class="btn-secondary" style="padding:6px 14px; font-size:12.5px;">Editar</a>
        <form method="POST" action="{{ route('admin.certifications.destroy', $cert) }}">
            @csrf @method('DELETE')
            <button onclick="return confirm('¿Eliminar?')" class="btn-danger" style="padding:6px 14px; font-size:12.5px;">Eliminar</button>
        </form>
    </div>
</div>
@empty
    <div class="admin-card" style="text-align:center; color:#94a3b8; padding:48px;">
        <p style="font-size:32px; margin:0 0 8px;">🏆</p>
        <p style="margin:0;">No hay certificaciones aún.</p>
    </div>
@endforelse
@endsection