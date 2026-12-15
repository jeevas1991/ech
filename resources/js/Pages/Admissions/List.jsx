import { Head, Link, router, useForm } from '@inertiajs/react';
import AppLayout from '../../Layouts/AppLayout';
import DateTimePicker from '../../Components/DateTimePicker';
import SearchableSelect from '../../Components/SearchableSelect';

const COLUMNS = [
    { key: 'bed', label: 'Bed' },
    { key: 'admitted', label: 'Admitted' },
    { key: 'ip', label: 'IP No' },
    { key: 'patient', label: 'Patient' },
    { key: null, label: 'G / A' },
    { key: null, label: 'Mobile' },
    { key: 'consultant', label: 'Consultant' },
    { key: null, label: 'Speciality' },
    { key: 'payment', label: 'Payment' },
    { key: 'status', label: 'Status' },
];

export default function AdmissionsList({ admissions, filters, statuses, beds, consultants, paymentModes, sort, direction, totals }) {
    const { data, setData, get, processing, errors, setError, clearErrors } = useForm({
        search: filters.search ?? '',
        status: filters.status ?? '',
        from: filters.from ?? '',
        to: filters.to ?? '',
        bed_id: filters.bed_id ?? '',
        consultant_id: filters.consultant_id ?? '',
        payment_mode_id: filters.payment_mode_id ?? '',
    });

    const submit = (event) => {
        event.preventDefault();

        if (!data.from) {
            setError('from', 'Choose the admission from date.');

            return;
        }

        if (!data.to) {
            setError('to', 'Choose the admission to date.');

            return;
        }

        const days = Math.round((new Date(data.to) - new Date(data.from)) / 86400000);

        if (days < 0) {
            setError('to', 'The admission to date must be on or after the from date.');

            return;
        }

        if (days > 92) {
            setError('to', 'The admission date range cannot be longer than 92 days.');

            return;
        }

        const query = Object.fromEntries(Object.entries(data).filter(([, value]) => value !== ''));

        get('/admissions/list', query, { preserveState: true, replace: true });
    };

    const reset = () => {
        router.get('/admissions/list', {}, { replace: true });
    };

    const changeSort = (key) => {
        if (!key) {
            return;
        }

        const nextDirection = sort === key && direction === 'asc' ? 'desc' : 'asc';
        const query = Object.fromEntries(
            Object.entries(filters).filter(([, value]) => value !== '' && value !== null && value !== undefined),
        );

        router.get('/admissions/list', { ...query, sort: key, direction: nextDirection }, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        });
    };

    const bedOptions = beds.map((bed) => ({ value: bed.id, label: bed.code, group: bed.ward }));
    const consultantOptions = consultants.map((consultant) => ({
        value: consultant.id,
        label: consultant.name,
        keywords: consultant.specialityName ?? '',
    }));

    const sortIcon = (key) => {
        if (sort !== key) {
            return 'bi-arrow-down-up';
        }

        return direction === 'asc' ? 'bi-sort-down' : 'bi-sort-up';
    };

    return (
        <>
            <Head title="Admission List" />
            <AppLayout
                title="Admission List"
                subtitle={`${admissions.total} record(s) · ${totals.active} active · ${totals.discharged} discharged`}
            >
                <form onSubmit={submit} className="ech-card p-3 mb-3">
                    <div className="row g-2 align-items-end">
                        <div className="col-12 col-md-4 col-lg-3">
                            <label className="form-label small fw-semibold mb-1">Search</label>
                            <input
                                className="form-control form-control-sm"
                                placeholder="IP number, UHID / MRN, patient name or mobile"
                                value={data.search}
                                onChange={(event) => setData('search', event.target.value)}
                            />
                        </div>
                        <div className="col-6 col-md-2">
                            <label className="form-label small fw-semibold mb-1">Status</label>
                            <select className="form-select form-select-sm" value={data.status} onChange={(event) => setData('status', event.target.value)}>
                                <option value="">All</option>
                                {statuses.map((status) => (
                                    <option key={status.value} value={status.value}>{status.label}</option>
                                ))}
                            </select>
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

                        <div className="col-12 col-md-4">
                            <label className="form-label small fw-semibold mb-1">Bed</label>
                            <SearchableSelect
                                ariaLabel="Bed"
                                options={bedOptions}
                                value={data.bed_id}
                                onChange={(value) => setData('bed_id', value)}
                                placeholder="Any bed"
                                searchPlaceholder="Type a bed or ward"
                                emptyMessage="No bed matches that search"
                            />
                        </div>
                        <div className="col-12 col-md-4">
                            <label className="form-label small fw-semibold mb-1">Consultant</label>
                            <SearchableSelect
                                ariaLabel="Consultant"
                                options={consultantOptions}
                                value={data.consultant_id}
                                onChange={(value) => setData('consultant_id', value)}
                                placeholder="Any consultant"
                                searchPlaceholder="Type a consultant name"
                                emptyMessage="No consultant matches that search"
                            />
                        </div>

                        <div className="col-12 col-md-4 d-flex gap-2">
                            <button type="submit" className="btn btn-primary flex-grow-1" disabled={processing}>Filter</button>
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
                                    <th className="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                {admissions.data.length === 0 && (
                                    <tr>
                                        <td colSpan={COLUMNS.length + 1} className="text-center text-muted py-4">
                                            No admissions match these filters.
                                        </td>
                                    </tr>
                                )}
                                {admissions.data.map((row) => (
                                    <tr key={row.id} role="button" onClick={() => router.visit(`/admissions/${row.id}`)}>
                                        <td className="fw-semibold text-nowrap">{row.bed ?? '—'}</td>
                                        <td className="text-nowrap">{row.admittedAt}</td>
                                        <td className="text-nowrap">{row.ipNo}</td>
                                        <td className="fw-semibold">
                                            {row.salutation ? `${row.salutation} ` : ''}
                                            {row.name}
                                        </td>
                                        <td className="text-nowrap">{row.gender.charAt(0)} / {row.age}</td>
                                        <td className="text-nowrap">{row.mobile ?? '—'}</td>
                                        <td>{row.consultant ?? '—'}</td>
                                        <td>{row.speciality ?? '—'}</td>
                                        <td>{row.paymentMode ?? '—'}</td>
                                        <td className="text-nowrap">
                                            <span className="badge bg-secondary-subtle text-secondary-emphasis">{row.statusLabel}</span>
                                        </td>
                                        <td className="text-end text-nowrap">
                                            <Link
                                                href={`/admissions/${row.id}`}
                                                className="btn btn-sm btn-outline-primary"
                                                onClick={(event) => event.stopPropagation()}
                                            >
                                                Info
                                            </Link>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>

                    {admissions.last_page > 1 && (
                        <div className="d-flex flex-wrap gap-2 justify-content-end p-2 border-top">
                            {admissions.links.map((link, index) => (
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
                    Showing {admissions.data.length} of {admissions.total} record(s). Sorted by{' '}
                    <strong>{COLUMNS.find((column) => column.key === sort)?.label ?? 'Admitted'}</strong>{' '}
                    ({direction === 'asc' ? 'ascending' : 'descending'}).
                </div>
            </AppLayout>
        </>
    );
}
