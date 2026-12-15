import { Head, Link, usePoll } from '@inertiajs/react';
import { useEffect } from 'react';
import { cx, formatClock, formatElapsed } from '../../lib/format';
import { useNow } from '../../lib/useNow';

const STEP_DEFS = [
    ['summary_committed', 'Commit'],
    ['summary_completed', 'Summ.'],
    ['accounts', 'Acct.'],
    ['pharmacy', 'Pharm.'],
];

function RoomCard({ bed, now }) {
    const occupant = bed.occupant;

    if (!occupant) {
        return (
            <div className="ech-tv-card vacant">
                <div className="ech-tv-card-head">
                    <span className="ech-tv-room-code">{bed.code}</span>
                    <span className="ech-tv-chip vacant">Vacant</span>
                </div>
            </div>
        );
    }

    const isInitiated = occupant.status === 'discharge_initiated';
    const tone = isInitiated ? 'initiated' : 'admitted';
    const hasSteps = isInitiated || Object.values(occupant.steps).some((step) => step.done);

    return (
        <div className={cx('ech-tv-card', tone)}>
            <div className="ech-tv-card-head">
                <span className="ech-tv-room-code">{bed.code}</span>
                <span className={cx('ech-tv-chip', tone)}>
                    {isInitiated ? 'Discharge initiated' : 'In admission'}
                </span>
                <i className="bi bi-chevron-down ech-tv-caret" />
            </div>

            <div className="ech-tv-person" title={occupant.name}>
                {occupant.name} <span>({occupant.age} / {occupant.gender})</span>
            </div>
            <div className="ech-tv-doctor" title={occupant.consultant || ''}>
                {occupant.consultant || '—'}
            </div>

            {hasSteps && (
                <div className="ech-tv-steps">
                    {STEP_DEFS.map(([key, label]) => {
                        const step = occupant.steps[key];
                        const value = step.done
                            ? formatElapsed(occupant.initiatedAt, new Date(step.at).getTime())
                            : (occupant.initiatedAt ? formatElapsed(occupant.initiatedAt, now) : '—');

                        return (
                            <div key={key} className={cx('ech-tv-step', !step.done && 'pending')}>
                                <span className="t-label">{label}</span>
                                <span className="t-value">{value}</span>
                            </div>
                        );
                    })}
                </div>
            )}
        </div>
    );
}

export default function TvBoard({ board, boards, census, refreshSeconds }) {
    const now = useNow(1000, census.serverNow);

    usePoll((refreshSeconds ?? 60) * 1000, { only: ['census'] }, { keepAlive: true });

    useEffect(() => {
        document.body.classList.add('ech-tv-mode');

        return () => document.body.classList.remove('ech-tv-mode');
    }, []);

    const wards = census.wards ?? [];
    const beds = wards.flatMap((ward) => ward.beds);
    const occupied = beds.filter((bed) => bed.occupant).length;
    const grouped = wards.length > 1;

    return (
        <>
            <Head title={board.label} />
            <div className="ech-tv">
                <header className="ech-tv-head">
                    <div className="d-flex align-items-center gap-2 min-w-0">
                        <img src="/images/mark.png" alt="" className="ech-tv-mark" />
                        <h1 className="ech-tv-title">{board.label}</h1>
                        <span className="ech-tv-sub ms-1">
                            {occupied} / {beds.length} occupied
                        </span>
                    </div>

                    <div className="d-flex align-items-center gap-3">
                        <nav className="d-none d-xl-flex gap-2">
                            {boards.map((item) => (
                                <Link
                                    key={item.slug}
                                    href={`/tv/${item.slug}`}
                                    className={cx('badge text-decoration-none', item.slug === board.slug ? 'bg-primary' : 'bg-secondary-subtle text-secondary-emphasis')}
                                >
                                    {item.label}
                                </Link>
                            ))}
                        </nav>
                        <span className="ech-tv-updated">
                            Updated {new Date(census.serverNow).toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' })}
                        </span>
                        <span className="ech-tv-clock">{formatClock(new Date(now))}</span>
                        <Link href="/" className="ech-tv-home" title="Back to Home">
                            <i className="bi bi-house-door-fill" />
                            <span className="d-none d-sm-inline">Home</span>
                        </Link>
                    </div>
                </header>

                <div className="ech-tv-wards">
                    {wards.map((ward) => (
                        <section className="ech-tv-ward" key={ward.id}>
                            {grouped && (
                                <div className="ech-tv-ward-head">
                                    <h2>{ward.name || ward.code}</h2>
                                    <span>{ward.occupied} / {ward.total} occupied</span>
                                </div>
                            )}

                            <div className="ech-tv-grid">
                                {ward.beds.map((bed) => (
                                    <RoomCard key={bed.id} bed={bed} now={now} />
                                ))}
                            </div>
                        </section>
                    ))}
                </div>
            </div>
        </>
    );
}
