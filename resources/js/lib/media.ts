import { search, store } from '@/routes/admin/media';

export type MediaKind = 'audio' | 'image';

export type MediaItem = {
    id: number;
    kind: MediaKind;
    url: string;
    alt_vi: string | null;
    mime_type: string;
    width: number | null;
    height: number | null;
    size_bytes: number;
    source: string | null;
    license: string | null;
    uploader: string | null;
    created_at: string;
};

/** Laravel's CSRF token, which it also keeps in the readable XSRF-TOKEN cookie. */
function xsrfToken(): string {
    const match = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/);

    return match ? decodeURIComponent(match[1]) : '';
}

export async function searchMedia(query: {
    kind: MediaKind;
    q?: string;
    id?: number;
}): Promise<MediaItem[]> {
    const params: Record<string, string> = { kind: query.kind };
    if (query.q) {
        params.q = query.q;
    }
    if (query.id) {
        params.id = String(query.id);
    }

    const response = await fetch(search({ query: params }).url, {
        headers: { Accept: 'application/json' },
        credentials: 'same-origin',
    });
    if (!response.ok) {
        throw new Error('Không tải được thư viện media.');
    }

    return ((await response.json()) as { data: MediaItem[] }).data;
}

/** Uploads one file; on a validation error, throws the first Vietnamese message. */
export async function uploadMedia(data: {
    kind: MediaKind;
    file: File;
    alt_vi?: string;
    source?: string;
    license?: string;
}): Promise<MediaItem> {
    const body = new FormData();
    for (const [key, value] of Object.entries(data)) {
        if (value) {
            body.append(key, value);
        }
    }

    const response = await fetch(store().url, {
        method: 'POST',
        body,
        credentials: 'same-origin',
        headers: { Accept: 'application/json', 'X-XSRF-TOKEN': xsrfToken() },
    });
    const json = await response.json().catch(() => ({}));

    if (!response.ok) {
        const errors = (json as { errors?: Record<string, string[]> }).errors;
        throw new Error(
            errors
                ? Object.values(errors)[0][0]
                : response.status === 429
                  ? 'Tải lên quá nhiều, hãy thử lại sau một phút.'
                  : 'Tải lên thất bại.',
        );
    }

    return (json as { data: MediaItem }).data;
}

export function formatBytes(bytes: number): string {
    return bytes >= 1024 * 1024
        ? `${(bytes / 1024 / 1024).toFixed(1)} MB`
        : `${Math.max(1, Math.round(bytes / 1024))} KB`;
}
