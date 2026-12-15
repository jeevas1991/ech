import SearchableSelect from './SearchableSelect';

const TYPES = [
    { value: 'self', label: 'Self' },
    { value: 'doctor', label: 'Doctor' },
    { value: 'secondary_doctor', label: 'Secondary doctor' },
    { value: 'marketing', label: 'Marketing' },
    { value: 'staff', label: 'Staff' },
    { value: 'ambulance', label: 'Ambulance' },
    { value: 'outside_doctor', label: 'Outside doctor' },
];

const EMPTY = {
    type: 'self',
    consultant_id: '',
    marketing_person_id: '',
    staff_employee_code: '',
    staff_name: '',
    ambulance_name: '',
    ambulance_mobile: '',
    outside_doctor_name: '',
};

/**
 * Multiple referral rows per admission: self, doctor, marketing, staff,
 * ambulance or an outside doctor. Each row shows only the fields its type needs.
 */
export default function ReferralFields({ data, setData, errors, consultants = [], marketingPersons = [] }) {
    const rows = data.referrals ?? [];

    const updateRow = (index, key, value) => {
        const next = rows.map((row, position) => (position === index ? { ...row, [key]: value } : row));
        setData('referrals', next);
    };

    const setType = (index, type) => {
        const cleared = { ...EMPTY, type };

        const next = rows.map((row, position) => (position === index ? cleared : row));
        setData('referrals', next);
    };

    const addRow = () => setData('referrals', [...rows, { ...EMPTY }]);
    const removeRow = (index) => setData('referrals', rows.filter((row, position) => position !== index));

    const consultantOptions = consultants.map((consultant) => ({
        value: String(consultant.id),
        label: consultant.specialityName ? `${consultant.name} — ${consultant.specialityName}` : consultant.name,
    }));

    const errorFor = (index, key) => errors[`referrals.${index}.${key}`];

    return (
        <>
            <div className="col-12 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <div className="fw-semibold">Referrals</div>
                    <div className="text-muted small">How the patient reached the hospital. Add as many as apply.</div>
                </div>
                <button type="button" className="btn btn-sm btn-outline-primary" onClick={addRow}>
                    <i className="bi bi-plus-lg me-1" />
                    Add referral
                </button>
            </div>

            <div className="col-12">
                {rows.length === 0 && (
                    <div className="alert alert-light border small mb-0">
                        No referral recorded. Press <strong>Add referral</strong> to add one (self, doctor, secondary
                        doctor, marketing, staff, ambulance or an outside doctor).
                    </div>
                )}

                {rows.map((row, index) => (
                    <div className="ech-card p-3 mb-2" key={`referral-${index}`}>
                        <div className="row g-2 align-items-end">
                            <div className="col-12 col-md-3">
                                <label className="form-label small fw-semibold">Referral type</label>
                                <select
                                    className="form-select"
                                    value={row.type}
                                    onChange={(event) => setType(index, event.target.value)}
                                >
                                    {TYPES.map((type) => (
                                        <option key={type.value} value={type.value}>{type.label}</option>
                                    ))}
                                </select>
                                {errorFor(index, 'type') && <div className="text-danger small">{errorFor(index, 'type')}</div>}
                            </div>

                            {['doctor', 'secondary_doctor'].includes(row.type) && (
                                <div className="col-12 col-md-6">
                                    <label className="form-label small fw-semibold">
                                        {row.type === 'secondary_doctor' ? 'Secondary doctor' : 'Consultant'}
                                    </label>
                                    <SearchableSelect
                                        ariaLabel={row.type === 'secondary_doctor' ? 'Secondary doctor' : 'Referring consultant'}
                                        options={[{ value: '', label: 'Select consultant' }, ...consultantOptions]}
                                        value={row.consultant_id ?? ''}
                                        onChange={(value) => updateRow(index, 'consultant_id', value)}
                                        placeholder="Search consultant…"
                                        searchPlaceholder="Type a doctor name"
                                        emptyMessage="No consultant matches that name"
                                    />
                                    {errorFor(index, 'consultant_id') && <div className="text-danger small">{errorFor(index, 'consultant_id')}</div>}
                                </div>
                            )}

                            {row.type === 'marketing' && (
                                <div className="col-12 col-md-6">
                                    <label className="form-label small fw-semibold">Marketing person</label>
                                    <SearchableSelect
                                        ariaLabel="Marketing person"
                                        options={[{ value: '', label: 'Select marketing person' }, ...marketingPersons]}
                                        value={row.marketing_person_id ?? ''}
                                        onChange={(value) => updateRow(index, 'marketing_person_id', value)}
                                        placeholder="Search marketing person…"
                                        searchPlaceholder="Type a name"
                                        emptyMessage="No marketing person matches that name"
                                    />
                                    {errorFor(index, 'marketing_person_id') && <div className="text-danger small">{errorFor(index, 'marketing_person_id')}</div>}
                                </div>
                            )}

                            {row.type === 'staff' && (
                                <>
                                    <div className="col-6 col-md-3">
                                        <label className="form-label small fw-semibold">Employee code</label>
                                        <input
                                            className="form-control"
                                            value={row.staff_employee_code ?? ''}
                                            onChange={(event) => updateRow(index, 'staff_employee_code', event.target.value)}
                                        />
                                    </div>
                                    <div className="col-6 col-md-3">
                                        <label className="form-label small fw-semibold">Staff name</label>
                                        <input
                                            className="form-control"
                                            value={row.staff_name ?? ''}
                                            onChange={(event) => updateRow(index, 'staff_name', event.target.value)}
                                        />
                                        {errorFor(index, 'staff_name') && <div className="text-danger small">{errorFor(index, 'staff_name')}</div>}
                                    </div>
                                </>
                            )}

                            {row.type === 'ambulance' && (
                                <>
                                    <div className="col-6 col-md-3">
                                        <label className="form-label small fw-semibold">Ambulance name</label>
                                        <input
                                            className="form-control"
                                            value={row.ambulance_name ?? ''}
                                            onChange={(event) => updateRow(index, 'ambulance_name', event.target.value)}
                                        />
                                        {errorFor(index, 'ambulance_name') && <div className="text-danger small">{errorFor(index, 'ambulance_name')}</div>}
                                    </div>
                                    <div className="col-6 col-md-3">
                                        <label className="form-label small fw-semibold">Mobile <span className="text-muted fw-normal">(optional)</span></label>
                                        <input
                                            type="tel"
                                            className="form-control"
                                            value={row.ambulance_mobile ?? ''}
                                            onChange={(event) => updateRow(index, 'ambulance_mobile', event.target.value)}
                                        />
                                    </div>
                                </>
                            )}

                            {row.type === 'outside_doctor' && (
                                <div className="col-12 col-md-6">
                                    <label className="form-label small fw-semibold">Outside doctor name</label>
                                    <input
                                        className="form-control"
                                        value={row.outside_doctor_name ?? ''}
                                        onChange={(event) => updateRow(index, 'outside_doctor_name', event.target.value)}
                                    />
                                    {errorFor(index, 'outside_doctor_name') && <div className="text-danger small">{errorFor(index, 'outside_doctor_name')}</div>}
                                </div>
                            )}

                            <div className="col-12 col-md-auto ms-md-auto">
                                <button type="button" className="btn btn-sm btn-outline-danger" onClick={() => removeRow(index)}>
                                    Remove
                                </button>
                            </div>
                        </div>
                    </div>
                ))}
            </div>
        </>
    );
}
