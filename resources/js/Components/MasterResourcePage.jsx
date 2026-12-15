import { Head, Link, router, useForm } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '../Layouts/AppLayout';
import { cx } from '../lib/format';

/**
 * Shared CRUD page for the master tables.
 *
 * Props:
 * - title/subtitle: page heading
 * - resource: URL segment under /masters
 * - rows: array of records (editable keys + display extras)
 * - showingHidden: whether inactive records are being listed
 * - columns: [{ label, className?, render(row) }]
 * - fields: [{ name, label, type, options?, placeholder?, help?, required?, col? }]
 * - addLabel: label of the create button
 * - note: optional explanation under the table
 */
export default function MasterResourcePage({
    title,
    subtitle,
    resource,
    rows,
    showingHidden,
    columns,
    fields,
    sort = '',
    direction = 'asc',
    addLabel = 'Add',
    note = null,
    groups = null,
}) {
    const base = `/masters/${resource}`;
    const emptyRow = Object.fromEntries(fields.map((field) => [field.name, field.default ?? '']));
    const { data, setData, post, put, processing, errors, reset, clearErrors } = useForm(emptyRow);
    const [editing, setEditing] = useState(null);
    const [openGroup, setOpenGroup] = useState(() => (groups && groups.length > 0 ? groups[0].key : null));

    const changeSort = (key) => {
        const nextDirection = sort === key && direction === 'asc' ? 'desc' : 'asc';

        router.get(base, {
            ...(showingHidden ? { hidden: 1 } : {}),
            sort: key,
            direction: nextDirection,
        }, { preserveState: true, preserveScroll: true, replace: true });
    };

    const openCreate = () => {
        clearErrors();
        reset();
        setData(emptyRow);
        setEditing('new');
    };

    const openEdit = (row) => {
        clearErrors();
        setData(Object.fromEntries(fields.map((field) => [field.name, row[field.name] ?? ''])));
        setEditing(row);
    };

    const submit = (event) => {
        event.preventDefault();

        const options = {
            preserveScroll: true,
            onSuccess: () => {
                setEditing(null);
                reset();
            },
        };

        if (editing === 'new') {
            post(base, options);
        } else {
            put(`${base}/${editing.id}`, options);
        }
    };

    const hide = (row) => {
        const label = row.name ?? row.code ?? 'this record';

        if (window.confirm(`Block ${label}? It disappears from lists and forms but can be restored from the blocked view.`)) {
            router.delete(`${base}/${row.id}`, { preserveScroll: true });
        }
    };

    const restore = (row) => {
        router.post(`${base}/${row.id}/restore`, {}, { preserveScroll: true });
    };

    const renderHead = () => (
        <tr>
            {columns.map((column) => (
                <th key={column.label} className={column.className}>
                    {column.sortKey ? (
                        <button
                            type="button"
                            className={cx('ech-sort', sort === column.sortKey && 'is-active')}
                            onClick={() => changeSort(column.sortKey)}
                            title={`Sort by ${column.label.toLowerCase()}`}
                        >
                            {column.label}
                            <i
                                className={cx(
                                    'bi ms-1',
                                    sort !== column.sortKey
                                        ? 'bi-arrow-down-up'
                                        : direction === 'asc' ? 'bi-sort-down' : 'bi-sort-up',
                                )}
                            />
                        </button>
                    ) : column.label}
                </th>
            ))}
            <th>Status</th>
            <th className="text-end">Actions</th>
        </tr>
    );

    const renderRow = (row) => (
        <tr key={row.id} className={cx(!row.isActive && 'text-muted')}>
            {columns.map((column) => (
                <td key={column.label} className={column.className}>
                    {column.render(row)}
                </td>
            ))}
            <td>
                <span className={cx('ech-chip', row.isActive ? 'vacant' : 'duplicate')}>
                    {row.isActive ? 'Active' : 'Blocked'}
                </span>
            </td>
            <td className="text-end text-nowrap">
                <button type="button" className="btn btn-sm btn-outline-primary me-1" onClick={() => openEdit(row)}>
                    Edit
                </button>
                {row.isActive ? (
                    <button type="button" className="btn btn-sm btn-outline-danger" onClick={() => hide(row)}>
                        Block
                    </button>
                ) : (
                    <button type="button" className="btn btn-sm btn-outline-success" onClick={() => restore(row)}>
                        Restore
                    </button>
                )}
            </td>
        </tr>
    );

    return (
        <>
            <Head title={title} />
            <AppLayout
                title={title}
                subtitle={subtitle ?? `${rows.length} ${showingHidden ? 'record(s), including blocked' : 'active record(s)'}`}
                actions={
                    <div className="d-flex gap-2 no-print">
                        <Link
                            href={showingHidden ? base : `${base}?hidden=1`}
                            className={cx('btn btn-sm', showingHidden ? 'btn-outline-dark' : 'btn-outline-secondary')}
                        >
                            <i className={cx('bi me-1', showingHidden ? 'bi-eye' : 'bi-eye-slash')} />
                            {showingHidden ? 'Active only' : 'Show blocked'}
                        </Link>
                        <button type="button" className="btn btn-sm btn-primary" onClick={openCreate}>
                            <i className="bi bi-plus-lg me-1" />
                            {addLabel}
                        </button>
                    </div>
                }
            >
                {groups && groups.length > 0 ? (
                    <div className="ech-acc-list">
                        {groups.map((group) => (
                            <div className="ech-acc" key={group.key}>
                                <button
                                    type="button"
                                    className={cx('ech-acc-head', openGroup === group.key && 'is-open')}
                                    onClick={() => setOpenGroup((current) => (current === group.key ? null : group.key))}
                                    aria-expanded={openGroup === group.key}
                                >
                                    <span className="d-flex align-items-center gap-2 min-w-0">
                                        <i className={cx('bi', openGroup === group.key ? 'bi-chevron-down' : 'bi-chevron-right')} />
                                        <span className="fw-semibold text-truncate">{group.label}</span>
                                        {group.meta && <span className="text-muted small text-truncate">{group.meta}</span>}
                                    </span>
                                    <span className="badge bg-secondary-subtle text-secondary-emphasis">
                                        {group.rows.length} bed{group.rows.length === 1 ? '' : 's'}
                                    </span>
                                </button>

                                {openGroup === group.key && (
                                    <div className="ech-acc-body">
                                        <div className="ech-scroll-x">
                                            <table className="table table-sm table-hover mb-0 ech-table align-middle">
                                                <thead>{renderHead()}</thead>
                                                <tbody>
                                                    {group.rows.length === 0 && (
                                                        <tr>
                                                            <td colSpan={columns.length + 2} className="text-center text-muted py-3">
                                                                No beds in this ward.
                                                            </td>
                                                        </tr>
                                                    )}
                                                    {group.rows.map(renderRow)}
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                )}
                            </div>
                        ))}
                    </div>
                ) : (
                <div className="ech-card">
                    <div className="ech-scroll-x">
                        <table className="table table-sm table-hover mb-0 ech-table align-middle">
                            <thead>{renderHead()}</thead>
                            <tbody>
                                {rows.length === 0 && (
                                    <tr>
                                        <td colSpan={columns.length + 2} className="text-center text-muted py-4">
                                            {showingHidden ? 'Nothing here yet.' : `No active ${title.toLowerCase()}.`}
                                        </td>
                                    </tr>
                                )}
                                {rows.map(renderRow)}
                            </tbody>
                        </table>
                    </div>
                </div>
                )}

                {note && <p className="text-muted small mt-2 mb-0">{note}</p>}

                {editing && (
                    <div
                        className="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center p-3"
                        style={{ background: 'rgba(15,23,42,.55)', zIndex: 1080 }}
                        onClick={() => setEditing(null)}
                    >
                        <div
                            className="ech-card w-100"
                            style={{ maxWidth: 520, maxHeight: '90vh', overflow: 'auto' }}
                            onClick={(event) => event.stopPropagation()}
                        >
                            <div className="d-flex justify-content-between align-items-center border-bottom p-3">
                                <div className="fw-semibold">
                                    {editing === 'new' ? addLabel : `Edit ${editing.name ?? editing.code ?? ''}`}
                                </div>
                                <button type="button" className="btn btn-sm btn-outline-secondary" onClick={() => setEditing(null)}>
                                    <i className="bi bi-x-lg" />
                                </button>
                            </div>

                            <form onSubmit={submit} className="p-3" noValidate>
                                <div className="row g-2">
                                    {fields.map((field) => (
                                        <div key={field.name} className={`col-12 ${field.col ?? ''}`}>
                                            <label className="form-label small fw-semibold" htmlFor={`field-${field.name}`}>
                                                {field.label}
                                                {field.required && <span className="ech-required">*</span>}
                                            </label>

                                            {field.type === 'select' ? (
                                                <select
                                                    id={`field-${field.name}`}
                                                    className={cx('form-select', errors[field.name] && 'is-invalid')}
                                                    value={data[field.name] ?? ''}
                                                    onChange={(event) => setData(field.name, event.target.value)}
                                                >
                                                    <option value="">{field.placeholder ?? 'Select…'}</option>
                                                    {(field.options ?? []).map((option) => (
                                                        <option key={option.value} value={option.value}>{option.label}</option>
                                                    ))}
                                                </select>
                                            ) : field.type === 'textarea' ? (
                                                <textarea
                                                    id={`field-${field.name}`}
                                                    rows={3}
                                                    className={cx('form-control', errors[field.name] && 'is-invalid')}
                                                    placeholder={field.placeholder}
                                                    value={data[field.name] ?? ''}
                                                    onChange={(event) => setData(field.name, event.target.value)}
                                                />
                                            ) : (
                                                <input
                                                    id={`field-${field.name}`}
                                                    type={field.type ?? 'text'}
                                                    className={cx('form-control', errors[field.name] && 'is-invalid')}
                                                    placeholder={field.placeholder}
                                                    value={data[field.name] ?? ''}
                                                    onChange={(event) => setData(field.name, event.target.value)}
                                                />
                                            )}

                                            {errors[field.name]
                                                ? <div className="invalid-feedback d-block">{errors[field.name]}</div>
                                                : field.help && <div className="form-text">{field.help}</div>}
                                        </div>
                                    ))}
                                </div>

                                <div className="d-flex gap-2 mt-3">
                                    <button type="submit" className="btn btn-primary flex-grow-1" disabled={processing}>
                                        {processing ? 'Saving…' : editing === 'new' ? addLabel : 'Save changes'}
                                    </button>
                                    <button type="button" className="btn btn-outline-secondary" onClick={() => setEditing(null)}>
                                        Cancel
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                )}
            </AppLayout>
        </>
    );
}
