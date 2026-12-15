import { Head, Link, router, useForm } from '@inertiajs/react';
import AppLayout from '../../Layouts/AppLayout';
import DateTimePicker from '../../Components/DateTimePicker';
import SearchableSelect from '../../Components/SearchableSelect';

const prettyDate = (iso) => {
    const [year, month, day] = String(iso).split('-');

    return year && month && day ? `${day}/${month}/${year}` : iso;
};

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

const COLUMNS = [
    { key: 'bed', label: 'Bed' },
    { key: 'admitted', label: 'Admitted' },
    { key: 'ip', label: 'IP No' },
    { key: 'patient', label: 'Patient' },
    { key: null, label: 'G / A' },
    { key: null, label: 'Mobile' },
    { key: 'consultant', label: 'Consultant' },
    { key: null, label: 'Diagnosis' },
    { key: 'payment', label: 'Payment' },
    { key: 'status', label: 'Status' },
];

export default function AdmissionsReport({ rows, filters, summary, beds, consultants, paymentModes, sort, direction }) {
    const { data, setData, get, processing, errors, setError, clearErrors } = useForm({
        search: filters.search ?? '',
        from: filters.from ?? '',
        to: filters.to ?? '',
        bed_id: filters.bed_id ?? '',
        consultant_id: filters.consultant_id ?? '',
        payment_mode_id: filters.payment_mode_id ?? '',
    });

    const validateRange = () => {
        if (!data.from) {
            setError('from', 'Choose the admission from date.');

            return false;
        }

        if (!data.to) {
            setError('to', 'Choose the admission to date.');

            return false;
        }

        const days = Math.round((new Date(data.to) - new Date(data.from)) / 86400000);

        if (days < 0) {
            setError('to', 'The admission to date must be on or after the from date.');

            return false;
        }

        if (days > 92) {
            setError('to', 'The admission date range cannot be longer than 92 days.');

            return false;
        }

        return true;
    };

    const submit = (event) => {
        event.preventDefault();

        if (!validateRange()) {
            return;
        }

        const query = Object.fromEntries(Object.entries(data).filter(([, value]) => value !== ''));

        get('/reports/admissions', query, { preserveState: true, replace: true });
    };

    const reset = () => {
        router.get('/reports/admissions', {}, { replace: true });
    };

    const changeSort = (key) => {
        if (!key) {
            return;
        }

        const nextDirection = sort === key && direction === 'asc' ? 'desc' : 'asc';
        const query = Object.fromEntries(
            Object.entries(filters).filter(([, value]) => value !== '' && value !== null && value !== undefined),
        );

        router.get('/reports/admissions', { ...query, sort: key, direction: nextDirection }, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        });
    };

    const sortIcon = (key) => {
        if (sort !== key) {
            return 'bi-arrow-down-up';
        }

        return direction === 'asc' ? 'bi-sort-down' : 'bi-sort-up';
    };

    const exportQuery = queryString({
        search: filters.search,
        from: filters.from,
        to: filters.to,
        bed_id: filters.bed_id,
        consultant_id: filters.consultant_id,
        payment_mode_id: filters.payment_mode_id,
    });

    const rangeLabel = summary.from === summary.to
        ? prettyDate(summary.from)
        : `${prettyDate(summary.from)} → ${prettyDate(summary.to)}`;

    return (
        <>
            <Head title="Admission Report" />
            <AppLayout
                title="Admission Report"
                subtitle={`${summary.count} admission(s) · ${rangeLabel}`}
                actions={
                    <div className="d-flex gap-2 no-print">
                        <a className="btn btn-sm btn-outline-secondary" href={`/reports/admissions/export${exportQuery}`}>
                            <i className="bi bi-download me-1" />
                            CSV
                        </a>
                        <a className="btn btn-sm btn-primary" href={`/reports/admissions/pdf${exportQuery}`}>
                            <i className="bi bi-file-earmark-pdf me-1" />
                            Download PDF
                        </a>
                    </div>
                }
            >
                <form onSubmit={submit} className="ech-card p-3 mb-3 no-print">
                    <div className="row g-2 align-items-end">
                        <div className="col-12 col-md-4">
                            <label className="form-label small fw-semibold mb-1">Search</label>
                            <input
                                className="form-control form-control-sm"
                                placeholder="IP number, UHID / MRN, patient name or mobile"
                                value={data.search}
                                onChange={(event) => setData('search', event.target.value)}
                            />
                        </div>
                        <div className="col-6 col-md-2">
                            <label className="form-label small fw-semibold mb-1">Payment</label>
                            <select
                                className="form-select form-select-sm"
                                value={data.payment_mode_id}
                                onChange={(event) => setData('payment_mode_id', event.target.value)}
                            >
                                <option value="">All</option>
                                {paymentModes.map((mode) => (
                                    <option key={mode.id} value={mode.id}>{mode.code}</option>
                                ))}
                            </select>
                        </div>

                        <div className="col-6 col-md-2">
                            <label className="form-label small fw-semibold mb-1">
                                Admission from <span className="ech-required">*</span>
                            </label>
                            <DateTimePicker
                                dateOnly
                                value={data.from}
                                onChange={(next) => { setData('from', next); clearErrors('from', 'to'); }}
                                placeholder="Required"
                                error={Boolean(errors.from)}
                            />
                            {errors.from && <div className="text-danger small">{errors.from}</div>}
                        </div>
                        <div className="col-6 col-md-2">
                            <label className="form-label small fw-semibold mb-1">
                                Admission to <span className="ech-required">*</span>
                            </label>
                            <DateTimePicker
                                dateOnly
                                value={data.to}
                                onChange={(next) => { setData('to', next); clearErrors('from', 'to'); }}
                                placeholder="Required"
                                error={Boolean(errors.to)}
                            />
                            {errors.to && <div className="text-danger small">{errors.to}</div>}
                        </div>

                        <div className="col-6 col-md-2">
                            <label className="form-label small fw-semibold mb-1">Bed</label>
                            <SearchableSelect
                                ariaLabel="Bed"
                                options={beds.map((bed) => ({ value: bed.id, label: bed.code, group: bed.ward }))}
                                value={data.bed_id}
                                onChange={(value) => setData('bed_id', value)}
                                placeholder="Any bed"
                                searchPlaceholder="Type a bed or ward"
                                emptyMessage="No bed matches that search"
                            />
                        </div>
                        <div className="col-6 col-md-3">
                            <label className="form-label small fw-semibold mb-1">Consultant</label>
                            <SearchableSelect
                                ariaLabel="Consultant"
                                options={consultants.map((consultant) => ({
                                    value: consultant.id,
                                    label: consultant.name,
                                    keywords: consultant.specialityName ?? '',
                                }))}
                                value={data.consultant_id}
                                onChange={(value) => setData('consultant_id', value)}
                                placeholder="Any consultant"
                                searchPlaceholder="Type a consultant name"
                                emptyMessage="No consultant matches that search"
                            />
                        </div>
                        <div className="col-12 col-md-3 d-flex gap-2">
                            <button type="submit" className="btn btn-sm btn-primary flex-grow-1" disabled={processing}>Filter</button>
                            <button type="button" className="btn btn-sm btn-outline-secondary" onClick={reset}>Clear</button>
                        </div>
                    </div>

                </form>

                <div className="ech-card">
                    <div className="ech-scroll-x">
                        <table className="table table-sm table-hover mb-0 ech-table">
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
                                {rows.length === 0 && (
                                    <tr>
                                        <td colSpan={COLUMNS.length} className="text-center text-muted py-4">
                                            No admissions match these filters.
                                        </td>
                                    </tr>
                                )}
                                {rows.map((row) => (
                                    <tr key={row.id} role="button" onClick={() => router.visit(`/admissions/${row.id}`)}>
                                        <td className="fw-semibold text-nowrap">{row.bed ?? '—'}</td>
                                        <td className="text-nowrap">{row.admittedAt}</td>
                                        <td className="text-nowrap">{row.ipNo}</td>
                                        <td className="fw-semibold">
                                            {row.salutation ? `${row.salutation} ` : ''}
                                            {row.name}
                                        </td>
                                        <td className="text-nowrap">{row.gender} / {row.age}</td>
                                        <td className="text-nowrap">{row.mobile ?? '—'}</td>
                                        <td>{row.consultant ?? '—'}</td>
                                        <td className="text-truncate" style={{ maxWidth: 220 }}>{row.diagnosis ?? '—'}</td>
                                        <td>{row.paymentMode ?? '—'}</td>
                                        <td className="text-nowrap">{row.status}</td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>

                <div className="text-muted small mt-2">
                    Showing {rows.length} record(s). Sorted by{' '}
                    <strong>{COLUMNS.find((column) => column.key === sort)?.label ?? 'Admitted'}</strong>{' '}
                    ({direction === 'asc' ? 'ascending' : 'descending'}).{' '}
                    <Link href="/reports/admissions" className="no-print">Clear filters</Link>
                </div>
            </AppLayout>
        </>
    );
}
