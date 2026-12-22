import type { Endpoint, RequestPage } from './types';

export class ApiError extends Error {
    constructor(public readonly status: number) {
        super(`La API respondió con el estado ${status}`);
    }
}

async function send(path: string, init?: RequestInit): Promise<Response> {
    const response = await fetch(`/api${path}`, {
        ...init,
        headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
    });
    if (!response.ok) throw new ApiError(response.status);
    return response;
}

export async function createEndpoint(): Promise<Endpoint> {
    const response = await send('/endpoints', { method: 'POST', body: '{}' });
    return ((await response.json()) as { data: Endpoint }).data;
}

export async function getEndpoint(id: string): Promise<Endpoint> {
    const response = await send(`/endpoints/${encodeURIComponent(id)}`);
    return ((await response.json()) as { data: Endpoint }).data;
}

export async function deleteEndpoint(id: string): Promise<void> {
    await send(`/endpoints/${encodeURIComponent(id)}`, { method: 'DELETE' });
}

export async function listRequests(id: string, method: string, page: number, signal: AbortSignal): Promise<RequestPage> {
    const params = new URLSearchParams({ page: String(page) });
    if (method) params.set('method', method);
    const response = await send(`/endpoints/${encodeURIComponent(id)}/requests?${params}`, { signal });
    return (await response.json()) as RequestPage;
}
