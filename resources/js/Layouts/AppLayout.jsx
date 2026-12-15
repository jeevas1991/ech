import { Link, router, useForm, usePage } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import { cx } from '../lib/format';

const EMPTY_PASSWORD = {
    current_password: '',
    password: '',
    password_confirmation: '',
};

/** Self-service password change, available to every signed-in user. */
function PasswordModal({ onClose }) {
    const { data, setData, post, processing, errors, reset } = useForm(EMPTY_PASSWORD);

    const submit = (event) => {
        event.preventDefault();

        post('/password', {
            preserveScroll: true,
            onSuccess: () => {
                reset();
                onClose();
            },
        });
    };

    return (
        <div
            className="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center p-3"
            style={{ background: 'rgba(15,23,42,.55)', zIndex: 1080 }}
            onClick={onClose}
        >
            <div
                className="ech-card w-100"
                style={{ maxWidth: 440, maxHeight: '90vh', overflow: 'auto' }}
                onClick={(event) => event.stopPropagation()}
            >
                <div className="d-flex justify-content-between align-items-center border-bottom p-3">
                    <div className="fw-semibold">Change password</div>
                    <button type="button" className="btn btn-sm btn-outline-secondary" onClick={onClose} aria-label="Close">
                        <i className="bi bi-x-lg" />
                    </button>
                </div>

                <form onSubmit={submit} className="p-3" noValidate>
                    <div className="mb-3">
                        <label className="form-label small fw-semibold" htmlFor="current_password">Current password</label>
                        <input
                            id="current_password"
                            type="password"
                            autoComplete="current-password"
                            className={cx('form-control', errors.current_password && 'is-invalid')}
                            value={data.current_password}
                            onChange={(event) => setData('current_password', event.target.value)}
                        />
                        {errors.current_password && <div className="invalid-feedback">{errors.current_password}</div>}
                    </div>

                    <div className="mb-3">
                        <label className="form-label small fw-semibold" htmlFor="new_password">New password</label>
                        <input
                            id="new_password"
                            type="password"
                            autoComplete="new-password"
                            className={cx('form-control', errors.password && 'is-invalid')}
                            value={data.password}
                            onChange={(event) => setData('password', event.target.value)}
                        />
                        {errors.password
                            ? <div className="invalid-feedback">{errors.password}</div>
                            : <div className="form-text">At least 8 characters.</div>}
                    </div>

                    <div className="mb-3">
                        <label className="form-label small fw-semibold" htmlFor="password_confirmation">Confirm new password</label>
                        <input
                            id="password_confirmation"
                            type="password"
                            autoComplete="new-password"
                            className="form-control"
                            value={data.password_confirmation}
                            onChange={(event) => setData('password_confirmation', event.target.value)}
                        />
                    </div>

                    <div className="d-flex gap-2">
                        <button type="submit" className="btn btn-primary flex-grow-1" disabled={processing}>
                            {processing ? 'Saving…' : 'Update password'}
                        </button>
                        <button type="button" className="btn btn-outline-secondary" onClick={onClose}>Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    );
}

const HOME_NAV = { href: '/', label: 'Home', icon: 'bi-grid-1x2', permission: null, exact: true };

const ADMISSION_NAV = [
    { href: '/admissions/create', label: 'New Admission', permission: 'admissions.create', exact: true },
    { href: '/admissions/list', label: 'Admission List', permission: 'admissions.view', exact: true },
    { href: '/patients', label: 'Patients', permission: 'admissions.view' },
    { href: '/discharges', label: 'Discharge Initiation', permission: 'admissions.view' },
    { href: '/reports/admissions', label: 'Admission Report', permission: 'reports.view' },
    { href: '/reports/discharges', label: 'Discharge Report', permission: 'reports.view' },
];

const TV_NAV = [
    { href: '/tv/sw', label: 'SW TV', permission: 'tv.view' },
    { href: '/tv/tetra', label: 'Tetra TV', permission: 'tv.view' },
    { href: '/tv/icu-1', label: 'ICU 1 TV', permission: 'tv.view' },
    { href: '/tv/icu-2', label: 'ICU 2 TV', permission: 'tv.view' },
    { href: '/tv/icu-3', label: 'ICU 3 TV', permission: 'tv.view' },
    { href: '/tv/ds-vip', label: 'DS and VIP TV', permission: 'tv.view' },
];

const MASTERS_NAV = [
    { href: '/masters/wards', label: 'Wards', permission: 'masters.manage' },
    { href: '/masters/beds', label: 'Ward Beds', permission: 'masters.manage' },
    { href: '/masters/departments', label: 'Departments', permission: 'masters.manage' },
    { href: '/masters/specialities', label: 'Specialities', permission: 'masters.manage' },
    { href: '/masters/consultants', label: 'Consultant', permission: 'masters.manage' },
    { href: '/masters/payment-modes', label: 'Payment modes', permission: 'masters.manage' },
    { href: '/masters/marketing-persons', label: 'Marketing Persons', permission: 'masters.manage' },
    { href: '/masters/lookups', label: 'Lookup lists', permission: 'masters.manage' },
];

