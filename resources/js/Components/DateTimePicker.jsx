import { useEffect, useMemo, useRef, useState } from 'react';
import { cx } from '../lib/format';

const MONTHS = [
    'January', 'February', 'March', 'April', 'May', 'June',
    'July', 'August', 'September', 'October', 'November', 'December',
];
const MONTHS_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
const WEEKDAYS = ['Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa', 'Su'];

const pad = (value) => String(value).padStart(2, '0');

/** "2026-12-05T18:30" or "2026-12-05" -> Date (local) */
function parseValue(value) {
    if (!value) {
        return null;
    }

    const match = String(value).match(/^(\d{4})-(\d{2})-(\d{2})(?:[T ](\d{2}):(\d{2}))?/);

    if (!match) {
        return null;
    }

    return new Date(
        Number(match[1]),
        Number(match[2]) - 1,
        Number(match[3]),
        Number(match[4] ?? 0),
        Number(match[5] ?? 0),
        0,
        0,
    );
}

/** Date -> "2026-12-05T18:30" (form value) or "2026-12-05" in date-only mode */
function toValue(date, dateOnly = false) {
    const day = `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;

    return dateOnly ? day : `${day}T${pad(date.getHours())}:${pad(date.getMinutes())}`;
}

function startOfMonth(date) {
    return new Date(date.getFullYear(), date.getMonth(), 1);
}

function sameDay(a, b) {
    return a.getFullYear() === b.getFullYear() && a.getMonth() === b.getMonth() && a.getDate() === b.getDate();
}

/** Six weeks of days for the month view, Monday first. */
function monthMatrix(view) {
    const first = startOfMonth(view);
    const offset = (first.getDay() + 6) % 7;
    const start = new Date(first);
    start.setDate(first.getDate() - offset);

    return Array.from({ length: 42 }, (_, index) => {
        const day = new Date(start);
        day.setDate(start.getDate() + index);

        return day;
    });
}

export function formatDateTimeDisplay(value, dateOnly = false) {
    const date = parseValue(value);

    if (!date) {
        return '';
    }

    const day = `${pad(date.getDate())} ${MONTHS_SHORT[date.getMonth()]} ${date.getFullYear()}`;

    if (dateOnly) {
        return day;
    }

    const hours = date.getHours();
    const period = hours >= 12 ? 'PM' : 'AM';
    const hour12 = hours % 12 === 0 ? 12 : hours % 12;

    return `${day}, ${pad(hour12)}:${pad(date.getMinutes())} ${period}`;
}

export default function DateTimePicker({
    value,
    onChange,
    error = false,
    id,
    dateOnly = false,
    placeholder = null,
}) {
    const [open, setOpen] = useState(false);
    const [draft, setDraft] = useState(() => parseValue(value) ?? new Date());
    const [view, setView] = useState(() => startOfMonth(parseValue(value) ?? new Date()));
    const boxRef = useRef(null);

    const today = useMemo(() => new Date(), []);

    useEffect(() => {
        if (!open) {
            return undefined;
        }

        const selected = parseValue(value) ?? new Date();
        setDraft(selected);
        setView(startOfMonth(selected));

        const onPointerDown = (event) => {
            if (boxRef.current && !boxRef.current.contains(event.target)) {
                setOpen(false);
            }
        };

        const onKeyDown = (event) => {
            if (event.key === 'Escape') {
                setOpen(false);
            }
        };

        document.addEventListener('mousedown', onPointerDown);
        document.addEventListener('keydown', onKeyDown);

        return () => {
            document.removeEventListener('mousedown', onPointerDown);
            document.removeEventListener('keydown', onKeyDown);
        };
    }, [open, value]);

    const days = useMemo(() => monthMatrix(view), [view]);

    const pickDay = (day) => {
        const next = new Date(day);
        next.setHours(draft.getHours(), draft.getMinutes(), 0, 0);
        setDraft(next);

        if (next.getMonth() !== view.getMonth()) {
            setView(startOfMonth(next));
        }

        // Date-only fields apply a click straight away — no "Done" step.
        if (dateOnly) {
            onChange(toValue(next, true));
            setOpen(false);
        }
    };

    const setTime = (hours, minutes) => {
        const next = new Date(draft);
        next.setHours(hours, minutes, 0, 0);
        setDraft(next);
    };

    const hours24 = draft.getHours();
    const period = hours24 >= 12 ? 'PM' : 'AM';
    const hour12 = hours24 % 12 === 0 ? 12 : hours24 % 12;

    const commit = () => {
        onChange(toValue(draft, dateOnly));
        setOpen(false);
    };

    const clear = () => {
        onChange('');
        setOpen(false);
    };

    const shiftMonth = (delta) => setView(new Date(view.getFullYear(), view.getMonth() + delta, 1));

    return (
        <div className="ech-dtp" ref={boxRef}>
            <button
                type="button"
                id={id}
                className={cx('form-control text-start ech-dtp-trigger', !value && 'text-muted', error && 'is-invalid', open && 'is-open')}
                aria-haspopup="dialog"
                aria-expanded={open}
                onClick={() => setOpen((current) => !current)}
            >
                <span className="text-truncate">
                    {formatDateTimeDisplay(value, dateOnly) || placeholder || (dateOnly ? 'Select date' : 'Select admission date & time')}
                </span>
                <i className="bi bi-calendar-event" />
            </button>

            {open && (
                <div className="ech-dtp-panel" role="dialog" aria-label={dateOnly ? 'Choose a date' : 'Choose admission date and time'}>
                    <div className="ech-dtp-head">
                        <button type="button" className="btn btn-sm btn-light" onClick={() => shiftMonth(-1)} aria-label="Previous month">
                            <i className="bi bi-chevron-left" />
                        </button>
                        <div className="fw-semibold small">
                            {MONTHS[view.getMonth()]} {view.getFullYear()}
                        </div>
                        <button type="button" className="btn btn-sm btn-light" onClick={() => shiftMonth(1)} aria-label="Next month">
                            <i className="bi bi-chevron-right" />
                        </button>
                    </div>

                    <div className="ech-dtp-weekdays">
                        {WEEKDAYS.map((weekday) => (
                            <span key={weekday}>{weekday}</span>
                        ))}
                    </div>

                    <div className="ech-dtp-days">
                        {days.map((day) => {
                            const outside = day.getMonth() !== view.getMonth();
                            const isSelected = sameDay(day, draft);
                            const isToday = sameDay(day, today);

                            return (
                                <button
                                    key={day.toISOString()}
                                    type="button"
                                    className={cx(
                                        'ech-dtp-day',
                                        outside && 'is-outside',
                                        isSelected && 'is-selected',
                                        isToday && !isSelected && 'is-today',
                                    )}
                                    onClick={() => pickDay(day)}
                                    aria-pressed={isSelected}
                                >
                                    {day.getDate()}
                                </button>
                            );
                        })}
                    </div>

                    {!dateOnly && (
                        <div className="ech-dtp-time">
                            <i className="bi bi-clock" />
                            <select
                                className="form-select form-select-sm"
                                value={hour12}
                                onChange={(event) => {
                                    const nextHour12 = Number(event.target.value);
                                    const converted = period === 'PM'
                                        ? (nextHour12 % 12) + 12
                                        : nextHour12 % 12;
                                    setTime(converted, draft.getMinutes());
                                }}
                                aria-label="Hour"
                            >
                                {Array.from({ length: 12 }, (_, index) => index + 1).map((hour) => (
                                    <option key={hour} value={hour}>{pad(hour)}</option>
                                ))}
                            </select>
                            <span className="fw-semibold">:</span>
                            <select
                                className="form-select form-select-sm"
                                value={draft.getMinutes()}
                                onChange={(event) => setTime(draft.getHours(), Number(event.target.value))}
                                aria-label="Minute"
                            >
                                {Array.from({ length: 60 }, (_, minute) => minute).map((minute) => (
                                    <option key={minute} value={minute}>{pad(minute)}</option>
                                ))}
                            </select>
                            <div className="btn-group btn-group-sm" role="group" aria-label="AM or PM">
                                {['AM', 'PM'].map((option) => (
                                    <button
                                        key={option}
                                        type="button"
                                        className={cx('btn', period === option ? 'btn-primary' : 'btn-outline-secondary')}
                                        onClick={() => {
                                            const base = draft.getHours() % 12;
                                            setTime(option === 'PM' ? base + 12 : base, draft.getMinutes());
                                        }}
                                    >
                                        {option}
                                    </button>
                                ))}
                            </div>
                        </div>
                    )}

                    <div className="ech-dtp-foot">
                        <button
                            type="button"
                            className="btn btn-sm btn-link px-0"
                            onClick={() => {
                                const now = new Date();
                                setDraft(now);
                                setView(startOfMonth(now));

                                if (dateOnly) {
                                    onChange(toValue(now, true));
                                    setOpen(false);
                                }
                            }}
                        >
                            {dateOnly ? 'Today' : 'Now'}
                        </button>
                        <div className="d-flex gap-2">
                            <button type="button" className="btn btn-sm btn-outline-secondary" onClick={clear}>
                                Clear
                            </button>
                            {!dateOnly && (
                                <button type="button" className="btn btn-sm btn-primary" onClick={commit}>
                                    Done
                                </button>
                            )}
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
}
