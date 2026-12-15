import { Head, Link, router, useForm } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '../../Layouts/AppLayout';
import StatusChip from '../../Components/StatusChip';

const COLUMNS = [
    { key: 'huid', label: 'UHID / MRN' },
    { key: 'name', label: 'Patient' },
    { key: null, label: 'G / A' },
    { key: 'mobile', label: 'Mobile' },
    { key: 'blood', label: 'Blood' },
    { key: 'visits', label: 'Visits' },
    { key: 'last', label: 'Last admitted' },
    { key: 'added', label: 'Added' },
];

export default function PatientsIndex({ patients, filters, sort, direction }) {
    const { data, setData, get, processing } = useForm({ q: filters.q ?? '' });
    const [selected, setSelected] = useState(null);

    const submit = (event) => {
        event.preventDefault();
        get('/patients', data.q ? { q: data.q } : {}, { preserveState: true, replace: true });
    };

    const reset = () => {
        router.get('/patients', {}, { replace: true });
    };

    const changeSort = (key) => {
        if (!key) {
            return;
        }

        const nextDirection = sort === key && direction === 'asc' ? 'desc' : 'asc';

        router.get('/patients', {
            ...(filters.q ? { q: filters.q } : {}),
            sort: key,
            direction: nextDirection,
        }, { preserveState: true, preserveScroll: true, replace: true });
    };

    const sortIcon = (key) => {
        if (sort !== key) {
            return 'bi-arrow-down-up';
        }

        return direction === 'asc' ? 'bi-sort-down' : 'bi-sort-up';
    };

    return (
        <>
            <Head title="Patients" />
            <AppLayout
                title="Patients"
                subtitle={`${patients.total} patient(s) · one record per person, shared by every admission`}
            >
                <form onSubmit={submit} className="ech-card p-3 mb-3">
                    <div className="row g-2 align-items-end">
                        <div className="col-12 col-md-8">
                            <label className="form-label small fw-semibold mb-1">Search patients</label>
                            <input
                                className="form-control"
                                value={data.q}
                                onChange={(event) => setData('q', event.target.value)}
                                placeholder="Name, mobile, UHID / MRN, ABHA, IP number or OP number"
                                autoFocus
                            />
                        </div>
                        <div className="col-12 col-md-4 d-flex gap-2">
                            <button type="submit" className="btn btn-primary flex-grow-1" disabled={processing}>Search</button>
                            <button type="button" className="btn btn-outline-secondary" onClick={reset}>Clear</button>
                        </div>
                    </div>
                </form>

                <div className="ech-card">
                    <div className="ech-scroll-x">
                        <table className="table table-sm table-hover mb-0 ech-table align-middle">
                            <thead>
                                <tr>
                                    {COLUMNS.map((column) => (
                                        <th key={column.label}>
                                            {column.key ? (
                                                <button
                                                    type="button"
                                                    className={`ech-sort ${sort === column.key ? 'is-active' : ''}`}
                                                    onClick={() => changeSort(column.key)}
                                                    title={`Sort by ${column.label.toLowerCase()}`}
                                                >
                                                    {column.label}
                                                    <i className={`bi ms-1 ${sortIcon(column.key)}`} />
                                                </button>
                                            ) : column.label}
                                        </th>
                                    ))}
                                </tr>
                            </thead>
                            <tbody>
                                {patients.data.length === 0 && (
                                    <tr>
                                        <td colSpan={COLUMNS.length} className="text-center text-muted py-4">No patient matches that search.</td>
                                    </tr>
                                )}
                                {patients.data.map((patient) => (
                                    <tr key={patient.id}>
                                        <td className="font-monospace text-nowrap">{patient.huid ?? '—'}</td>
                                        <td className="fw-semibold">
                                            {patient.salutation ? `${patient.salutation} ` : ''}
                                            {patient.name}
                                        </td>
                                        <td className="text-nowrap">{patient.age} / {patient.gender.charAt(0)}</td>
                                        <td className="text-nowrap">{patient.mobile ?? '—'}</td>
                                        <td className="text-nowrap">{patient.bloodGroup ?? '—'}</td>
                                        <td className="text-nowrap">
                                            {patient.visitCount > 0 ? (
                                                <button
                                                    type="button"
                                                    className="btn btn-sm btn-link p-0 fw-semibold text-decoration-none"
                                                    onClick={() => setSelected(patient)}
                                                    title={`View all ${patient.visitCount} IP visit(s)`}
                                                >
                                                    {patient.visitCount}
                                                </button>
                                            ) : (
                                                <span className="text-muted">0</span>
                                            )}
                                        </td>
                                        <td className="text-nowrap">{patient.lastAdmittedAt ?? '—'}</td>
                                        <td className="text-nowrap">{patient.addedAt ?? '—'}</td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>

                    {patients.last_page > 1 && (
                        <div className="d-flex flex-wrap gap-2 justify-content-end p-2 border-top">
                            {patients.links.map((link, index) => (
                                <Link
                                    key={`${link.label}-${index}`}
                                    href={link.url ?? '#'}
                                    className={`btn btn-sm ${link.active ? 'btn-primary' : 'btn-outline-secondary'} ${link.url ? '' : 'disabled'}`}
                                    dangerouslySetInnerHTML={{ __html: link.label }}
                                />
                            ))}
                        </div>
                    )}
                </div>

                <div className="text-muted small mt-2">
                    Sorted by <strong>{COLUMNS.find((column) => column.key === sort)?.label ?? 'Added'}</strong>{' '}
                    ({direction === 'asc' ? 'ascending' : 'descending'}).
                </div>

                {selected && (
                    <div
                        className="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center p-3"
                        style={{ background: 'rgba(15,23,42,.55)', zIndex: 1080 }}
                        onClick={() => setSelected(null)}
                    >
                        <div
                            className="ech-card w-100"
                            style={{ maxWidth: 980, maxHeight: '90vh', overflow: 'auto' }}
                            onClick={(event) => event.stopPropagation()}
                        >
                            <div className="d-flex justify-content-between align-items-start gap-2 border-bottom p-3">
                                <div className="min-w-0">
                                    <div className="fw-semibold text-truncate">
                                        {selected.salutation ? `${selected.salutation} ` : ''}{selected.name}
                                    </div>
                                    <div className="text-muted small">
                                        {selected.huid ? `${selected.huid} · ` : ''}{selected.age} / {selected.gender} ·{' '}
                                        {selected.visitCount} IP visit(s)
                                    </div>
                                </div>
                                <button type="button" className="btn btn-sm btn-outline-secondary" onClick={() => setSelected(null)} aria-label="Close">
                                    <i className="bi bi-x-lg" />
                                </button>
                            </div>

                            <div className="ech-scroll-x">
                                <table className="table table-sm table-hover mb-0 ech-table align-middle">
                                    <thead>
                                        <tr>
                                            <th>IP No</th>
                                            <th>Admitted</th>
                                            <th>Discharged</th>
                                            <th>Bed</th>
                                            <th>Consultant</th>
                                            <th>Status</th>
                                            <th className="text-end">Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {selected.admissions.length === 0 && (
                                            <tr>
                                                <td colSpan={7} className="text-center text-muted py-4">No IP visits recorded.</td>
                                            </tr>
                                        )}
                                        {selected.admissions.map((visit) => (
                                            <tr key={visit.id}>
                                                <td className="fw-semibold text-nowrap">{visit.ipNo}</td>
                                                <td className="text-nowrap">{visit.admittedAt ?? '—'}</td>
                                                <td className="text-nowrap">{visit.dischargedAt ?? '—'}</td>
                                                <td className="text-nowrap">{visit.bed ?? '—'}</td>
                                                <td>{visit.consultant ?? '—'}</td>
                                                <td><StatusChip status={visit.status} /></td>
                                                <td className="text-end text-nowrap">
                                                    <Link href={`/admissions/${visit.id}`} className="btn btn-sm btn-outline-primary">
                                                        View IP details
                                                    </Link>
                                                </td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                )}
            </AppLayout>
        </>
    );
}
