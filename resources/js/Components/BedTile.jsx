import { Link, router } from '@inertiajs/react';
import { useState } from 'react';
import { cx, formatElapsed, statusChipClass } from '../lib/format';
import SearchableSelect from './SearchableSelect';

const STEP_LABELS = [
    ['summary_committed', 'Commit'],
    ['summary_completed', 'Summ.'],
    ['accounts', 'Acct.'],
    ['pharmacy', 'Pharm.'],
];

export default function BedTile({
    bed,
    vacantBeds = [],
    now,
    canInitiateDischarge = false,
    canChangeRoom = false,
    canViewAdmission = false,
}) {
    const [open, setOpen] = useState(false);
    const [moving, setMoving] = useState(false);
    const [targetBed, setTargetBed] = useState('');

    const occupant = bed.occupant;

    if (!occupant) {
        return (
            <div className="ech-bed vacant">
                <div className="d-flex justify-content-between align-items-center gap-1">
                    <span className="room">{bed.code}</span>
                    <span className="ech-chip vacant">Vacant</span>
                </div>
            </div>
        );
    }

    const state = statusChipClass(occupant.status);
    const hasSteps = occupant.status === 'discharge_initiated' || Object.values(occupant.steps).some((step) => step.done);

    const submitMove = () => {
        if (!targetBed) {
            return;
        }

        router.post(
            `/admissions/${occupant.id}/room`,
            { bed_id: targetBed },
            {
                preserveScroll: true,
                onSuccess: () => {
                    setMoving(false);
                    setTargetBed('');
                },
            },
        );
    };

    return (
        <div className={cx('ech-bed', state)}>
            <button
                type="button"
                className="btn btn-link p-0 text-start text-decoration-none"
                onClick={() => setOpen((value) => !value)}
            >
                <div className="d-flex justify-content-between align-items-center gap-1">
                    <span className="room">{bed.code}</span>
                    <span className="d-flex align-items-center gap-1">
                        <span className={cx('ech-chip', state)}>{occupant.statusLabel}</span>
                        <i className={cx('bi small text-muted', open ? 'bi-chevron-up' : 'bi-chevron-down')} />
                    </span>
                </div>
                <div className="patient">
                    {occupant.name} <span className="text-muted">({occupant.age} / {occupant.gender})</span>
                </div>
                <div className="meta">{occupant.consultant || 'No consultant'}</div>
            </button>

            {hasSteps && (
                <div className="ech-steps mt-1">
                    {STEP_LABELS.map(([key, label]) => {
                        const step = occupant.steps[key];

                        return (
                            <div key={key} className={cx('ech-step', step.done && 'done')}>
                                <span className="name">{label}</span>
                                <span className="timer">
                                    {step.done
                                        ? formatElapsed(occupant.initiatedAt, new Date(step.at).getTime())
                                        : formatElapsed(occupant.initiatedAt, now)}
                                </span>
                            </div>
                        );
                    })}
                </div>
            )}

            {open && (
                <div className="border-top mt-2 pt-2 small">
                    <div className="row g-1">
                        <div className="col-6"><span className="text-muted">IP:</span> {occupant.ipNo}</div>
                        <div className="col-6"><span className="text-muted">Payment:</span> {occupant.paymentMode || '—'}</div>
                        <div className="col-12"><span className="text-muted">Diagnosis:</span> {occupant.diagnosis || '—'}</div>
                        <div className="col-12"><span className="text-muted">Admitted:</span> {occupant.admittedAtLabel}</div>
                        {occupant.initiatedAt && (
                            <div className="col-12">
                                <span className="text-muted">Intimated:</span> {formatElapsed(occupant.initiatedAt, now)} ago
                            </div>
                        )}
                    </div>

                    <div className="d-flex flex-wrap gap-1 mt-2">
                        {canInitiateDischarge && occupant.status === 'in_admission' && (
                            <button
                                type="button"
                                className="btn btn-sm btn-primary"
                                onClick={() =>
                                    router.post(`/admissions/${occupant.id}/discharge`, {}, { preserveScroll: true })
                                }
                            >
                                Discharge intimation
                            </button>
                        )}

                        {canChangeRoom && occupant.status === 'in_admission' && (
                            <button
                                type="button"
                                className="btn btn-sm btn-outline-secondary"
                                onClick={() => setMoving((value) => !value)}
                            >
                                Room change
                            </button>
                        )}

                        {canViewAdmission && (
                            <Link href={`/admissions/${occupant.id}`} className="btn btn-sm btn-outline-primary">
                                Info
                            </Link>
                        )}
                    </div>

                    {moving && (
                        <div className="d-flex gap-1 mt-2">
                            <SearchableSelect
                                ariaLabel="Vacant bed"
                                options={vacantBeds
                                    .filter((vacancy) => vacancy.id !== bed.id)
                                    .map((vacancy) => ({ value: vacancy.id, label: vacancy.code, group: vacancy.ward }))}
                                value={targetBed}
                                onChange={setTargetBed}
                                placeholder="Search vacant bed…"
                                searchPlaceholder="Type a bed or ward (e.g. ICU 2, E1)"
                                emptyMessage="No vacant bed matches that search"
                            />
                            <button type="button" className="btn btn-sm btn-success" disabled={!targetBed} onClick={submitMove}>
                                Move
                            </button>
                        </div>
                    )}
                </div>
            )}
        </div>
    );
}
