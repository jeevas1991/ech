import { useEffect, useRef, useState } from 'react';

/**
 * Type-ahead over the shared patient directory. Picking a result loads that
 * patient's demographics into the admission form and links the admission to
 * the existing patient record instead of creating a duplicate.
 */
export default function PatientPicker({ selected, onPick, onClear }) {
    const [query, setQuery] = useState('');
    const [results, setResults] = useState([]);
    const [loading, setLoading] = useState(false);
    const timer = useRef(null);
    const boxRef = useRef(null);

    useEffect(() => {
        window.clearTimeout(timer.current);

        if (query.trim().length < 2) {
            setResults([]);

            return undefined;
        }

        timer.current = window.setTimeout(async () => {
            setLoading(true);

            try {
                const response = await fetch(`/patients/search?q=${encodeURIComponent(query.trim())}`, {
                    headers: { Accept: 'application/json' },
                });
                const payload = await response.json();
                setResults(payload.patients ?? []);
            } catch {
                setResults([]);
            } finally {
                setLoading(false);
            }
        }, 250);

        return () => window.clearTimeout(timer.current);
    }, [query]);

    if (selected) {
        return (
            <div className="ech-card p-3 mb-3 border-success-subtle bg-success-subtle">
                <div className="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <div className="fw-semibold">
                            Existing patient: {selected.name}
                            {selected.huid ? ` · ${selected.huid}` : ''}
                        </div>
                        <div className="small text-muted">
                            Demographics below are loaded from the shared patient record — edits update that record for every admission.
                        </div>
                    </div>
                    <button type="button" className="btn btn-sm btn-outline-secondary" onClick={onClear}>
                        Start a new patient
                    </button>
                </div>
            </div>
        );
    }

    return (
        <div className="ech-card p-3 mb-3" ref={boxRef}>
            <label className="form-label small fw-semibold mb-1" htmlFor="patient_lookup">
                Existing patient?
            </label>
            <input
                id="patient_lookup"
                className="form-control"
                placeholder="Search by name, mobile, UHID / MRN, ABHA, IP or OP number — or leave blank to register a new patient"
                value={query}
                onChange={(event) => setQuery(event.target.value)}
                autoComplete="off"
            />

            {loading && <div className="form-text">Searching…</div>}

            {results.length > 0 && (
                <div className="list-group mt-2" style={{ maxHeight: 260, overflowY: 'auto' }}>
                    {results.map((patient) => (
                        <button
                            key={patient.id}
                            type="button"
                            className="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                            onClick={() => {
                                onPick(patient);
                                setQuery('');
                                setResults([]);
                            }}
                        >
                            <span>
                                <span className="fw-semibold">{patient.name}</span>
                                <span className="text-muted small ms-2">
                                    {patient.huid ?? 'no UHID / MRN'} · {patient.age}/{String(patient.gender).charAt(0).toUpperCase()}
                                    {patient.mobile ? ` · ${patient.mobile}` : ''}
                                </span>
                            </span>
                            <span className="text-muted small">
                                {patient.latestIp ?? 'no IP'}
                                {patient.activeAdmissionId ? ' · in hospital' : ''}
                            </span>
                        </button>
                    ))}
                </div>
            )}

            {query.trim().length >= 2 && !loading && results.length === 0 && (
                <div className="form-text">No patient matches — the form below will register a new one.</div>
            )}
        </div>
    );
}
