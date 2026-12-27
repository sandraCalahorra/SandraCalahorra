{{-- Tablas y estilos en línea: es lo que entienden Gmail, Outlook y el resto de programas de correo. --}}
@php
    $serif = "Georgia, 'Times New Roman', serif";
    $sans = "'Segoe UI', Helvetica, Arial, sans-serif";
    $mono = "Consolas, Menlo, monospace";
    $reply = 'mailto:'.str_replace('%40', '@', rawurlencode($contact->email)).'?subject='.rawurlencode('Re: tu mensaje en mi portfolio');
@endphp
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nuevo mensaje del portfolio</title>
</head>
<body style="margin:0;padding:0;background-color:#f8f7f3;">
    <div style="display:none;max-height:0;overflow:hidden;">{{ Str::limit(Str::squish($contact->message), 110) }}</div>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f8f7f3;">
        <tr>
            <td align="center" style="padding:32px 14px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background-color:#ffffff;border:1px solid #dedbe2;border-radius:22px;border-collapse:separate;overflow:hidden;">
                    <tr>
                        <td style="padding:30px 32px;background-color:#1c1824;border-radius:21px 21px 0 0;">
                            <table role="presentation" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td width="40" height="40" align="center" valign="middle" style="width:40px;height:40px;border-radius:20px;background-color:#e7dcf7;font:bold 14px {{ $sans }};color:#1b1721;">SC</td>
                                    <td style="padding-left:12px;font:11px {{ $mono }};letter-spacing:2px;color:#d6b9f2;">PORTFOLIO</td>
                                </tr>
                            </table>
                            <h1 style="margin:22px 0 0;font:bold 30px/1.15 {{ $serif }};color:#f6f1ec;">Tienes un mensaje <em style="color:#e6a6cf;">nuevo</em></h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 32px 0;">
                            <p style="margin:0 0 6px;font:11px {{ $mono }};letter-spacing:2px;color:#6d6675;">DE</p>
                            <p style="margin:0;font:21px/1.3 {{ $serif }};color:#1b1721;word-break:break-word;">{{ $contact->name }}</p>
                            <p style="margin:3px 0 0;font:14px/1.5 {{ $sans }};word-break:break-all;"><a href="{{ $reply }}" style="color:#7354a2;">{{ $contact->email }}</a></p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px 32px 0;">
                            <p style="margin:0 0 8px;font:11px {{ $mono }};letter-spacing:2px;color:#6d6675;">MENSAJE</p>
                            <div style="padding:18px 20px;background-color:#f4f0f9;border-radius:14px;font:16px/1.6 {{ $sans }};color:#1b1721;word-break:break-word;">{!! nl2br(e($contact->message)) !!}</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:26px 32px 32px;">
                            <table role="presentation" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="background-color:#1b1721;border-radius:100px;">
                                        <a href="{{ $reply }}" style="display:inline-block;padding:12px 24px;font:bold 14px {{ $sans }};color:#f8f7f3;text-decoration:none;">Responder &rarr;</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
                <p style="margin:18px 0 0;font:12px/1.5 {{ $sans }};color:#6d6675;">Enviado desde el formulario de contacto de tu portfolio.</p>
            </td>
        </tr>
    </table>
</body>
</html>
