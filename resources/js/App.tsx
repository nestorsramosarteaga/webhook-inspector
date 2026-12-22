import { useEffect, useState } from 'react';
import { ApiError, createEndpoint, deleteEndpoint, getEndpoint } from './api';
import { RequestInspector } from './RequestInspector';
import type { Endpoint } from './types';

const STORAGE_KEY = 'webhook-inspector.endpoint';
const button = 'rounded-md px-4 py-2 text-sm font-medium disabled:opacity-50';

export function App() {
    const [endpoint, setEndpoint] = useState<Endpoint | null>(null);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState<string | null>(null);
    const [copied, setCopied] = useState(false);

    useEffect(() => {
        const id = localStorage.getItem(STORAGE_KEY);
        if (!id) {
            setLoading(false);
            return;
        }
        let active = true;
        getEndpoint(id)
            .then((found) => active && setEndpoint(found))
            .catch((reason: unknown) => {
                if (!active) return;
                if (reason instanceof ApiError && reason.status === 404) localStorage.removeItem(STORAGE_KEY);
                else setError('No se pudo cargar tu URL. Recarga la página para intentarlo de nuevo.');
            })
            .finally(() => active && setLoading(false));
        return () => {
            active = false;
        };
    }, []);

    async function run(action: () => Promise<void>, message: string) {
        setLoading(true);
        setError(null);
        try {
            await action();
        } catch {
            setError(message);
        } finally {
            setLoading(false);
        }
    }

    const create = () =>
        run(async () => {
            const created = await createEndpoint();
            localStorage.setItem(STORAGE_KEY, created.id);
            setEndpoint(created);
        }, 'No se pudo crear la URL. Inténtalo de nuevo en un minuto.');

    const remove = (id: string) => {
        if (!window.confirm('Se borrarán la URL y todas sus peticiones. ¿Continuar?')) return;
        void run(async () => {
            await deleteEndpoint(id);
            localStorage.removeItem(STORAGE_KEY);
            setEndpoint(null);
        }, 'No se pudo borrar la URL.');
    };

    async function copy(url: string) {
        try {
            await navigator.clipboard.writeText(url);
            setCopied(true);
            setTimeout(() => setCopied(false), 1500);
        } catch {
            setError('No se pudo copiar. Selecciona la URL y cópiala a mano.');
        }
    }

    return (
        <main className="mx-auto max-w-6xl px-4 py-8">
            <h1 className="text-2xl font-semibold">Webhook Inspector</h1>
            <p className="mt-1 text-slate-600">Crea una URL, envíale un webhook y revisa exactamente lo que llegó.</p>
            {error && (
                <p role="alert" className="mt-4 rounded-md bg-red-50 px-4 py-3 text-sm text-red-800">
                    {error}
                </p>
            )}
            {endpoint ? (
                <>
                    <section className="mt-6 flex flex-wrap items-center gap-3 rounded-lg border border-slate-200 bg-white p-4">
                        <code className="min-w-0 flex-1 text-sm break-all">{endpoint.url}</code>
                        <button className={`${button} bg-slate-900 text-white`} onClick={() => void copy(endpoint.url)}>
                            {copied ? 'Copiada' : 'Copiar URL'}
                        </button>
                        <button className={`${button} text-red-700`} disabled={loading} onClick={() => remove(endpoint.id)}>
                            Borrar
                        </button>
                    </section>
                    <RequestInspector key={endpoint.id} endpointId={endpoint.id} />
                </>
            ) : (
                <button className={`${button} mt-6 bg-slate-900 text-white`} disabled={loading} onClick={() => void create()}>
                    {loading ? 'Cargando…' : 'Crear URL'}
                </button>
            )}
        </main>
    );
}
