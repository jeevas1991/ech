import { Head, Link, router, useForm } from '@inertiajs/react';
import AppLayout from '../../Layouts/AppLayout';

export default function AuditIndex({ logs, filters, actions }) {
    const { data, setData, get, processing } = useForm({
        action: filters.action ?? '',
        user: filters.user ?? '',
    });

    const submit = (event) => {
        event.preventDefault();
        get('/audit', { preserveState: true, replace: true });
    };

    return (
        <>
            <Head title="Activity Log" />
            <AppLayout title="Activity Log" subtitle={`${logs.total} recorded action(s)`}>
                <form onSubmit={submit} className="ech-card p-3 mb-3">
                    <div className="row g-2 align-items-end">
                        <div className="col-6 col-sm-4">
                            <label className="form-label small fw-semibold mb-1">Action</label>
                            <select className="form-select form-select-sm" value={data.action} onChange={(event) => setData('action', event.target.value)}>
                                <option value="">All actions</option>
                                {actions.map((action) => <option key={action} value={action}>{action}</option>)}
                            </select>
                        </div>
                        <div className="col-6 col-sm-4">
                            <label className="form-label small fw-semibold mb-1">Username</label>
                            <input className="form-control form-control-sm" value={data.user} onChange={(event) => setData('user', event.target.value)} />
                        </div>
                        <div className="col-12 col-sm-4">
                            <button type="submit" className="btn btn-sm btn-primary" disabled={processing}>Filter</button>
                        </div>
                    </div>
                </form>

                <div className="ech-card">
                    <div className="ech-scroll-x">
                        <table className="table table-sm table-hover mb-0 ech-table">
                            <thead>
                                <tr><th>When</th><th>User</th><th>Action</th><th>Subject</th><th>Details</th><th>IP</th></tr>
                            </thead>
                            <tbody>
                                {logs.data.length === 0 && (
                                    <tr><td colSpan={6} className="text-center text-muted py-4">No activity recorded yet.</td></tr>
                                )}
                                {logs.data.map((log) => (
                                    <tr key={log.id}>
                                        <td className="text-nowrap">{log.at}</td>
                                        <td className="fw-semibold">{log.user}</td>
                                        <td><code className="small">{log.action}</code></td>
                                        <td className="text-nowrap">{log.subject}</td>
                                        <td className="small text-muted">
                                            {log.meta ? Object.entries(log.meta).map(([key, value]) => `${key}: ${value ?? '—'}`).join(', ') : '—'}
                                        </td>
                                        <td className="text-nowrap small">{log.ip}</td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>

                <div className="d-flex flex-wrap gap-1 mt-3">
                    {logs.links.map((link, index) => (
                        link.url ? (
                            <Link
                                key={index}
                                href={link.url}
                                className={`btn btn-sm ${link.active ? 'btn-primary' : 'btn-outline-secondary'}`}
                                dangerouslySetInnerHTML={{ __html: link.label }}
                                preserveScroll
                            />
                        ) : (
                            <span key={index} className="btn btn-sm btn-outline-secondary disabled" dangerouslySetInnerHTML={{ __html: link.label }} />
                        )
                    ))}
                </div>
            </AppLayout>
        </>
    );
}
