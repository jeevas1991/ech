import { Head, router, useForm } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import AppLayout from '../../Layouts/AppLayout';
import { cx } from '../../lib/format';

const EMPTY = {
    name: '',
    username: '',
    employee_code: '',
    designation: '',
    hospital_id: '',
    email: '',
    role: 'front_desk',
    password: '',
    is_active: true,
};

/** Stable comparison of { role: [permissions] } regardless of array order. */
function normalise(matrix) {
    return Object.fromEntries(
        Object.entries(matrix)
            .map(([role, permissions]) => [role, [...permissions].sort()])
            .sort(([a], [b]) => a.localeCompare(b)),
    );
}

function Modal({ title, onClose, children }) {
    return (
        <div
            className="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center p-3"
            style={{ background: 'rgba(15,23,42,.55)', zIndex: 1080 }}
            onClick={onClose}
        >
            <div className="ech-card w-100" style={{ maxWidth: 560, maxHeight: '90vh', overflow: 'auto' }} onClick={(event) => event.stopPropagation()}>
                <div className="d-flex justify-content-between align-items-center border-bottom p-3">
                    <div className="fw-semibold">{title}</div>
                    <button type="button" className="btn btn-sm btn-outline-secondary" onClick={onClose}>
                        <i className="bi bi-x-lg" />
                    </button>
                </div>
                <div className="p-3">{children}</div>
            </div>
        </div>
    );
}

