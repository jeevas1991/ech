import { Head, router, useForm } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '../../Layouts/AppLayout';
import { cx } from '../../lib/format';

export default function Lookups({ resources }) {
    const [active, setActive] = useState(resources[0]?.key ?? '');
    const [editing, setEditing] = useState(null);

    const current = resources.find((resource) => resource.key === active) ?? resources[0];
    const { data, setData, post, put, processing, errors, reset, clearErrors } = useForm({
        code: '',
        name: '',
        sort_order: 0,
    });

    const openCreate = () => {
        clearErrors();
        reset();
        setEditing('new');
    };

    const openEdit = (row) => {
        clearErrors();
        setData({ code: row.code, name: row.name, sort_order: row.sort_order });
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
            post(`/masters/lookups/${current.key}`, options);
        } else {
            put(`/masters/lookups/${current.key}/${editing.id}`, options);
        }
    };

    const hide = (row) => {
        if (window.confirm(`Block ${row.name}? Existing records that use it stay intact.`)) {
            router.delete(`/masters/lookups/${current.key}/${row.id}`, { preserveScroll: true });
        }
    };

    const restore = (row) => {
        router.post(`/masters/lookups/${current.key}/${row.id}/restore`, {}, { preserveScroll: true });
    };

    return (
        <>
            <Head title="Lookup Lists" />
            <AppLayout
                title="Lookup Lists"
                subtitle="Small code/name lists used by encounters and admissions"
                actions={
                    <button type="button" className="btn btn-sm btn-primary" onClick={openCreate}>
                        <i className="bi bi-plus-lg me-1" />
                        Add {current?.label.toLowerCase()}
                    </button>
                }
            >
                <ul className="nav nav-pills ech-form-tabs flex-wrap gap-1 mb-3">
                    {resources.map((resource) => (
                        <li className="nav-item" key={resource.key}>
                            <button
                                type="button"
                                className={cx('nav-link', active === resource.key && 'active')}
                                onClick={() => {
                                    setActive(resource.key);
                                    setEditing(null);
                                }}
                            >
                                {resource.label}
                                <span className="ms-1 small opacity-75">{resource.rows.filter((row) => row.is_active).length}</span>
                            </button>
                        </li>
                    ))}
                </ul>

                <div className="ech-card">
                    <div className="ech-scroll-x">
                        <table className="table table-sm table-hover mb-0 ech-table align-middle">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Name</th>
                                    <th>Sort</th>
                                    <th>Status</th>
                                    <th className="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                {current?.rows.length === 0 && (
                                    <tr>
                                        <td colSpan={5} className="text-center text-muted py-4">
                                            No {current.label.toLowerCase()} defined yet.
                                        </td>
                                    </tr>
                                )}
                                {current?.rows.map((row) => (
                                    <tr key={row.id} className={cx(!row.is_active && 'text-muted')}>
                                        <td className="font-monospace fw-semibold">{row.code}</td>
                                        <td>{row.name}</td>
                                        <td>{row.sort_order}</td>
                                        <td>
                                            <span className={cx('ech-chip', row.is_active ? 'vacant' : 'duplicate')}>
                                                {row.is_active ? 'Active' : 'Blocked'}
                                            </span>
                                        </td>
                                        <td className="text-end text-nowrap">
                                            <button type="button" className="btn btn-sm btn-outline-primary me-1" onClick={() => openEdit(row)}>
                                                Edit
                                            </button>
                                            {row.is_active ? (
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
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>

                {editing && (
                    <div
                        className="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center p-3"
                        style={{ background: 'rgba(15,23,42,.55)', zIndex: 1080 }}
                        onClick={() => setEditing(null)}
                    >
                        <div
                            className="ech-card w-100"
                            style={{ maxWidth: 480, maxHeight: '90vh', overflow: 'auto' }}
                            onClick={(event) => event.stopPropagation()}
                        >
                            <div className="d-flex justify-content-between align-items-center border-bottom p-3">
                                <div className="fw-semibold">
                                    {editing === 'new' ? `Add ${current.label.toLowerCase()}` : `Edit ${editing.name}`}
                                </div>
                                <button type="button" className="btn btn-sm btn-outline-secondary" onClick={() => setEditing(null)}>
                                    <i className="bi bi-x-lg" />
                                </button>
                            </div>

                            <form onSubmit={submit} className="p-3" noValidate>
                                <div className="row g-2">
                                    <div className="col-5">
                                        <label className="form-label small fw-semibold" htmlFor="lookup-code">
                                            Code <span className="ech-required">*</span>
                                        </label>
                                        <input
                                            id="lookup-code"
                                            className={cx('form-control', errors.code && 'is-invalid')}
                                            value={data.code}
                                            onChange={(event) => setData('code', event.target.value.toUpperCase())}
                                        />
                                        {errors.code && <div className="invalid-feedback">{errors.code}</div>}
                                    </div>
                                    <div className="col-7">
                                        <label className="form-label small fw-semibold" htmlFor="lookup-name">
                                            Name <span className="ech-required">*</span>
                                        </label>
                                        <input
                                            id="lookup-name"
                                            className={cx('form-control', errors.name && 'is-invalid')}
                                            value={data.name}
                                            onChange={(event) => setData('name', event.target.value)}
                                        />
                                        {errors.name && <div className="invalid-feedback">{errors.name}</div>}
                                    </div>
                                    <div className="col-5">
                                        <label className="form-label small fw-semibold" htmlFor="lookup-sort">Sort order</label>
                                        <input
                                            id="lookup-sort"
                                            type="number"
                                            className={cx('form-control', errors.sort_order && 'is-invalid')}
                                            value={data.sort_order}
                                            onChange={(event) => setData('sort_order', Number(event.target.value))}
                                        />
                                        {errors.sort_order && <div className="invalid-feedback">{errors.sort_order}</div>}
                                    </div>
                                </div>

                                <div className="d-flex gap-2 mt-3">
                                    <button type="submit" className="btn btn-primary" disabled={processing}>
                                        {processing ? 'Saving…' : 'Save'}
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
