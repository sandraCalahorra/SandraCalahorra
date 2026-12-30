// Misma regla que en RichText.php: el resto es texto sin formato y nunca se interpreta como HTML.
export const hasFormat = (text) => /^<(p|ul|ol)>/.test(text);
