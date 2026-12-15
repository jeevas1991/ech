import { Head, router, useForm } from '@inertiajs/react';
import AppLayout from '../../Layouts/AppLayout';
import DateTimePicker from '../../Components/DateTimePicker';

const queryString = (filters) => {
    const params = new URLSearchParams();

    Object.entries(filters).forEach(([key, value]) => {
        if (value) {
            params.set(key, value);
        }
    });

    const query = params.toString();

    return query ? `?${query}` : '';
};

export default function DischargesReport({ rows, filters, paymentModes, summary }) {
    const { data, setData, get, processing, errors } = useForm({
        search: filters.search ?? '',
        payment: filters.payment ?? '',
        from: filters.from ?? '',
        to: filters.to ?? '',
    });

    const submit = (event) => {
        event.preventDefault();
        get('/reports/discharges', { preserveState: true, replace: true });
    };

    const reset = () => {
        router.get('/reports/discharges', {}, { preserveState: true, replace: true });
    };

    const exportQuery = queryString(filters);

    return (
        <>
            <Head title="Discharge Report" />
            <AppLayout
                title="Discharge Report"
                subtitle={`${summary.count} record(s) · average clearance-to-discharge ${summary.averageTurnaroundLabel ?? '—'}`}
                actions={
                    <div className="d-flex gap-2 no-print">
                        <a className="btn btn-sm btn-outline-secondary" href={`/reports/discharges/export${exportQuery}`}>
                            <i className="bi bi-download me-1" />
                            CSV
                        </a>
                        <a className="btn btn-sm btn-primary" href={`/reports/discharges/pdf${exportQuery}`}>
                            <i className="bi bi-file-earmark-pdf me-1" />
                            Download PDF
                        </a>
                    </div>
                }
            >
                <form onSubmit={submit} className="ech-card p-3 mb-3 no-print">
                    <div className="row g-2 align-items-end">
                        <div className="col-12 col-md-4 col-lg-4">
                            <label className="form-label small fw-semibold mb-1">Search</label>
                            <input
                                className="form-control form-control-sm"
                                placeholder="IP number, UHID / MRN, patient name or mobile"
                                value={data.search}
                                onChange={(event) => setData('search', event.target.value)}
                            />
                        </div>
                        <div className="col-6 col-md-3 col-lg-2">
                            <label className="form-label small fw-semibold mb-1">Payment</label>
                            <select className="form-select form-select-sm" value={data.payment} onChange={(event) => setData('payment', event.target.value)}>
                                <option value="">All</option>
                                {paymentModes.map((mode) => (
                                    <option key={mode.code} value={mode.code}>{mode.code}</option>
                                ))}
                            </select>
                        </div>
                        <div className="col-6 col-md-3 col-lg-2">
                            <label className="form-label small fw-semibold mb-1">
                                Discharged from <span className="ech-required">*</span>
                            </label>
                            <DateTimePicker
                                dateOnly
                                value={data.from}
                                onChange={(next) => setData('from', next)}
                                placeholder="Required"
                                error={Boolean(errors.from)}
                            />
                            {errors.from && <div className="text-danger small">{errors.from}</div>}
                        </div>
                        <div className="col-6 col-md-3 col-lg-2">
                            <label className="form-label small fw-semibold mb-1">
                                Discharged to <span className="ech-required">*</span>
                            </label>
                            <DateTimePicker
                                dateOnly
                                value={data.to}
                                onChange={(next) => setData('to', next)}
                                placeholder="Required"
                                error={Boolean(errors.to)}
                            />
                            {errors.to && <div className="text-danger small">{errors.to}</div>}
                        </div>

                        <div className="col-12 col-lg-7">
                            <button type="submit" className="btn btn-sm btn-primary" disabled={processing}>Filter</button>
                            <button type="button" className="btn btn-sm btn-outline-secondary" onClick={reset}>Clear</button>
                        </div>
                    </div>
                </form>

                <div className="ech-card">
                    <div className="ech-scroll-x">
                        <table className="table table-sm table-hover mb-0 ech-table ech-table-top">
                            <thead>
                                <tr>
                                    <th>IP No</th>
                                    <th>Patient</th>
                                    <th>G / A</th>
                                    <th>Consultant</th>
                                    <th>Payment</th>
                                    <th>Bed</th>
                                    <th>Admitted</th>
                                    <th>Intimated</th>
                                    <th>Summary</th>
                                    <th>Accounts</th>
                                    <th>Pharmacy</th>
                                    <th>Discharged</th>
                                    <th>Total time</th>
                                </tr>
                            </thead>
                            <tbody>
                                {rows.length === 0 && (
                                    <tr>
                                        <td colSpan={13} className="text-center text-muted py-4">No discharged records match these filters.</td>
                                    </tr>
                                )}
                                {rows.map((row) => (
                                    <tr key={row.id} role="button" onClick={() => router.visit(`/admissions/${row.id}`)}>
                                        <td className="fw-semibold text-nowrap">{row.ipNo}</td>
                                        <td>{row.name}</td>
                                        <td className="text-nowrap">{row.gender} / {row.age}</td>
                                        <td>{row.consultant ?? '—'}</td>
                                        <td>{row.paymentMode ?? '—'}</td>
                                        <td className="text-nowrap">{row.bed ?? '—'}</td>
                                        <td className="text-nowrap">{row.admittedAt}</td>
                                        <td className="text-nowrap">{row.initiatedAt ?? '—'}</td>
                                        <td className="text-nowrap">
                                            {row.summaryAt ?? '—'}
                                            {row.summaryTaken && <div className="small text-muted">{row.summaryTaken}</div>}
                                        </td>
                                        <td className="text-nowrap">
                                            {row.accountsAt ?? '—'}
                                            {row.accountsTaken && <div className="small text-muted">{row.accountsTaken}</div>}
                                        </td>
                                        <td className="text-nowrap">
                                            {row.pharmacyAt ?? '—'}
                                            {row.pharmacyTaken && <div className="small text-muted">{row.pharmacyTaken}</div>}
                                        </td>
                                        <td className="text-nowrap fw-semibold text-success">{row.dischargedAt ?? '—'}</td>
                                        <td className="text-nowrap">{row.turnaround ?? '—'}</td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>
            </AppLayout>
        </>
    );
}
