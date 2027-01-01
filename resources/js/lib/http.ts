/** Laravel's CSRF token, which it also keeps in the readable XSRF-TOKEN cookie. */
export function xsrfToken(): string {
    const match = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/);

    return match ? decodeURIComponent(match[1]) : '';
}

export class HttpError extends Error {
    constructor(
        message: string,
        public readonly status: number,
        /** The response body, for errors that still carry useful data (e.g. a 409 with the current state). */
        public readonly body: unknown = null,
    ) {
        super(message);
    }
}

/**
 * POST JSON to a same-origin route with the session cookie and CSRF token.
 * Throws an HttpError carrying the first Vietnamese validation message.
 */
export async function postJson<T>(
    url: string,
    body: unknown = {},
    method: 'POST' | 'DELETE' = 'POST',
): Promise<T> {
    const response = await fetch(url, {
        method,
        credentials: 'same-origin',
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-XSRF-TOKEN': xsrfToken(),
        },
        body: JSON.stringify(body),
    });
    const json = (await response.json().catch(() => ({}))) as {
        message?: string;
        errors?: Record<string, string[]>;
    };

    if (!response.ok) {
        const first = json.errors ? Object.values(json.errors)[0]?.[0] : null;
        const fallback: Record<number, string> = {
            401: 'Hãy đăng nhập để tiếp tục.',
            403: 'Bạn không có quyền làm việc này.',
            419: 'Phiên làm việc đã hết hạn. Hãy tải lại trang.',
            429: 'Bạn thao tác quá nhanh, hãy thử lại sau ít phút.',
        };
        throw new HttpError(
            first ??
                // Our own 409/422 answers carry a Vietnamese message meant for the learner.
                ([409, 422].includes(response.status) ? json.message : null) ??
                fallback[response.status] ??
                'Có lỗi xảy ra, hãy thử lại.',
            response.status,
            json,
        );
    }

    return json as T;
}
