import SearchableSelect from './SearchableSelect';
import DateTimePicker from './DateTimePicker';

/**
 * Shared admission form fields, used by both "new admission" and "edit admission".
 *
 * Consultant and bed are searchable; beds are grouped by ward and only vacant
 * ones (plus the patient's own bed when editing) are offered.
 */

function ageFromDob(dob) {
    if (!dob) {
        return '';
    }

    const birth = new Date(dob);

    if (Number.isNaN(birth.getTime())) {
        return '';
    }

    const today = new Date();
    let age = today.getFullYear() - birth.getFullYear();

    if (today.getMonth() < birth.getMonth() || (today.getMonth() === birth.getMonth() && today.getDate() < birth.getDate())) {
        age -= 1;
    }

    return age >= 0 && age <= 130 ? String(age) : '';
}

function Section({ title, hint }) {
    return (
        <div className="col-12">
            <div className="ech-form-section d-flex justify-content-between align-items-baseline">
                <span>{title}</span>
                {hint && <span className="text-muted fw-normal text-lowercase">{hint}</span>}
            </div>
        </div>
    );
}

function LookupSelect({ label, value, onChange, options = [], error }) {
    return (
        <div className="col-6 col-md-3">
            <label className="form-label small fw-semibold">{label}</label>
            <select
                className={`form-select ${error ? 'is-invalid' : ''}`}
                value={value ?? ''}
                onChange={(event) => onChange(event.target.value)}
            >
                <option value="">Select</option>
                {options.map((option) => (
                    <option key={option.value} value={option.value}>{option.label}</option>
                ))}
            </select>
            {error && <div className="invalid-feedback d-block">{error}</div>}
        </div>
    );
}

