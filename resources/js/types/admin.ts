/** Props shared by the admin CMS pages (see App\Domain\Cms\Queries\AdminContent). */

export type ContentTypeKey =
    | 'lesson'
    | 'grammar'
    | 'vocabulary'
    | 'comparison'
    | 'exercise'
    | 'kanji';
export type ContentStatus =
    | 'draft'
    | 'pending_review'
    | 'published'
    | 'archived';
export type RevisionStatus =
    | 'draft'
    | 'pending_review'
    | 'rejected'
    | 'published'
    | 'superseded';

export type Option<T = string | number> = {
    value: T;
    label: string;
    [key: string]: unknown;
};

export type PageMeta = {
    current_page: number;
    last_page: number;
    total: number;
    per_page?: number;
};

export type RevisionSummary = {
    id: number;
    content_type: ContentTypeKey;
    content_type_label: string;
    content_id: number;
    label: string;
    version: number;
    status: RevisionStatus;
    status_label: string;
    change_summary: string | null;
    review_note: string | null;
    author: string | null;
    editor: string | null;
    reviewer: string | null;
    submitted_at: string | null;
    reviewed_at: string | null;
    updated_at: string;
};

export type HistoryEntry = RevisionSummary & {
    can_restore: boolean;
    can_publish: boolean;
};

export type ContentListItem = {
    id: number;
    label: string;
    context: string;
    status: ContentStatus;
    status_label: string;
    updated_at: string | null;
    open_revision: RevisionSummary | null;
};

/** One changed field between the published page and the open revision. */
export type SnapshotChange = { path: string; before: unknown; after: unknown };

/** Snapshot = the editor form; the shape depends on the content type. */
export type Snapshot = Record<string, unknown>;

export type EditorProps = {
    type: { value: ContentTypeKey; label: string };
    content: {
        id: number;
        status: ContentStatus;
        status_label: string;
        public_url: string | null;
    } | null;
    snapshot: Snapshot;
    revision:
        | (RevisionSummary & {
              publish_problems: string[];
              /** Null unless the content is already published. */
              changes: SnapshotChange[] | null;
          })
        | null;
    history: HistoryEntry[];
    options: Record<string, Option[]>;
    can: {
        update: boolean;
        preview: boolean;
        submit: boolean;
        publish: boolean;
        unpublish: boolean;
        archive: boolean;
    };
};
