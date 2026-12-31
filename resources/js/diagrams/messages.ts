import type { DiagramError } from './validate';

/** Short Vietnamese names for semantic error codes (schema errors carry their own text). */
const codeLabels: Record<DiagramError['code'], string> = {
    schema: 'Sai cấu trúc',
    duplicate_id: 'Id bị trùng',
    unknown_reference: 'Liên kết tới id không tồn tại',
    self_link: 'Liên kết trỏ về chính nó',
    missing_value: 'Thiếu giá trị',
    invalid_furigana: 'Cú pháp furigana chưa đúng, dùng {漢字|かんじ}',
    tokens_mismatch: 'Các từ tách ra không ghép lại đúng câu gốc',
    timeline_order: 'Các mốc phải theo thứ tự thời gian',
};

export function diagramErrorText(error: DiagramError): string {
    return error.code === 'schema'
        ? error.message
        : `${codeLabels[error.code]}. ${error.message}`;
}