export default function AdmissionFields({ data, setData, errors, beds, consultants, specialities = [], paymentModes, profileOptions, lookups = {}, tab = 'patient' }) {
    const showTab = (name) => tab === name;

    const filteredConsultants = data.speciality_id
        ? consultants.filter((consultant) => String(consultant.specialityId ?? '') === String(data.speciality_id))
        : consultants;

    const consultantOptions = [
        { value: '', label: 'No consultant' },
        ...filteredConsultants.map((consultant) => ({
            value: String(consultant.id),
            label: consultant.specialityName ? `${consultant.name} — ${consultant.specialityName}` : consultant.name,
            keywords: consultant.specialityName ?? '',
        })),
    ];

    const specialityOptions = [
        { value: '', label: 'All specialities' },
        ...specialities.map((speciality) => ({
            value: String(speciality.id),
            label: speciality.name,
        })),
    ];

    /** Changing the speciality re-filters the doctors; a now-hidden doctor is cleared. */
    const onSpecialityChange = (value) => {
        setData('speciality_id', value);

        const selected = consultants.find((consultant) => String(consultant.id) === String(data.consultant_id));

        if (value && selected && String(selected.specialityId ?? '') !== String(value)) {
            setData('consultant_id', '');
        }
    };

    const bedOptions = [
        { value: '', label: 'Unassigned (no bed)' },
        ...beds.map((bed) => ({
            value: String(bed.id),
            label: bed.isCurrent ? `${bed.code} (current)` : bed.code,
            group: bed.ward ?? 'Other',
            keywords: bed.ward ?? '',
        })),
    ];

    const error = (field) => errors[field] && <div className="invalid-feedback d-block">{errors[field]}</div>;

    const onDobChange = (value) => {
        setData('dob', value);

        if (value && (data.age === '' || data.age === null || data.age === undefined)) {
            const age = ageFromDob(value);

            if (age !== '') {
                setData('age', age);
            }
        }
    };

    return (
        <div className="row g-3">
            {showTab('patient') && (<>
            <Section title="Patient" />

            <div className="col-4 col-md-3 col-lg-2">
                <label className="form-label small fw-semibold">Salutation <span className="ech-required">*</span></label>
                <select
                    className={`form-select ${errors.salutation ? 'is-invalid' : ''}`}
                    value={data.salutation ?? ''}
                    onChange={(event) => setData('salutation', event.target.value)}
                >
                    <option value="">—</option>
                    {profileOptions.salutations.map((salutation) => (
                        <option key={salutation} value={salutation}>{salutation}</option>
                    ))}
                </select>
                {error('salutation')}
            </div>

            <div className="col-8 col-md-9 col-lg-10">
                <label className="form-label small fw-semibold">Patient name <span className="ech-required">*</span></label>
                <input
                    type="text"
                    className={`form-control ${errors.patient_name ? 'is-invalid' : ''}`}
                    placeholder="Ramesh"
                    value={data.patient_name}
                    onChange={(event) => setData('patient_name', event.target.value.toUpperCase())}
                    required
                />
                {error('patient_name')}
            </div>

            <div className="col-6 col-md-3">
                <label className="form-label small fw-semibold">Gender <span className="ech-required">*</span></label>
                <select className="form-select" value={data.gender} onChange={(event) => setData('gender', event.target.value)}>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <div className="col-6 col-md-3">
                <label className="form-label small fw-semibold">Age <span className="ech-required">*</span></label>
                <input
                    type="number"
                    min="0"
                    max="130"
                    className={`form-control ${errors.age ? 'is-invalid' : ''}`}
                    value={data.age}
                    onChange={(event) => setData('age', event.target.value)}
                    required
                />
                {error('age')}
            </div>

            <div className="col-6 col-md-3">
                <label className="form-label small fw-semibold">Date of birth</label>
                <input
                    type="date"
                    className={`form-control ${errors.dob ? 'is-invalid' : ''}`}
                    value={data.dob ?? ''}
                    onChange={(event) => onDobChange(event.target.value)}
                />
                {error('dob')}
            </div>

            <div className="col-6 col-md-3">
                <label className="form-label small fw-semibold">Marital status</label>
                <select
                    className={`form-select ${errors.marital_status ? 'is-invalid' : ''}`}
                    value={data.marital_status ?? ''}
                    onChange={(event) => setData('marital_status', event.target.value)}
                >
                    <option value="">Not stated</option>
                    {profileOptions.maritalStatuses.map((status) => (
                        <option key={status} value={status}>{status}</option>
                    ))}
                </select>
                {error('marital_status')}
            </div>

            <div className="col-6 col-md-3">
                <label className="form-label small fw-semibold">Nationality</label>
                <input
                    type="text"
                    className="form-control"
                    placeholder="Indian"
                    value={data.nationality ?? ''}
                    onChange={(event) => setData('nationality', event.target.value)}
                />
            </div>

            </>)}
            {showTab('admission') && (<>
            <Section title="Identification" />

            <div className="col-12 col-md-4">
                <label className="form-label small fw-semibold">IP number <span className="ech-required">*</span></label>
                <input
                    type="text"
                    className={`form-control text-uppercase ${errors.ip_no ? 'is-invalid' : ''}`}
                    placeholder="IP01005290"
                    value={data.ip_no}
                    onChange={(event) => setData('ip_no', event.target.value.toUpperCase())}
                    required
                />
                {error('ip_no')}
            </div>

            <div className="col-12 col-md-4">
                <label className="form-label small fw-semibold">UHID / MRN <span className="ech-required">*</span></label>
                <input
                    type="text"
                    className={`form-control ${errors.huid ? 'is-invalid' : ''}`}
                    placeholder="Health ID / UHID"
                    value={data.huid ?? ''}
                    onChange={(event) => setData('huid', event.target.value.toUpperCase())}
                />
                {error('huid')}
            </div>

            <div className="col-12 col-md-4">
                <label className="form-label small fw-semibold">Aadhaar</label>
                <input
                    type="text"
                    inputMode="numeric"
                    maxLength={12}
                    className={`form-control ${errors.aadhar ? 'is-invalid' : ''}`}
                    placeholder="12 digits"
                    value={data.aadhar ?? ''}
                    onChange={(event) => setData('aadhar', event.target.value.replace(/\D/g, ''))}
                />
                {error('aadhar')}
            </div>

            </>)}
            {showTab('patient') && (<>
            <Section title="Contact" />

            <div className="col-12 col-sm-6 col-md-3">
                <label className="form-label small fw-semibold">Mobile <span className="ech-required">*</span></label>
                <input
                    type="tel"
                    className={`form-control ${errors.mobile ? 'is-invalid' : ''}`}
                    placeholder="9876543210"
                    value={data.mobile ?? ''}
                    onChange={(event) => setData('mobile', event.target.value)}
                />
                {error('mobile')}
            </div>

            <div className="col-12 col-sm-6 col-md-3">
                <label className="form-label small fw-semibold">Alternate mobile</label>
                <input
                    type="tel"
                    className={`form-control ${errors.alternate_mobile ? 'is-invalid' : ''}`}
                    value={data.alternate_mobile ?? ''}
                    onChange={(event) => setData('alternate_mobile', event.target.value)}
                />
                {error('alternate_mobile')}
            </div>

            <div className="col-12 col-sm-6 col-md-3">
                <label className="form-label small fw-semibold">WhatsApp</label>
                <input
                    type="tel"
                    className={`form-control ${errors.whatsapp ? 'is-invalid' : ''}`}
                    value={data.whatsapp ?? ''}
                    onChange={(event) => setData('whatsapp', event.target.value)}
                />
                {error('whatsapp')}
            </div>

            <div className="col-12 col-sm-6 col-md-3">
                <label className="form-label small fw-semibold">Email</label>
                <input
                    type="email"
                    className={`form-control ${errors.email ? 'is-invalid' : ''}`}
                    value={data.email ?? ''}
                    onChange={(event) => setData('email', event.target.value)}
                />
                {error('email')}
            </div>

            </>)}
            {showTab('admission') && (<>
            <Section title="Admission" />

            <div className="col-12 col-md-4">
                <label className="form-label small fw-semibold">Admission date &amp; time <span className="ech-required">*</span></label>
                <DateTimePicker
                    value={data.admitted_at}
                    onChange={(next) => setData('admitted_at', next)}
                    error={Boolean(errors.admitted_at)}
                />
                {error('admitted_at')}
            </div>

            <div className="col-12 col-md-4">
                <label className="form-label small fw-semibold">Speciality <span className="ech-required">*</span></label>
                <SearchableSelect
                    ariaLabel="Speciality"
                    options={specialityOptions}
                    value={data.speciality_id ?? ''}
                    onChange={onSpecialityChange}
                    placeholder="Select speciality"
                    searchPlaceholder="Type a speciality…"
                    emptyMessage="No speciality matches that search"
                />
                {error('speciality_id')}
            </div>

            <div className="col-12 col-md-4">
                <label className="form-label small fw-semibold">Payment mode <span className="ech-required">*</span></label>
                <select
                    className={`form-select ${errors.payment_mode_id ? 'is-invalid' : ''}`}
                    value={data.payment_mode_id ?? ''}
                    onChange={(event) => setData('payment_mode_id', event.target.value)}
                    required
                >
                    <option value="">Select payment mode</option>
                    {paymentModes.map((mode) => (
                        <option key={mode.id} value={mode.id}>
                            {mode.code} — {mode.name}
                        </option>
                    ))}
                </select>
                {error('payment_mode_id')}
            </div>

            <div className="col-12 col-md-6">
                <label className="form-label small fw-semibold">Consultant</label>
                <SearchableSelect
                    ariaLabel="Consultant"
                    options={consultantOptions}
                    value={data.consultant_id ?? ''}
                    onChange={(value) => setData('consultant_id', value)}
                    placeholder={data.speciality_id ? 'Search doctor in this speciality…' : 'Select a speciality first, or search all doctors…'}
                    searchPlaceholder="Type a doctor name…"
                    emptyMessage={
                        data.speciality_id
                            ? 'No doctor is assigned to this speciality yet'
                            : 'No consultant matches that name'
                    }
                />
                {error('consultant_id')}
            </div>

            <div className="col-12 col-md-6">
                <label className="form-label small fw-semibold">Bed</label>
                <SearchableSelect
                    ariaLabel="Bed"
                    options={bedOptions}
                    value={data.bed_id ?? ''}
                    onChange={(value) => setData('bed_id', value)}
                    placeholder={beds.length > 0 ? 'Search vacant bed…' : 'No vacant beds'}
                    searchPlaceholder="Type a bed or ward (e.g. ICU 2, E1)"
                    emptyMessage="No vacant bed matches that search"
                />
                {beds.length === 0 ? (
                    <div className="form-text">
                        Every bed is occupied. The patient can be saved unassigned and given a bed later.
                    </div>
                ) : (
                    <div className="form-text">Only vacant beds are listed.</div>
                )}
                {error('bed_id')}
            </div>

            <Section title="Encounter &amp; admission classification" />

            <LookupSelect
                label="Department"
                value={data.department_id}
                onChange={(value) => setData('department_id', value)}
                options={lookups.departments}
                error={errors.department_id}
            />
            <div className="col-6 col-md-3">
                <label className="form-label small fw-semibold">Admission type</label>
                <input
                    className="form-control"
                    placeholder="e.g. Planned / Emergency"
                    value={data.admission_type ?? ''}
                    onChange={(event) => setData('admission_type', event.target.value)}
                />
            </div>
            <div className="col-6 col-md-3 d-flex align-items-end">
                <div className="form-check pb-2">
                    <input
                        id="day_care"
                        type="checkbox"
                        className="form-check-input"
                        checked={Boolean(data.day_care)}
                        onChange={(event) => setData('day_care', event.target.checked)}
                    />
                    <label className="form-check-label small fw-semibold" htmlFor="day_care">Day care</label>
                </div>
            </div>
            <LookupSelect
                label="Patient type"
                value={data.patient_type_id}
                onChange={(value) => setData('patient_type_id', value)}
                options={lookups.patientTypes}
                error={errors.patient_type_id}
            />
            <LookupSelect
                label="Price list"
                value={data.price_list_id}
                onChange={(value) => setData('price_list_id', value)}
                options={lookups.priceLists}
                error={errors.price_list_id}
            />
            <LookupSelect
                label="Case type"
                value={data.case_type_id}
                onChange={(value) => setData('case_type_id', value)}
                options={lookups.caseTypes}
                error={errors.case_type_id}
            />
            <LookupSelect
                label="Source of admission"
                value={data.source_of_admission_id}
                onChange={(value) => setData('source_of_admission_id', value)}
                options={lookups.admissionSources}
                error={errors.source_of_admission_id}
            />
            <LookupSelect
                label="Patient status"
                value={data.patient_status_id}
                onChange={(value) => setData('patient_status_id', value)}
                options={lookups.patientStatuses}
                error={errors.patient_status_id}
            />
            <div className="col-6 col-md-3">
                <label className="form-label small fw-semibold">Estimated amount</label>
                <input
                    type="number"
                    step="0.01"
                    min="0"
                    className={`form-control ${errors.estimated_amount ? 'is-invalid' : ''}`}
                    value={data.estimated_amount ?? ''}
                    onChange={(event) => setData('estimated_amount', event.target.value)}
                />
                {error('estimated_amount')}
            </div>
            <LookupSelect
                label="Pharmacy pay type"
                value={data.pharmacy_pay_type_id}
                onChange={(value) => setData('pharmacy_pay_type_id', value)}
                options={lookups.pharmacyPayTypes}
                error={errors.pharmacy_pay_type_id}
            />
            <LookupSelect
                label="Bed type"
                value={data.bed_type_id}
                onChange={(value) => setData('bed_type_id', value)}
                options={lookups.bedTypes}
                error={errors.bed_type_id}
            />
            <LookupSelect
                label="Billable bed type"
                value={data.billable_bed_type_id}
                onChange={(value) => setData('billable_bed_type_id', value)}
                options={lookups.bedTypes}
                error={errors.billable_bed_type_id}
            />
            <div className="col-6 col-md-3">
                <label className="form-label small fw-semibold">Expected discharge date</label>
                <DateTimePicker
                    dateOnly
                    value={data.expected_discharge_date ?? ''}
                    onChange={(next) => setData('expected_discharge_date', next)}
                    placeholder="Optional"
                    error={Boolean(errors.expected_discharge_date)}
                />
                {error('expected_discharge_date')}
            </div>
            <div className="col-12 col-md-6">
                <label className="form-label small fw-semibold">Estimated remarks</label>
                <textarea
                    className="form-control"
                    rows={2}
                    value={data.estimated_remarks ?? ''}
                    onChange={(event) => setData('estimated_remarks', event.target.value)}
                />
            </div>

            </>)}
            {showTab('patient') && (<>
            <Section title="Address" />

            <div className="col-12">
                <label className="form-label small fw-semibold">Address <span className="ech-required">*</span></label>
                <textarea
                    className={`form-control ${errors.address ? 'is-invalid' : ''}`}
                    rows={2}
                    placeholder="House / street / area"
                    value={data.address ?? ''}
                    onChange={(event) => setData('address', event.target.value)}
                />
                {error('address')}
            </div>

            <div className="col-6 col-md-3">
                <label className="form-label small fw-semibold">City</label>
                <input
                    type="text"
                    className="form-control"
                    value={data.city ?? ''}
                    onChange={(event) => setData('city', event.target.value)}
                />
            </div>

            <div className="col-6 col-md-3">
                <label className="form-label small fw-semibold">State</label>
                <input
                    type="text"
                    className="form-control"
                    value={data.state ?? ''}
                    onChange={(event) => setData('state', event.target.value)}
                />
            </div>

            <div className="col-6 col-md-3">
                <label className="form-label small fw-semibold">PIN code</label>
                <input
                    type="text"
                    inputMode="numeric"
                    maxLength={6}
                    className={`form-control ${errors.pincode ? 'is-invalid' : ''}`}
                    value={data.pincode ?? ''}
                    onChange={(event) => setData('pincode', event.target.value.replace(/\D/g, ''))}
                />
                {error('pincode')}
            </div>

            <div className="col-6 col-md-3">
                <label className="form-label small fw-semibold">Country <span className="ech-required">*</span></label>
                <select
                    className={`form-select ${errors.country ? 'is-invalid' : ''}`}
                    value={data.country ?? ''}
                    onChange={(event) => setData('country', event.target.value)}
                >
                    {profileOptions.countries.map((country) => (
                        <option key={country} value={country}>{country}</option>
                    ))}
                </select>
                {error('country')}
            </div>

            </>)}
            {showTab('patient') && (<>
            <Section title="Additional patient details" hint="saved once on the patient record" />

            <div className="col-6 col-md-2">
                <label className="form-label small fw-semibold">Blood group</label>
                <select className="form-select" value={data.blood_group ?? ''} onChange={(event) => setData('blood_group', event.target.value)}>
                    <option value="">—</option>
                    {(profileOptions?.bloodGroups ?? []).map((group) => (
                        <option key={group} value={group}>{group}</option>
                    ))}
                </select>
            </div>

            <div className="col-6 col-md-3">
                <label className="form-label small fw-semibold">ABHA number</label>
                <input
                    className="form-control"
                    value={data.abha_number ?? ''}
                    onChange={(event) => setData('abha_number', event.target.value)}
                />
                {error('abha_number')}
            </div>

            <div className="col-6 col-md-3">
                <label className="form-label small fw-semibold">National ID</label>
                <input
                    className="form-control"
                    value={data.national_id ?? ''}
                    onChange={(event) => setData('national_id', event.target.value)}
                />
                {error('national_id')}
            </div>

            <div className="col-6 col-md-2">
                <label className="form-label small fw-semibold">Religion</label>
                <input
                    className="form-control"
                    value={data.religion ?? ''}
                    onChange={(event) => setData('religion', event.target.value)}
                />
            </div>

            <div className="col-6 col-md-2">
                <label className="form-label small fw-semibold">Occupation</label>
                <input
                    className="form-control"
                    value={data.occupation ?? ''}
                    onChange={(event) => setData('occupation', event.target.value)}
                />
            </div>

            <div className="col-6 col-md-3">
                <label className="form-label small fw-semibold">Relation</label>
                <select className="form-select" value={data.relation ?? ''} onChange={(event) => setData('relation', event.target.value)}>
                    <option value="">—</option>
                    {(profileOptions?.relations ?? []).map((relation) => (
                        <option key={relation} value={relation}>{relation}</option>
                    ))}
                </select>
            </div>

            <div className="col-6 col-md-3">
                <label className="form-label small fw-semibold">Relation name</label>
                <input
                    className="form-control"
                    value={data.relation_name ?? ''}
                    onChange={(event) => setData('relation_name', event.target.value)}
                />
            </div>

            <div className="col-6 col-md-3">
                <label className="form-label small fw-semibold">Relation mobile</label>
                <input
                    type="tel"
                    className="form-control"
                    value={data.relation_mobile ?? ''}
                    onChange={(event) => setData('relation_mobile', event.target.value)}
                />
                {error('relation_mobile')}
            </div>

            <div className="col-6 col-md-3">
                <label className="form-label small fw-semibold">Patient tag</label>
                <input
                    className="form-control"
                    placeholder="e.g. corporate"
                    value={data.patient_tag ?? ''}
                    onChange={(event) => setData('patient_tag', event.target.value)}
                />
            </div>

            <div className="col-12 d-flex flex-wrap gap-4">
                <div className="form-check form-switch">
                    <input
                        id="is_vip"
                        type="checkbox"
                        className="form-check-input"
                        checked={!!data.is_vip}
                        onChange={(event) => setData('is_vip', event.target.checked)}
                    />
                    <label className="form-check-label small" htmlFor="is_vip">VIP</label>
                </div>
                <div className="form-check form-switch">
                    <input
                        id="is_mlc"
                        type="checkbox"
                        className="form-check-input"
                        checked={!!data.is_mlc}
                        onChange={(event) => setData('is_mlc', event.target.checked)}
                    />
                    <label className="form-check-label small" htmlFor="is_mlc">MLC</label>
                </div>
            </div>

            </>)}
            {showTab('admission') && (<>
            <Section title="Clinical" />

            <div className="col-12">
                <label className="form-label small fw-semibold">Symptoms / diagnosis</label>
                <textarea
                    className="form-control"
                    rows={2}
                    value={data.diagnosis ?? ''}
                    onChange={(event) => setData('diagnosis', event.target.value)}
                />
                {error('diagnosis')}
            </div>
            </>)}

            {showTab('remarks') && (<>
            <div className="col-12">
                <label className="form-label small fw-semibold">Remarks</label>
                <textarea
                    className="form-control"
                    rows={2}
                    placeholder="Internal note (optional)"
                    value={data.remarks ?? ''}
                    onChange={(event) => setData('remarks', event.target.value)}
                />
            </div>
            </>)}
        </div>
    );
}
