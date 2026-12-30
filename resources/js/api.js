async function send(url, options = {}) {
    const response = await fetch(url, {
        ...options,
        headers: { Accept: 'application/json', ...options.headers },
    });
    const data = await response.json();

    if (!response.ok) {
        throw Object.assign(new Error(data.message), { status: response.status, errors: data.errors });
    }

    return data;
}

export const request = (path, options) => send('/api/' + path, options);

const adminErrors = {
    413: 'El archivo pesa demasiado para el servidor.',
    419: 'La sesión ha caducado. Recarga la página.',
    429: 'Demasiados intentos. Espera un minuto.',
    500: 'El servidor ha fallado. No se ha guardado.',
};

// Peticiones del panel: usan la sesión y el token CSRF que Laravel deja en una cookie.
export async function adminRequest(path, { body, ...options } = {}) {
    const token = document.cookie.match(/(?:^|; )XSRF-TOKEN=([^;]+)/)?.[1] ?? '';
    const headers = { 'X-XSRF-TOKEN': decodeURIComponent(token) };

    if (body && !(body instanceof FormData)) {
        headers['Content-Type'] = 'application/json';
        body = JSON.stringify(body);
    }

    try {
        return await send('/admin/api/' + path, { ...options, body, headers });
    } catch (error) {
        if (!error.status) error.message = 'No se ha podido conectar con el servidor.';
        else error.message = adminErrors[error.status] ?? error.message;
        throw error;
    }
}
