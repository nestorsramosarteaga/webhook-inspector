import { useEffect, useState } from 'react';
import { listRequests } from './api';
import type { RequestPage, WebhookRequest } from './types';

const POLL_MS = 3000;
const METHODS = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];

function formatBody(request: WebhookRequest): string {
    if (!request.body) return 'Sin cuerpo';
    if (request.body_encoding === 'base64') return request.body;
    try {
        return JSON.stringify(JSON.parse(request.body), null, 2);
    } catch {
        return request.body;
    }
}

export function RequestInspector({ endpointId }: { endpointId: string }) {
    const [method, setMethod] = useState('');
    const [page, setPage] = useState(1);
    const [result, setResult] = useState<RequestPage | null>(null);
    const [selected, setSelected] = useState<WebhookRequest | null>(null);
    const [failed, setFailed] = useState(false);

    // The next poll is scheduled only after the previous one ends, so requests never pile up.
    useEffect(() => {
        const controller = new AbortController();
        let timer: number | undefined;

        async function poll() {
            try {
                setResult(await listRequests(endpointId, method, page, controller.signal));
                setFailed(false);
            } catch {
                if (controller.signal.aborted) return;
                setFailed(true);
            }
            if (!controller.signal.aborted) timer = window.setTimeout(poll, POLL_MS);
        }
        void poll();

        return () => {
            controller.abort();
            window.clearTimeout(timer);
        };
    }, [endpointId, method, page]);

    const requests = result?.data ?? [];
    const lastPage = result?.meta.last_page ?? 1;

    return (
        <div className="mt-6 grid gap-6 md:grid-cols-[20rem_1fr]">
            <section aria-label="Peticiones">
                <div className="flex items-center justify-between">
                    <h2 className="font-medium">Peticiones ({result?.meta.total ?? 0})</h2>
                    <select
                        aria-label="Filtrar por método"
                        className="rounded-md border border-slate-300 bg-white px-2 py-1 text-sm"
                        value={method}
                        onChange={(event) => {
                            setMethod(event.target.value);
                            setPage(1);
                        }}
                    >
                        <option value="">Todos</option>
                        {METHODS.map((name) => (
                            <option key={name}>{name}</option>
                        ))}
                    </select>
                </div>
                {failed && <p role="alert" className="mt-3 text-sm text-red-700">Sin conexión con la API. Reintentando…</p>}
                {result && requests.length === 0 && <p className="mt-3 text-sm text-slate-600">Aún no hay peticiones.</p>}
                <ul className="mt-3 space-y-2">
                    {requests.map((request) => (
                        <li key={request.id}>
                            <button
                                aria-pressed={selected?.id === request.id}
                                className="w-full rounded-md border border-slate-200 bg-white p-3 text-left text-sm aria-pressed:border-slate-900"
                                onClick={() => setSelected(request)}
                            >
                                <span className="font-mono font-semibold">{request.method}</span>{' '}
                                <span className="break-all">/{request.path ?? ''}</span>
                                <span className="mt-1 block text-xs text-slate-500">
                                    {new Date(request.created_at).toLocaleString()} · {request.size} bytes
                                </span>
                            </button>
                        </li>
                    ))}
                </ul>
                {lastPage > 1 && (
                    <nav aria-label="Páginas" className="mt-3 flex items-center justify-between text-sm">
                        <button className="underline disabled:opacity-40" disabled={page === 1} onClick={() => setPage(page - 1)}>
                            Anterior
                        </button>
                        <span>{page} de {lastPage}</span>
                        <button className="underline disabled:opacity-40" disabled={page >= lastPage} onClick={() => setPage(page + 1)}>
                            Siguiente
                        </button>
                    </nav>
                )}
            </section>
            <section aria-label="Detalle" className="min-w-0 rounded-lg border border-slate-200 bg-white p-4">
                {selected ? (
                    <>
                        <h2 className="font-medium break-all">
                            {selected.method} /{selected.path ?? ''}
                            {selected.query_string && `?${selected.query_string}`}
                        </h2>
                        <p className="mt-1 text-sm text-slate-500">Desde {selected.ip ?? 'IP desconocida'}</p>
                        <h3 className="mt-4 text-sm font-medium">Cuerpo{selected.body_encoding === 'base64' && ' (binario, en base64)'}</h3>
                        <pre className="mt-2 overflow-x-auto rounded-md bg-slate-900 p-4 text-sm text-slate-100">{formatBody(selected)}</pre>
                        <h3 className="mt-4 text-sm font-medium">Cabeceras</h3>
                        <dl className="mt-2 divide-y divide-slate-100 text-sm">
                            {Object.entries(selected.headers).map(([name, value]) => (
                                <div key={name} className="grid gap-x-4 py-1.5 sm:grid-cols-[12rem_1fr]">
                                    <dt className="font-mono text-slate-600">{name}</dt>
                                    <dd className="font-mono break-all">{value}</dd>
                                </div>
                            ))}
                        </dl>
                    </>
                ) : (
                    <p className="text-sm text-slate-600">Elige una petición para ver su contenido.</p>
                )}
            </section>
        </div>
    );
}
