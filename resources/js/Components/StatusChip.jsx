import { cx, statusChipClass, statusLabel } from '../lib/format';

export default function StatusChip({ status, className }) {
    return (
        <span className={cx('ech-chip', statusChipClass(status), className)}>
            {statusLabel(status)}
        </span>
    );
}
