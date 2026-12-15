import { cx } from '../lib/format';

const EVENTS = [
    { key: 'admitted', label: 'Admitted', tone: 'blue', source: (admission) => admission.admittedAt },
    { key: 'intimated', label: 'Intimated', tone: 'teal', source: (admission) => admission.initiatedAt },
    { key: 'summary', label: 'Summary', tone: 'green', source: (admission) => admission.steps?.summary_completed?.at },
    { key: 'accounts', label: 'Accounts', tone: 'green', source: (admission) => admission.steps?.accounts?.at },
    { key: 'pharmacy', label: 'Pharmacy', tone: 'green', source: (admission) => admission.steps?.pharmacy?.at },
    { key: 'discharged', label: 'Discharged', tone: 'green', source: (admission) => admission.dischargedAt },
];

const dateTime = (iso) => new Date(iso).toLocaleString('en-GB', {
    day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit',
});

/** "2d 3h 15m" above a day, otherwise "4h 05m"; never negative. */
function spanLabel(fromIso, toMs) {
    if (!fromIso) {
        return null;
    }

    const from = new Date(fromIso).getTime();

    if (Number.isNaN(from) || Number.isNaN(toMs) || toMs < from) {
        return null;
    }

    const totalMinutes = Math.floor((toMs - from) / 60000);
    const days = Math.floor(totalMinutes / 1440);
    const hours = Math.floor((totalMinutes % 1440) / 60);
    const minutes = totalMinutes % 60;

    const time = `${hours}h ${String(minutes).padStart(2, '0')}m`;

    return days > 0 ? `${days}d ${time}` : time;
}

/**
 * Modern clearance timeline: every milestone with its timestamp and the time it
 * took from the previous step, plus total stay and total clearance time.
 */
export default function ClearanceTimeline({ admission, now }) {
    const end = admission.dischargedAt ? new Date(admission.dischargedAt).getTime() : now;

    const events = EVENTS.map((event) => {
        const at = event.source(admission);

        return { ...event, at };
    });

    const admittedAt = admission.admittedAt;
    const intimatedAt = admission.initiatedAt;

    const eventsWithDelta = events.map((event) => {
        if (!event.at) {
            return { ...event, delta: null, baseline: null };
        }

        if (event.key === 'admitted') {
            return { ...event, delta: null, baseline: null };
        }

        // Intimation is measured from admission; every clearance step (and the
        // discharge itself) is measured from the intimation time.
        const baselineIso = event.key === 'intimated' ? admittedAt : intimatedAt;

        return {
            ...event,
            delta: spanLabel(baselineIso, new Date(event.at).getTime()),
            baseline: event.key === 'intimated' ? 'admission' : 'intimation',
        };
    });

    const stay = spanLabel(admittedAt, end);
    const clearance = intimatedAt ? spanLabel(intimatedAt, end) : null;

    return (
        <div className="ech-timeline">
            <div className="ech-timeline-stats">
                <div className="ech-timeline-stat">
                    <span className="label">Total stay</span>
                    <span className="value">{stay}</span>
                </div>
                <div className="ech-timeline-stat">
                    <span className="label">Clearance time</span>
                    <span className="value">{clearance ?? '—'}</span>
                    <span className="hint">{admission.dischargedAt ? 'intimation → discharge' : 'intimation → now'}</span>
                </div>
                <div className="ech-timeline-stat">
                    <span className="label">Clearances</span>
                    <span className="value">
                        {['summary_completed', 'accounts', 'pharmacy'].filter((step) => admission.steps?.[step]?.done).length}
                        <span className="text-muted fs-6"> / 3</span>
                    </span>
                    <span className="hint">summary · accounts · pharmacy</span>
                </div>
            </div>

            <ol className="ech-timeline-list">
                {eventsWithDelta.map((event) => (
                    <li
                        key={event.key}
                        className={cx('ech-timeline-item', event.at ? 'done' : 'pending', `tone-${event.tone}`)}
                    >
                        <span className="ech-timeline-dot">
                            {event.at ? <i className="bi bi-check-lg" /> : <i className="bi bi-dot" />}
                        </span>

                        <div className="ech-timeline-body">
                            <div className="d-flex flex-wrap justify-content-between gap-1">
                                <span className="ech-timeline-label">{event.label}</span>
                                <span className={cx('ech-timeline-time', !event.at && 'text-muted')}>
                                    {event.at ? dateTime(event.at) : 'Pending'}
                                </span>
                            </div>
                            {event.delta && (
                                <div className="ech-timeline-delta">
                                    +{event.delta} from {event.baseline}
                                </div>
                            )}
                        </div>
                    </li>
                ))}
            </ol>
        </div>
    );
}
