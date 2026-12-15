const DEFAULT_TABS = [
    { key: 'patient', label: 'Patient details' },
    { key: 'admission', label: 'Admission details' },
    { key: 'referral', label: 'Referral' },
    { key: 'remarks', label: 'Remarks' },
];

const ADMISSION_KEYS = [
    'ip_no', 'admitted_at', 'speciality_id', 'consultant_id', 'payment_mode_id', 'bed_id', 'diagnosis',
];

/** The tab that owns a validation error key. */
export function tabKeyForError(error) {
    if (error.startsWith('referrals.')) {
        return 'referral';
    }

    if (error === 'remarks') {
        return 'remarks';
    }

    if (ADMISSION_KEYS.includes(error)) {
        return 'admission';
    }

    return 'patient';
}

/**
 * Tab strip shared by the admission form and the read-only admission file.
 * On the form, tabs that hold validation errors get a red marker.
 */
export default function FormTabs({ active, onChange, errors = {}, tabs = DEFAULT_TABS }) {
    const errorKeys = Object.keys(errors);

    const tabHasError = (key) => {
        if (errorKeys.length === 0) {
            return false;
        }

        if (key === 'bed') {
            return errorKeys.includes('bed_id');
        }

        return errorKeys.some((error) => tabKeyForError(error) === key);
    };

    return (
        <ul className="nav nav-pills ech-form-tabs flex-wrap gap-1 mb-3">
            {tabs.map((tab) => (
                <li className="nav-item" key={tab.key}>
                    <button
                        type="button"
                        className={`nav-link ${active === tab.key ? 'active' : ''} ${tabHasError(tab.key) && active !== tab.key ? 'text-danger' : ''}`}
                        onClick={() => onChange(tab.key)}
                    >
                        {tab.label}
                        {tabHasError(tab.key) && <i className="bi bi-exclamation-circle ms-1" />}
                    </button>
                </li>
            ))}
        </ul>
    );
}
