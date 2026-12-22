export interface Endpoint {
    id: string;
    name: string | null;
    url: string;
    created_at: string;
}

export interface WebhookRequest {
    id: number;
    method: string;
    path: string | null;
    query_string: string | null;
    headers: Record<string, string>;
    body: string | null;
    body_encoding: 'utf-8' | 'base64';
    size: number;
    ip: string | null;
    created_at: string;
}

export interface RequestPage {
    data: WebhookRequest[];
    meta: { current_page: number; last_page: number; total: number };
}
