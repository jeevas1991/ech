export function cx(...values) {
    return values.filter(Boolean).join(' ');
}

/**
 * Compact elapsed time between a timestamp and "now": 3d 4h, 5h 12m, 40m.
 */
export function formatElapsed(startIso, nowMs) {
    if (!startIso) {
        return '0m';
    }

    const start = new Date(startIso).getTime();

    if (Number.isNaN(start)) {
        return '0m';
    }

    const minutes = Math.max(0, Math.floor((nowMs - start) / 60000));

    if (minutes < 60) {
        return `${minutes}m`;
    }

    const hours = Math.floor(minutes / 60);

    if (hours < 24) {
        return `${hours}h ${minutes % 60}m`;
    }

    return `${Math.floor(hours / 24)}d ${hours % 24}h`;
}

export function shortGender(gender) {
    if (!gender) {
        return 'O';
    }

    const value = String(gender).toUpperCase();

    if (value.startsWith('M')) {
        return 'M';
    }

    if (value.startsWith('F')) {
        return 'F';
    }

    return 'O';
}

export function statusChipClass(status) {
    switch (status) {
        case 'in_admission':
            return 'admitted';
        case 'discharge_initiated':
            return 'initiated';
        case 'discharged':
            return 'discharged';
        default:
            return 'vacant';
    }
}

export function statusLabel(status) {
    switch (status) {
        case 'in_admission':
            return 'Admitted';
        case 'discharge_initiated':
            return 'Initiated';
        case 'discharged':
            return 'Discharged';
        default:
            return 'Vacant';
    }
}

export function statusShortLabel(status) {
    switch (status) {
        case 'in_admission':
            return 'ADMITTED';
        case 'discharge_initiated':
            return 'INITIATED';
        case 'discharged':
            return 'DISCHARGED';
        default:
            return 'VACANT';
    }
}

export function formatClock(date) {
    return new Intl.DateTimeFormat('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: true,
    }).format(date);
}

export function todayIso() {
    const now = new Date();
    const offset = now.getTimezoneOffset();

    return new Date(now.getTime() - offset * 60000).toISOString().slice(0, 10);
}
