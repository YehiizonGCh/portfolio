@extends('admin.layout')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:28px;">
    <div>
        <h1 style="font-size:22px; font-weight:600; color:#0f172a; margin:0 0 4px;">Mensajes</h1>
        <p style="font-size:13.5px; color:#94a3b8; margin:0;">{{ $contacts->count() }} mensajes recibidos</p>
    </div>
</div>

@forelse($contacts as $contact)
<div class="admin-card" style="margin-bottom:12px; display:flex; justify-content:space-between; align-items:start; gap:16px; {{ !$contact->read ? 'border-left:3px solid #6366f1;' : '' }}">
    <div style="flex:1;">
        <div style="display:flex; align-items:center; gap:8px; margin-bottom:4px;">
            <p style="font-size:14px; font-weight:600; color:#0f172a; margin:0;">{{ $contact->name }}</p>
            @if(!$contact->read)
                <span class="badge-new">Nuevo</span>
            @endif
        </div>
        <p style="font-size:12.5px; color:#6366f1; margin:0 0 4px;">{{ $contact->email }}</p>
        @if($contact->subject)
            <p style="font-size:13px; color:#475569; margin:0 0 4px; font-weight:500;">{{ $contact->subject }}</p>
        @endif
        <p style="font-size:12.5px; color:#94a3b8; margin:0; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; max-width:480px;">{{ $contact->message }}</p>
        <p style="font-size:11px; color:#cbd5e1; margin-top:6px;">{{ $contact->created_at->diffForHumans() }}</p>
    </div>
    <div style="display:flex; gap:8px; flex-shrink:0;">
        <a href="{{ route('admin.contacts.show', $contact) }}" class="btn-primary" style="padding:6px 14px; font-size:12.5px;">Ver</a>
        <form method="POST" action="{{ route('admin.contacts.destroy', $contact) }}">
            @csrf @method('DELETE')
            <button onclick="return confirm('¿Eliminar mensaje?')" class="btn-danger" style="padding:6px 14px; font-size:12.5px;">Eliminar</button>
        </form>
    </div>
</div>
@empty
    <div class="admin-card" style="text-align:center; color:#94a3b8; padding:48px;">
        <p style="font-size:32px; margin:0 0 8px;">📬</p>
        <p style="margin:0;">No hay mensajes aún.</p>
    </div>
@endforelse
@endsection