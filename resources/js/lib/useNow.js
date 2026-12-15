import { useEffect, useState } from 'react';

/**
 * A ticking clock for live timers. `serverNow` is the server timestamp that
 * came with the last payload; the offset keeps kiosk clocks honest even when
 * the browser clock drifts.
 */
export function useNow(intervalMs = 1000, serverNow = null) {
    const [now, setNow] = useState(() => Date.now());

    useEffect(() => {
        if (!serverNow) {
            setNow(Date.now());
        }

        const timer = window.setInterval(() => setNow(Date.now()), intervalMs);

        return () => window.clearInterval(timer);
    }, [intervalMs, serverNow]);

    if (serverNow) {
        const skew = new Date(serverNow).getTime() - now;

        if (Math.abs(skew) > 5000) {
            return now + skew;
        }
    }

    return now;
}
