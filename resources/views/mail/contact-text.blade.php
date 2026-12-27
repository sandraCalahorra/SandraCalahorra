{{-- Correo en texto plano: se imprime sin escapar porque no se interpreta como HTML. --}}
Nombre: {!! $contact->name !!}
Correo: {!! $contact->email !!}

{!! $contact->message !!}