const SETTINGS_NAV = [
    { href: '/users', label: 'Users & Access', permission: 'users.manage' },
    { href: '/audit', label: 'Activity Log', permission: 'audit.view' },
];

const GROUPS = [
    { key: 'admissions', label: 'Admissions', icon: 'bi-folder2-open', items: ADMISSION_NAV, paths: ['/admissions', '/discharges', '/reports', '/patients'] },
    { key: 'boards', label: 'Wall boards', icon: 'bi-tv', items: TV_NAV, paths: ['/tv'] },
    { key: 'masters', label: 'Masters', icon: 'bi-database', items: MASTERS_NAV, paths: ['/masters'] },
    { key: 'settings', label: 'Settings', icon: 'bi-gear', items: SETTINGS_NAV, paths: ['/users', '/audit'] },
];

export default function AppLayout({ title, subtitle, actions, children, fluid = false }) {
    const { auth, flash, app } = usePage().props;
    const user = auth?.user;
    const permissions = user?.permissions ?? [];
    const url = usePage().url;
    const [menuOpen, setMenuOpen] = useState(false);
    const [userMenu, setUserMenu] = useState(false);
    const [passwordOpen, setPasswordOpen] = useState(false);
    const [collapsed, setCollapsed] = useState(
        () => typeof window !== 'undefined' && window.localStorage.getItem('ech.sidebar.collapsed') === '1',
    );

    /** The group that owns the current page — the only one kept expanded. */
    const activeGroup = GROUPS.find((group) => group.paths.some((path) => url.startsWith(path)))?.key ?? null;
    const [openGroup, setOpenGroup] = useState(activeGroup);

    const can = (permission) => !permission || permissions.includes(permission);

    useEffect(() => {
        window.localStorage.setItem('ech.sidebar.collapsed', collapsed ? '1' : '0');
    }, [collapsed]);

    /** Collapsed mode is desktop-only; the mobile drawer always shows labels. */
    const toggleCollapsed = () => setCollapsed((current) => !current);

    useEffect(() => {
        setMenuOpen(false);
        setUserMenu(false);
    }, [url]);

    /** Navigation re-collapses everything except the page you landed on. */
    useEffect(() => {
        setOpenGroup(activeGroup);
    }, [url, activeGroup]);

    useEffect(() => {
        if (!flash?.success && !flash?.error) {
            return undefined;
        }

        const timer = window.setTimeout(() => router.reload({ only: ['flash'] }), 6000);

        return () => window.clearTimeout(timer);
    }, [flash?.success, flash?.error]);

    const isActive = (item) => (item.exact ? url === item.href : url.startsWith(item.href));

    const renderGroup = (group) => {
        const visibleItems = group.items.filter((item) => can(item.permission));

        if (visibleItems.length === 0) {
            return null;
        }

        const open = openGroup === group.key;
        const current = group.paths.some((path) => url.startsWith(path));

        return (
            <div key={group.key} className="ech-nav-block">
                <button
                    type="button"
                    className={cx('ech-nav-parent', current && 'is-current', open && 'is-open')}
                    onClick={() => {
                        if (collapsed) {
                            setCollapsed(false);
                            setOpenGroup(group.key);

                            return;
                        }

                        setOpenGroup((currentlyOpen) => (currentlyOpen === group.key ? null : group.key));
                    }}
                    aria-expanded={!collapsed && open}
                    aria-controls={`nav-${group.key}`}
                    aria-label={collapsed ? group.label : undefined}
                    title={collapsed ? group.label : undefined}
                    data-tip={collapsed ? group.label : undefined}
                >
                    <i className={`bi ${group.icon}`} />
                    <span>{group.label}</span>
                    <i className={cx('bi ms-auto', open ? 'bi-chevron-down' : 'bi-chevron-right')} />
                </button>

                {open && (
                    <div className="ech-nav-children" id={`nav-${group.key}`}>
                        {visibleItems.map((item) => (
                            <Link
                                key={item.href}
                                href={item.href}
                                className={cx('ech-nav-link sub', isActive(item) && 'active')}
                            >
                                <span>{item.label}</span>
                            </Link>
                        ))}
                    </div>
                )}
            </div>
        );
    };

    const renderLink = (item) => {
        if (!can(item.permission)) {
            return null;
        }

        return (
            <Link
                key={item.href}
                href={item.href}
                className={cx('ech-nav-link', isActive(item) && 'active')}
                aria-label={collapsed ? item.label : undefined}
                title={collapsed ? item.label : undefined}
                data-tip={collapsed ? item.label : undefined}
            >
                <i className={`bi ${item.icon}`} />
                <span>{item.label}</span>
            </Link>
        );
    };

    return (
        <div className={cx('ech-shell', collapsed && 'is-collapsed')}>
            {menuOpen && <div className="ech-backdrop d-lg-none" onClick={() => setMenuOpen(false)} />}

            <aside className={cx('ech-sidebar', menuOpen && 'open')}>
                <div className="d-flex align-items-start justify-content-between mb-4">
                    <div>
                        <img src="/images/mark.png" alt="" className="ech-sidebar-mark" />
                        <img src="/images/logo-white.png" alt="East Coast Hospitals" className="ech-logo" />
                        <div className="brand-tagline mt-2">Hospital IP board</div>
                    </div>
                    <button
                        type="button"
                        className="btn btn-sm btn-outline-light d-lg-none"
                        onClick={() => setMenuOpen(false)}
                        aria-label="Close menu"
                    >
                        <i className="bi bi-x-lg" />
                    </button>
                </div>

                <nav className="flex-grow-1 overflow-auto">
                    {renderLink(HOME_NAV)}
                    {GROUPS.map(renderGroup)}
                </nav>

                <div className="mt-3 pt-3 border-top border-secondary-subtle small text-secondary-emphasis">
                    <div className="d-flex align-items-center gap-2">
                        <i
                            className="bi bi-person-circle fs-5"
                            title={collapsed ? `${user?.name} · ${user?.roles?.join(', ') || 'no role'}` : undefined}
                        />
                        <div className="text-truncate ech-sidebar-user">
                            <div className="text-white-50 text-truncate">{user?.name}</div>
                            <div className="text-uppercase" style={{ fontSize: '0.66rem', letterSpacing: '0.08em' }}>
                                {user?.roles?.join(', ') || 'no role'}
                            </div>
                        </div>
                    </div>
                </div>
            </aside>

            <div className="ech-main">
                <header className="ech-topbar">
                    <button
                        type="button"
                        className="btn btn-sm btn-outline-secondary d-none d-lg-inline-flex"
                        onClick={toggleCollapsed}
                        aria-label={collapsed ? 'Expand menu' : 'Collapse menu'}
                        aria-pressed={collapsed}
                        title={collapsed ? 'Expand menu' : 'Collapse menu'}
                        data-testid="sidebar-toggle"
                    >
                        <i className={cx('bi', collapsed ? 'bi-chevron-double-right' : 'bi-chevron-double-left')} />
                    </button>

                    <button
                        type="button"
                        className="btn btn-sm btn-outline-secondary d-lg-none"
                        onClick={() => setMenuOpen(true)}
                        aria-label="Open menu"
                    >
                        <i className="bi bi-list" />
                    </button>

                    <img src="/images/mark.png" alt="" className="ech-mark d-lg-none" />

                    <div className="flex-grow-1 min-w-0">
                        <div className="fw-bold text-truncate">{title}</div>
                        {subtitle && <div className="text-muted small text-truncate">{subtitle}</div>}
                    </div>

                    <div className="d-flex align-items-center gap-2">
                        {actions}
                        {url !== '/' && (
                            <button
                                type="button"
                                className="btn btn-sm btn-outline-secondary"
                                onClick={() => (window.history.length > 1 ? window.history.back() : router.visit('/'))}
                                aria-label="Back"
                                title="Go back"
                            >
                                <i className="bi bi-arrow-left" />
                                <span className="d-none d-sm-inline ms-1">Back</span>
                            </button>
                        )}
                        <div className="position-relative">
                            <button
                                type="button"
                                className="btn btn-sm btn-outline-secondary"
                                onClick={() => setUserMenu((open) => !open)}
                            >
                                <i className="bi bi-person-circle me-1" />
                                <span className="d-none d-sm-inline">{user?.username}</span>
                            </button>
                            {userMenu && (
                                <div className="position-absolute end-0 mt-1 bg-white border rounded-3 shadow-sm p-2" style={{ zIndex: 1050, minWidth: 200 }}>
                                    <div className="px-2 py-1 small text-muted">{user?.designation || 'Signed in'}</div>
                                    <Link href="/audit" className="dropdown-item small rounded px-2 py-1 d-block text-decoration-none text-dark" onClick={() => setUserMenu(false)}>
                                        Activity log
                                    </Link>
                                    <button
                                        type="button"
                                        className="dropdown-item small rounded px-2 py-1 d-block w-100 text-start text-decoration-none text-dark"
                                        onClick={() => {
                                            setUserMenu(false);
                                            setPasswordOpen(true);
                                        }}
                                    >
                                        Change password
                                    </button>
                                    <button
                                        type="button"
                                        className="btn btn-sm btn-outline-danger w-100 mt-1"
                                        onClick={() => router.post('/logout')}
                                    >
                                        Sign out
                                    </button>
                                </div>
                            )}
                        </div>
                    </div>
                </header>

                {(flash?.success || flash?.error) && (
                    <div className="px-3 pt-3">
                        <div className={cx('alert py-2 mb-0', flash.success ? 'alert-success' : 'alert-danger')}>
                            {flash.success || flash.error}
                        </div>
                    </div>
                )}

                <main className={cx('ech-content', fluid && 'p-0')}>{children}</main>
            </div>

            {passwordOpen && <PasswordModal onClose={() => setPasswordOpen(false)} />}
        </div>
    );
}
