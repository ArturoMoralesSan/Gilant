/**
 * Normaliza un teléfono mexicano a formato internacional sin "+".
 *
 * Acepta "618 189 2080", "+52 1 618 189 2080" o "618 835 7190 (89)".
 * La extensión entre paréntesis se ignora y el "1" de móvil (ya en desuso
 * en México) se elimina: el resultado siempre es 52 + 10 dígitos.
 */
export function mxPhoneDigits(phone: string | null | undefined): string {
    if (!phone) return ''

    let digits = phone.replace(/\(.*?\)/g, '').replace(/\D/g, '')

    if (digits.length === 13 && digits.startsWith('521')) {
        digits = `52${digits.slice(3)}`
    }

    if (digits.length === 10) {
        digits = `52${digits}`
    }

    return digits
}

export function telHref(phone: string | null | undefined): string {
    const digits = mxPhoneDigits(phone)

    return digits ? `tel:+${digits}` : ''
}

export function whatsappHref(
    phone: string | null | undefined,
    message?: string,
): string {
    const digits = mxPhoneDigits(phone)

    if (!digits) return ''

    return message
        ? `https://wa.me/${digits}?text=${encodeURIComponent(message)}`
        : `https://wa.me/${digits}`
}
