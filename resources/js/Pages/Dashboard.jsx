import { Head, Link, router, usePage, usePoll } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import AppLayout from '../Layouts/AppLayout';
import BedTile from '../Components/BedTile';
import SearchableSelect from '../Components/SearchableSelect';
import { useNow } from '../lib/useNow';

function Stat({ label, value, tone }) {
    return (
        <div className={`ech-stat ${tone ?? ''}`}>
            <span className="label">{label}</span>
            <span className="value">{value}</span>
        </div>
    );
}

export default function Dashboard({ census, vacantBeds, refreshSeconds = 60 }) {
    const { auth } = usePage().props;
    const permissions = auth?.user?.permissions ?? [];
    const now = useNow(1000, census?.serverNow);
    const [assigningId, setAssigningId] = useState(null);
    const [assignBedId, setAssignBedId] = useState('');

    /** Keep the census board current without anyone pressing Refresh. */
    const [lastUpdated, setLastUpdated] = useState(null);

    usePoll(refreshSeconds * 1000, { only: ['census', 'vacantBeds'] }, { keepAlive: true });

    useEffect(() => {
        if (census?.serverNow) {
            setLastUpdated(new Date(census.serverNow));
        }
    }, [census?.serverNow]);

    const closeAssign = () => {
        setAssigningId(null);
        setAssignBedId('');
    };

    const assignBed = (admissionId) => {
        if (!assignBedId) {
            return;
        }

        router.post(`/admissions/${admissionId}/room`, { bed_id: Number(assignBedId) }, {
            preserveScroll: true,
            onSuccess: closeAssign,
        });
    };

    if (!census) {
        return (
            <AppLayout title="Home">
                <div className="ech-card p-4 text-center text-muted">
                    <p className="mb-3">Your account does not have access to the census board.</p>
                    {permissions.includes('tv.view') && (
                        <Link href="/tv/sw" className="btn btn-sm btn-outline-primary">
                            <i className="bi bi-tv me-1" />
                            Open a wall board
                        </Link>
                    )}
                </div>
            </AppLayout>
        );
    }

    const { wards, unassigned, totals } = census;

    return (
        <>
            <Head title="Home" />
            <AppLayout
                title="Home"
                actions={
                    <div className="d-flex align-items-center gap-2">
                        {lastUpdated && (
                            <span className="text-muted small">
                                Updated {lastUpdated.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' })}
                            </span>
                        )}
                        <button type="button" className="btn btn-sm btn-outline-primary" onClick={() => router.reload({ only: ['census', 'vacantBeds'] })}>
                            <i className="bi bi-arrow-clockwise me-1" />
                            Refresh
                        </button>
                    </div>
                }
            >
                <div className="d-flex flex-wrap gap-2 mb-3">
                    <Stat label="Beds" value={totals.beds} />
                    <Stat label="Occupied" value={totals.occupied} tone="admitted" />
                    <Stat label="In admission" value={totals.in_admission} tone="admitted" />
                    <Stat label="Initiated" value={totals.initiated} tone="initiated" />
                    <Stat label="Vacant" value={totals.vacant} tone="vacant" />
                    <Stat label="Unassigned" value={totals.unassigned} tone={totals.unassigned > 0 ? 'danger' : ''} />
                    <Stat label="Discharged today" value={totals.discharged_today} tone="accent" />
                </div>

                {unassigned.length > 0 && (
                    <div className="ech-ward unassigned">
                        <div className="ech-ward-head">
                            <h2>Unassigned patients</h2>
                            <span className="count">{unassigned.length}</span>
                        </div>
                        <div className="ech-ward-body">
                            <p className="small text-muted mb-2">
                                Admitted patients with no bed in the bed master. Assign a bed so they appear on the ward boards.
                            </p>
                            <div className="row g-2">
                                {unassigned.map((patient) => (
                                    <div className="col-12 col-sm-6 col-lg-3" key={patient.id}>
                                        <div className="ech-bed orphan">
                                            <div className="room">{patient.name}</div>
                                            <div className="meta">
                                                {patient.ipNo} · {patient.age}/{patient.gender} · {patient.paymentMode || '—'}
                                            </div>
                                            <div className="meta">{patient.consultant || 'No consultant'}</div>
                                            <div className="d-flex flex-wrap gap-1 mt-1">
                                                {permissions.includes('rooms.change') && (
                                                    <button
                                                        type="button"
                                                        className="btn btn-sm btn-outline-secondary"
                                                        onClick={() => {
                                                            setAssigningId(assigningId === patient.id ? null : patient.id);
                                                            setAssignBedId('');
                                                        }}
                                                    >
                                                        Room change
                                                    </button>
                                                )}
                                                <button
                                                    type="button"
                                                    className="btn btn-sm btn-outline-primary"
                                                    onClick={() => router.visit(`/admissions/${patient.id}`)}
                                                    disabled={!permissions.includes('admissions.view')}
                                                >
                                                    Info
                                                </button>
                                            </div>

                                            {assigningId === patient.id && (
                                                <div className="mt-2">
                                                    <SearchableSelect
                                                        ariaLabel="Vacant bed"
                                                        options={vacantBeds.map((bed) => ({ value: bed.id, label: bed.code, group: bed.ward }))}
                                                        value={assignBedId}
                                                        onChange={setAssignBedId}
                                                        placeholder="Search vacant bed…"
                                                        searchPlaceholder="Type a bed or ward (e.g. ICU 2, E1)"
                                                        emptyMessage="No vacant bed matches that search"
                                                    />
                                                    <div className="d-flex gap-1 mt-2">
                                                        <button
                                                            type="button"
                                                            className="btn btn-sm btn-success"
                                                            disabled={!assignBedId}
                                                            onClick={() => assignBed(patient.id)}
                                                        >
                                                            Move patient
                                                        </button>
                                                        <button type="button" className="btn btn-sm btn-outline-secondary" onClick={closeAssign}>
                                                            Cancel
                                                        </button>
                                                    </div>
                                                </div>
                                            )}
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>
                )}

                {wards.map((ward) => (
                    <section className="ech-ward" key={ward.id}>
                        <div className="ech-ward-head">
                            <h2>{ward.name}</h2>
                            <span className="count">{ward.occupied} / {ward.total}</span>
                        </div>
                        <div className="ech-ward-body">
                            <div className="row g-2">
                                {ward.beds.map((bed) => (
                                    <div className="col-12 col-sm-6 col-lg-3" key={bed.id}>
                                        <BedTile
                                            bed={bed}
                                            vacantBeds={vacantBeds}
                                            now={now}
                                            canInitiateDischarge={permissions.includes('discharge.initiate')}
                                            canChangeRoom={permissions.includes('rooms.change')}
                                            canViewAdmission={permissions.includes('admissions.view')}
                                        />
                                    </div>
                                ))}
                            </div>
                        </div>
                    </section>
                ))}
            </AppLayout>
        </>
    );
}
