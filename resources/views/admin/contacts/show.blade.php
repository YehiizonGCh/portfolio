@extends('admin.layout')

@section('content')
<div style="max-width:640px;">
    <div style="margin-bottom:28px; display:flex; align-items:center; gap:16px;">
        <a href="{{ route('admin.contacts.index') }}" style="color:#94a3b8; text-decoration:none; font-size:13px;">← Volver</a>
        <h1 style="font-size:22px; font-weight:600; color:#0f172a; margin:0;">Mensaje de {{ $contact->name }}</h1>
    </div>

    <div class="admin-card" style="display:flex; flex-direction:column; gap:20px;">

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div>
                <p style="font-size:11px; font-weight:600; color:#94a3b8; text-transform:uppercase; letter-spacing:0.08em; margin:0 0 4px;">Nombre</p>
                <p style="font-size:14px; color:#0f172a; margin:0; font-weight:500;">{{ $contact->name }}</p>
            </div>
            <div>
                <p style="font-size:11px; font-weight:600; color:#94a3b8; text-transform:uppercase; letter-spacing:0.08em; margin:0 0 4px;">Email</p>
                <a href="mailto:{{ $contact->email }}"
                   style="font-size:14px; color:#6366f1; text-decoration:none;">{{ $contact->email }}</a>
            </div>
        </div>

        @if($contact->subject)
        <div>
            <p style="font-size:11px; font-weight:600; color:#94a3b8; text-transform:uppercase; letter-spacing:0.08em; margin:0 0 4px;">Asunto</p>
            <p style="font-size:14px; color:#0f172a; margin:0;">{{ $contact->subject }}</p>
        </div>
        @endif

        <div>
            <p style="font-size:11px; font-weight:600; color:#94a3b8; text-transform:uppercase; letter-spacing:0.08em; margin:0 0 8px;">Mensaje</p>
            <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:16px;">
                <p style="font-size:14px; color:#374151; line-height:1.7; margin:0; white-space:pre-line;">{{ $contact->message }}</p>
            </div>
        </div>

        <div>
            <p style="font-size:11px; font-weight:600; color:#94a3b8; text-transform:uppercase; letter-spacing:0.08em; margin:0 0 4px;">Recibido</p>
            <p style="font-size:13px; color:#94a3b8; margin:0;">{{ $contact->created_at->format('d/m/Y H:i') }}</p>
        </div>

        <div style="display:flex; gap:10px; padding-top:8px; border-top:1px solid #f1f5f9;">
            <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->subject }}"
               class="btn-primary">
                ✉️ Responder por Gmail
            </a>
            <form method="POST" action="{{ route('admin.contacts.destroy', $contact) }}">
                @csrf @method('DELETE')
                <button onclick="return confirm('¿Eliminar mensaje?')" class="btn-danger">Eliminar</button>
            </form>
        </div>

    </div>
</div>
@endsection