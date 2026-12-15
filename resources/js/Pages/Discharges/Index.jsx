import { Head, router, usePage } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '../../Layouts/AppLayout';
import FormTabs from '../../Components/FormTabs';
import SearchableSelect from '../../Components/SearchableSelect';
import StepButtons from '../../Components/StepButtons';
import StatusChip from '../../Components/StatusChip';
import { useNow } from '../../lib/useNow';
import { formatElapsed } from '../../lib/format';

export default function DischargesIndex({ initiated, inAdmission, steps, recentlyDischarged }) {
    const { auth } = usePage().props;
    const permissions = auth?.user?.permissions ?? [];
    const [selected, setSelected] = useState('');
    const [tab, setTab] = useState('ongoing');
    const now = useNow(1000);

    const tabs = [
        { key: 'ongoing', label: `Ongoing Discharge Process (${initiated.length})` },
        { key: 'discharged', label: `Recently Discharged (${recentlyDischarged.length})` },
    ];

    const startOptions = inAdmission
        .filter((patient) => patient.bed)
        .map((patient) => ({
            value: String(patient.id),
            label: `${patient.bed} · ${patient.ipNo} · ${patient.name} · ${patient.age}/${patient.gender} · ${patient.ward ?? '—'}`,
            keywords: [patient.bed, patient.ipNo, patient.name, patient.ward].filter(Boolean).join(' '),
        }));

    const startDischarge = () => {
        if (!selected) {
            return;
        }

        router.post(`/admissions/${selected}/discharge`, {}, {
            preserveScroll: true,
            onSuccess: () => setSelected(''),
        });
    };

    return (
        <>
            <Head title="Discharge Intimation" />
            <AppLayout title="Discharge Intimation" subtitle={`${initiated.length} in progress`}>
                <div className="ech-card p-3 mb-3">
                    <label className="form-label small fw-semibold">Start a discharge intimation</label>
                    <div className="d-flex flex-column flex-sm-row gap-2 align-items-start">
                        <div className="flex-grow-1 w-100">
                            <SearchableSelect
                                ariaLabel="Admitted patient"
                                options={startOptions}
                                value={selected}
                                onChange={(value) => setSelected(value)}
                                placeholder="Select admitted patient…"
                                searchPlaceholder="Search by bed, IP number, name or ward"
                                emptyMessage="No admitted patient with a room matches that search"
                            />
                        </div>
                        <button
                            type="button"
                            className="btn btn-primary text-nowrap"
                            disabled={!selected || !permissions.includes('discharge.initiate')}
                            onClick={startDischarge}
                        >
                            Start discharge
                        </button>
                    </div>
                    <div className="form-text">
                        Only patients with a room assigned can be intimated — assign a bed first.
                    </div>
                </div>

                <FormTabs active={tab} onChange={setTab} tabs={tabs} />

                {tab === 'ongoing' && (
                    <>
                        {initiated.length === 0 ? (
                            <div className="ech-card p-4 text-center text-muted mb-3">
                                No discharge is currently in progress.
                            </div>
                        ) : (
                            <div className="row g-3">
                                {initiated.map((patient) => (
                                    <div className="col-12 col-xl-6" key={patient.id}>
                                        <div className="ech-card p-3 h-100">
                                            <div className="d-flex justify-content-between align-items-start gap-2 mb-2">
                                                <div className="min-w-0">
                                                    <div className="fw-bold">
                                                        {patient.bed ? `${patient.bed} · ` : ''}
                                                        {patient.name}
                                                    </div>
                                                    <div className="text-muted small">
                                                        {patient.ipNo} · {patient.age}/{patient.gender} · {patient.consultant || 'No consultant'}
                                                    </div>
                                                </div>
                                                <div className="text-end">
                                                    <StatusChip status={patient.status} />
                                                    <div className="small text-muted mt-1">
                                                        {formatElapsed(patient.initiatedAt, now)} elapsed
                                                    </div>
                                                </div>
                                            </div>

                                            <StepButtons occupant={patient} steps={steps} now={now} permissions={permissions} />

                                            <div className="d-flex flex-wrap gap-2 mt-2">
                                                <button
                                                    type="button"
                                                    className="btn btn-sm btn-outline-dark"
                                                    onClick={() => router.visit(`/admissions/${patient.id}`)}
                                                >
                                                    Open file
                                                </button>
                                                {permissions.includes('discharge.initiate') && (
                                                    <button
                                                        type="button"
                                                        className="btn btn-sm btn-outline-danger"
                                                        onClick={() => {
                                                            if (window.confirm('Cancel this discharge intimation and clear its timestamps?')) {
                                                                router.post(`/admissions/${patient.id}/discharge/cancel`, {}, { preserveScroll: true });
                                                            }
                                                        }}
                                                    >
                                                        Cancel intimation
                                                    </button>
                                                )}
                                            </div>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        )}
                    </>
                )}

                {tab === 'discharged' && (
                    <div className="ech-card">
                        <div className="ech-scroll-x">
                            <table className="table table-sm mb-0 ech-table">
                                <thead>
                                    <tr>
                                        <th>IP No</th>
                                        <th>Patient</th>
                                        <th>Bed</th>
                                        <th>Discharged at</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {recentlyDischarged.length === 0 && (
                                        <tr>
                                            <td colSpan={4} className="text-center text-muted py-4">No recent discharges.</td>
                                        </tr>
                                    )}
                                    {recentlyDischarged.map((patient) => (
                                        <tr
                                            key={patient.id}
                                            role="button"
                                            onClick={() => router.visit(`/admissions/${patient.id}`)}
                                        >
                                            <td className="fw-semibold">{patient.ipNo}</td>
                                            <td>{patient.name}</td>
                                            <td>{patient.bed ?? '—'}</td>
                                            <td className="text-nowrap">{patient.dischargedAt}</td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </div>
                )}
            </AppLayout>
        </>
    );
}