export default function UsersIndex({ users, roles, permissionNames, protectedRole, hospitals = [] }) {
    const [editing, setEditing] = useState(null);

    const roleNames = roles.map((role) => role.name);
    const savedMatrix = Object.fromEntries(roles.map((role) => [role.name, role.permissions]));
    const [draftMatrix, setDraftMatrix] = useState(savedMatrix);

    const roleForm = useForm({ name: '', clone_from: '' });
    const permissionForm = useForm({ name: '' });

    const { data, setData, post, put, processing, errors, reset, clearErrors } = useForm(EMPTY);

    useEffect(() => {
        setDraftMatrix(Object.fromEntries(roles.map((role) => [role.name, role.permissions])));
    }, [roles]);

    const matrixDirty = JSON.stringify(normalise(draftMatrix)) !== JSON.stringify(normalise(savedMatrix));

    const togglePermission = (roleName, permission) => {
        if (roleName === protectedRole) {
            return;
        }

        setDraftMatrix((current) => {
            const granted = current[roleName] ?? [];
            const next = granted.includes(permission)
                ? granted.filter((item) => item !== permission)
                : [...granted, permission];

            return { ...current, [roleName]: next };
        });
    };

    const saveMatrix = () => {
        router.put('/roles/permissions', { matrix: draftMatrix }, { preserveScroll: true });
    };

    const addRole = (event) => {
        event.preventDefault();
        roleForm.post('/roles', { preserveScroll: true, onSuccess: () => roleForm.reset() });
    };

    const addPermission = (event) => {
        event.preventDefault();
        permissionForm.post('/permissions', { preserveScroll: true, onSuccess: () => permissionForm.reset() });
    };

    const openCreate = () => {
        clearErrors();
        reset();
        setData(EMPTY);
        setEditing('new');
    };

    const openEdit = (user) => {
        clearErrors();
        setData({
            name: user.name,
            username: user.username,
            employee_code: user.employeeCode ?? '',
            designation: user.designation ?? '',
            hospital_id: user.hospitalId ? String(user.hospitalId) : '',
            email: user.email ?? '',
            role: user.role ?? 'viewer',
            password: '',
            is_active: user.isActive,
        });
        setEditing(user);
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
            post('/users', options);
        } else {
            put(`/users/${editing.id}`, options);
        }
    };

    const deactivate = (user) => {
        if (window.confirm(`Deactivate ${user.username}? They will not be able to sign in.`)) {
            router.delete(`/users/${user.id}`, { preserveScroll: true });
        }
    };

    return (
        <>
            <Head title="Users & Access" />
            <AppLayout
                title="Users & Access"
                subtitle={`${users.length} account(s) · ${roles.length} role(s)`}
                actions={
                    <button type="button" className="btn btn-sm btn-primary" onClick={openCreate}>
                        <i className="bi bi-person-plus me-1" />
                        New user
                    </button>
                }
            >
                <div className="ech-card">
                    <div className="ech-scroll-x">
                        <table className="table table-sm table-hover mb-0 ech-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Username</th>
                                    <th>Role</th>
                                    <th>Designation</th>
                                    <th>Last login</th>
                                    <th>Status</th>
                                    <th />
                                </tr>
                            </thead>
                            <tbody>
                                {users.map((user) => (
                                    <tr key={user.id}>
                                        <td className="fw-semibold">{user.name}</td>
                                        <td>{user.username}</td>
                                        <td><span className="badge bg-secondary-subtle text-secondary-emphasis">{user.role ?? 'none'}</span></td>
                                        <td>{user.designation ?? '—'}</td>
                                        <td className="text-nowrap">{user.lastLoginAt ?? 'never'}</td>
                                        <td>
                                            <span className={cx('ech-chip', user.isActive ? 'vacant' : 'duplicate')}>
                                                {user.isActive ? 'Active' : 'Disabled'}
                                            </span>
                                        </td>
                                        <td className="text-end text-nowrap">
                                            <button type="button" className="btn btn-sm btn-outline-primary me-1" onClick={() => openEdit(user)}>
                                                Edit
                                            </button>
                                            {user.isActive && (
                                                <button type="button" className="btn btn-sm btn-outline-danger" onClick={() => deactivate(user)}>
                                                    Disable
                                                </button>
                                            )}
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>

                <div className="row g-3 mt-1">
                    <div className="col-12 col-lg-6">
                        <form onSubmit={addRole} className="ech-card p-3 h-100">
                            <div className="fw-semibold small text-uppercase text-muted mb-2">Add role</div>
                            <div className="row g-2 align-items-end">
                                <div className="col-12 col-sm-5">
                                    <label className="form-label small fw-semibold mb-1">Role name</label>
                                    <input
                                        className={cx('form-control form-control-sm', roleForm.errors.name && 'is-invalid')}
                                        placeholder="e.g. billing"
                                        value={roleForm.data.name}
                                        onChange={(event) => roleForm.setData('name', event.target.value)}
                                    />
                                    {roleForm.errors.name && <div className="invalid-feedback">{roleForm.errors.name}</div>}
                                </div>
                                <div className="col-12 col-sm-4">
                                    <label className="form-label small fw-semibold mb-1">Copy permissions from</label>
                                    <select
                                        className="form-select form-select-sm"
                                        value={roleForm.data.clone_from}
                                        onChange={(event) => roleForm.setData('clone_from', event.target.value)}
                                    >
                                        <option value="">Start empty</option>
                                        {roleNames.map((role) => (
                                            <option key={role} value={role}>{role}</option>
                                        ))}
                                    </select>
                                </div>
                                <div className="col-12 col-sm-3">
                                    <button type="submit" className="btn btn-sm btn-primary w-100" disabled={roleForm.processing}>
                                        Add role
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div className="col-12 col-lg-6">
                        <form onSubmit={addPermission} className="ech-card p-3 h-100">
                            <div className="fw-semibold small text-uppercase text-muted mb-2">Add permission</div>
                            <div className="row g-2 align-items-end">
                                <div className="col-12 col-sm-8">
                                    <label className="form-label small fw-semibold mb-1">Permission name</label>
                                    <input
                                        className={cx('form-control form-control-sm font-monospace', permissionForm.errors.name && 'is-invalid')}
                                        placeholder="e.g. reports.export"
                                        value={permissionForm.data.name}
                                        onChange={(event) => permissionForm.setData('name', event.target.value.toLowerCase())}
                                    />
                                    {permissionForm.errors.name && <div className="invalid-feedback">{permissionForm.errors.name}</div>}
                                </div>
                                <div className="col-12 col-sm-4">
                                    <button type="submit" className="btn btn-sm btn-primary w-100" disabled={permissionForm.processing}>
                                        Add permission
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div className="ech-card mt-3">
                    <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3 border-bottom">
                        <div>
                            <div className="fw-semibold">Role permission matrix</div>
                            <div className="text-muted small">
                                Tick what each role may do. The <code>{protectedRole}</code> role always keeps every
                                permission.
                            </div>
                        </div>
                        <button
                            type="button"
                            className="btn btn-sm btn-primary"
                            disabled={!matrixDirty}
                            onClick={saveMatrix}
                        >
                            <i className="bi bi-check2-circle me-1" />
                            {matrixDirty ? 'Save permissions' : 'Saved'}
                        </button>
                    </div>

                    <div className="ech-scroll-x">
                        <table className="table table-sm mb-0 ech-table align-middle">
                            <thead>
                                <tr>
                                    <th style={{ minWidth: 220 }}>Permission</th>
                                    {roles.map((role) => (
                                        <th key={role.name} className="text-center">
                                            <div>{role.name}</div>
                                            <div className="fw-normal text-muted" style={{ fontSize: '0.66rem' }}>
                                                {role.userCount} user{role.userCount === 1 ? '' : 's'}
                                            </div>
                                        </th>
                                    ))}
                                </tr>
                            </thead>
                            <tbody>
                                {permissionNames.map((permission) => (
                                    <tr key={permission}>
                                        <td className="font-monospace small">{permission}</td>
                                        {roles.map((role) => {
                                            const isProtected = role.name === protectedRole;
                                            const checked = isProtected || (draftMatrix[role.name] ?? []).includes(permission);

                                            return (
                                                <td key={role.name} className="text-center">
                                                    <input
                                                        type="checkbox"
                                                        className="form-check-input"
                                                        checked={checked}
                                                        disabled={isProtected}
                                                        title={isProtected ? 'Admin always has every permission' : undefined}
                                                        onChange={() => togglePermission(role.name, permission)}
                                                    />
                                                </td>
                                            );
                                        })}
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>

                {editing && (
                    <Modal title={editing === 'new' ? 'New user' : `Edit ${editing.username}`} onClose={() => setEditing(null)}>
                        <form onSubmit={submit} noValidate>
                            <div className="row g-2">
                                <div className="col-12">
                                    <label className="form-label small fw-semibold">Full name</label>
                                    <input className={`form-control ${errors.name ? 'is-invalid' : ''}`} value={data.name} onChange={(event) => setData('name', event.target.value)} required />
                                    {errors.name && <div className="invalid-feedback">{errors.name}</div>}
                                </div>
                                <div className="col-12 col-sm-6">
                                    <label className="form-label small fw-semibold">Username</label>
                                    <input className={`form-control ${errors.username ? 'is-invalid' : ''}`} value={data.username} onChange={(event) => setData('username', event.target.value)} required />
                                    {errors.username && <div className="invalid-feedback">{errors.username}</div>}
                                </div>
                                <div className="col-12 col-sm-6">
                                    <label className="form-label small fw-semibold">Employee code</label>
                                    <input className="form-control" value={data.employee_code} onChange={(event) => setData('employee_code', event.target.value)} />
                                </div>
                                <div className="col-12 col-sm-6">
                                    <label className="form-label small fw-semibold">Designation</label>
                                    <input className="form-control" value={data.designation} onChange={(event) => setData('designation', event.target.value)} />
                                </div>
                                <div className="col-12 col-sm-6">
                                    <label className="form-label small fw-semibold">Email</label>
                                    <input type="email" className={`form-control ${errors.email ? 'is-invalid' : ''}`} value={data.email} onChange={(event) => setData('email', event.target.value)} />
                                    {errors.email && <div className="invalid-feedback">{errors.email}</div>}
                                </div>
                                <div className="col-12 col-sm-6">
                                                                        <div className="col-12 col-sm-6">
                                        <label className="form-label small fw-semibold">Hospital</label>
                                        <select className="form-select" value={data.hospital_id ?? ''} onChange={(event) => setData('hospital_id', event.target.value)}>
                                            <option value="">Default hospital</option>
                                            {hospitals.map((hospital) => (
                                                <option key={hospital.id} value={hospital.id}>{hospital.code} — {hospital.name}</option>
                                            ))}
                                        </select>
                                    </div>
<label className="form-label small fw-semibold">Role</label>
                                    <select className="form-select" value={data.role} onChange={(event) => setData('role', event.target.value)}>
                                        {roleNames.map((role) => <option key={role} value={role}>{role}</option>)}
                                    </select>
                                </div>
                                <div className="col-12 col-sm-6">
                                    <label className="form-label small fw-semibold">
                                        Password {editing !== 'new' && <span className="text-muted fw-normal">(leave blank to keep)</span>}
                                    </label>
                                    <input type="password" className={`form-control ${errors.password ? 'is-invalid' : ''}`} value={data.password} onChange={(event) => setData('password', event.target.value)} autoComplete="new-password" />
                                    {errors.password && <div className="invalid-feedback">{errors.password}</div>}
                                </div>
                                <div className="col-12">
                                    <div className="form-check form-switch">
                                        <input id="is_active" type="checkbox" className="form-check-input" checked={data.is_active} onChange={(event) => setData('is_active', event.target.checked)} />
                                        <label className="form-check-label small" htmlFor="is_active">Account is active</label>
                                    </div>
                                </div>
                            </div>

                            <div className="d-flex gap-2 mt-3">
                                <button type="submit" className="btn btn-primary flex-grow-1" disabled={processing}>
                                    {editing === 'new' ? 'Create account' : 'Save changes'}
                                </button>
                                <button type="button" className="btn btn-outline-secondary" onClick={() => setEditing(null)}>Cancel</button>
                            </div>
                        </form>
                    </Modal>
                )}
            </AppLayout>
        </>
    );
}
