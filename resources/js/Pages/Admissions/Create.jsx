import { Head, router, useForm } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import AppLayout from '../../Layouts/AppLayout';
import AdmissionFields from '../../Components/AdmissionFields';
import PatientPicker from '../../Components/PatientPicker';
import ReferralFields from '../../Components/ReferralFields';
import FormTabs, { tabKeyForError } from '../../Components/FormTabs';

const PATIENT_KEYS = [
    'huid', 'salutation', 'patient_name', 'gender', 'age', 'dob', 'marital_status', 'nationality',
    'mobile', 'alternate_mobile', 'whatsapp', 'email', 'aadhar', 'blood_group', 'religion', 'occupation',
    'abha_number', 'national_id', 'relation', 'relation_name', 'relation_mobile', 'patient_tag',
    'address', 'city', 'state', 'pincode', 'country', 'is_vip', 'is_mlc',
];

/** Labels used to find the input that belongs to a validation error. */
const ERROR_LABELS = {
    ip_no: 'IP number',
    admitted_at: 'Admission date & time',
    speciality_id: 'Speciality',
    consultant_id: 'Consultant',
    payment_mode_id: 'Payment mode',
    bed_id: 'Bed',
    diagnosis: 'Symptoms / diagnosis',
    patient_name: 'Patient name',
    salutation: 'Salutation',
    gender: 'Gender',
    age: 'Age',
    dob: 'Date of birth',
    marital_status: 'Marital status',
    nationality: 'Nationality',
    mobile: 'Mobile',
    alternate_mobile: 'Alternate mobile',
    whatsapp: 'WhatsApp',
    email: 'Email',
    aadhar: 'Aadhaar',
    blood_group: 'Blood group',
    religion: 'Religion',
    occupation: 'Occupation',
    abha_number: 'ABHA number',
    national_id: 'National ID',
    relation: 'Relation',
    relation_name: 'Relation name',
    relation_mobile: 'Relation mobile',
    address: 'Address',
    city: 'City',
    state: 'State',
    pincode: 'PIN code',
    country: 'Country',
    remarks: 'Remarks',
};

const norm = (text) => String(text).replace(/\*/g, '').replace(/\s+/g, ' ').trim().toLowerCase();

/** Focus the control for the first validation failure. */
function focusFirstError(errorKey) {
    const label = ERROR_LABELS[errorKey];
    let target = null;

    if (label) {
        const match = [...document.querySelectorAll('form label')]
            .find((element) => norm(element.textContent).startsWith(norm(label)));

        target = match?.closest('div')?.querySelector('input, select, textarea, button[aria-label]') ?? null;
    }

    if (!target) {
        target = document.querySelector('form .is-invalid');
    }

    if (!target) {
        const errorText = document.querySelector('form .text-danger');
        target = errorText?.parentElement?.querySelector('input, select, textarea, button[aria-label]') ?? null;
    }

    if (!target) {
        return;
    }

    target.focus({ preventScroll: true });
    target.scrollIntoView({ block: 'center', behavior: 'smooth' });
}

export default function Create({ beds, consultants, specialities, paymentModes, profileOptions, lookups = {}, defaults, referrals = [], marketingPersons = [] }) {
    const { data, setData, post, processing, errors, reset } = useForm({
        patient_id: '',
        admitted_at: defaults?.admitted_at ?? '',
        ip_no: '',
        huid: '',
        salutation: '',
        patient_name: '',
        gender: 'male',
        age: '',
        dob: '',
        marital_status: '',
        nationality: '',
        mobile: '',
        alternate_mobile: '',
        whatsapp: '',
        email: '',
        aadhar: '',
        blood_group: '',
        religion: '',
        occupation: '',
        abha_number: '',
        national_id: '',
        relation: '',
        relation_name: '',
        relation_mobile: '',
        patient_tag: '',
        is_vip: false,
        is_mlc: false,
        consultant_id: '',
        speciality_id: '',
        payment_mode_id: '',
        department_id: '',
        patient_type_id: '',
        price_list_id: '',
        case_type_id: '',
        source_of_admission_id: '',
        referral_source_id: '',
        referral_source_name: '',
        referral_doctor_id: '',
        secondary_doctor_id: '',
        patient_status_id: '',
        estimated_amount: '',
        admission_type: '',
        day_care: false,
        bed_type_id: '',
        billable_bed_type_id: '',
        expected_discharge_date: '',
        estimated_remarks: '',
        pharmacy_pay_type_id: '',
        diagnosis: '',
        referrals,
        address: '',
        city: '',
        state: '',
        pincode: '',
        country: defaults?.country ?? 'India',
        bed_id: defaults?.bed_id ? String(defaults.bed_id) : '',
        remarks: '',
    });

    const applyPatient = (patient) => {
        setData({
            ...data,
            patient_id: patient.id,
            huid: patient.huid ?? '',
            salutation: patient.salutation ?? '',
            patient_name: patient.name ?? '',
            gender: patient.gender ?? 'male',
            age: patient.age ?? '',
            dob: patient.dob ?? '',
            marital_status: patient.marital_status ?? '',
            nationality: patient.nationality ?? '',
            mobile: patient.mobile ?? '',
            alternate_mobile: patient.alternate_mobile ?? '',
            whatsapp: patient.whatsapp ?? '',
            email: patient.email ?? '',
            aadhar: patient.aadhar ?? '',
            blood_group: patient.blood_group ?? '',
            religion: patient.religion ?? '',
            occupation: patient.occupation ?? '',
            abha_number: patient.abha_number ?? '',
            national_id: patient.national_id ?? '',
            relation: patient.relation ?? '',
            relation_name: patient.relation_name ?? '',
            relation_mobile: patient.relation_mobile ?? '',
            patient_tag: patient.patient_tag ?? '',
            is_vip: !!patient.is_vip,
            is_mlc: !!patient.is_mlc,
            address: patient.address ?? '',
            city: patient.city ?? '',
            state: patient.state ?? '',
            pincode: patient.pincode ?? '',
            country: patient.country ?? 'India',
        });
    };

    const clearPatient = () => {
        setData({
            ...data,
            patient_id: '',
            ...Object.fromEntries(PATIENT_KEYS.map((key) => [key, key === 'gender' ? 'male' : key === 'country' ? 'India' : ''])),
        });
    };

    const submit = (event) => {
        event.preventDefault();
        post('/admissions', {
            preserveScroll: true,
            onSuccess: () => {
                reset(
                    'ip_no', 'huid', 'salutation', 'patient_name', 'age', 'dob', 'marital_status', 'nationality',
                    'mobile', 'alternate_mobile', 'whatsapp', 'email', 'aadhar',
                    'diagnosis', 'address', 'city', 'state', 'pincode',
                    'bed_id', 'remarks',
                );
            },
        });
    };

    const [tab, setTab] = useState('patient');
    const errorCount = Object.keys(errors).length;

    // After a failed submit, open the tab of the first error and focus its input.
    useEffect(() => {
        const [firstError] = Object.keys(errors);

        if (!firstError) {
            return undefined;
        }

        setTab(tabKeyForError(firstError));

        const timer = window.setTimeout(() => focusFirstError(firstError), 120);

        return () => window.clearTimeout(timer);
    }, [errors]);

    return (
        <>
            <Head title="Admission Detail" />
            <AppLayout title="Admission Detail" subtitle="Register a new inpatient">
                <div className="ech-card">
                    <div className="card-body p-3 p-md-4">
                        <form onSubmit={submit} noValidate>
                            <FormTabs active={tab} onChange={setTab} errors={errors} />

                            {errorCount > 0 && (
                                <div className="alert alert-danger py-2 small">
                                    {errorCount} field(s) need attention. Check the tabs marked in red.
                                </div>
                            )}

                            {tab === 'patient' && (
                                <PatientPicker
                                    selected={data.patient_id ? { name: data.patient_name, huid: data.huid } : null}
                                    onPick={applyPatient}
                                    onClear={clearPatient}
                                />
                            )}

                            <AdmissionFields
                                data={data}
                                setData={setData}
                                errors={errors}
                                beds={beds}
                                consultants={consultants}
                                specialities={specialities}
                                paymentModes={paymentModes}
                                profileOptions={profileOptions}
                                lookups={lookups}
                                tab={tab}
                            />

                            {tab === 'referral' && (
                                <div className="row g-3">
                                    <ReferralFields
                                        data={data}
                                        setData={setData}
                                        errors={errors}
                                        consultants={consultants}
                                        marketingPersons={marketingPersons}
                                    />
                                </div>
                            )}

                            <div className="d-flex gap-2 mt-4">
                                <button type="submit" className="btn btn-primary fw-semibold px-4" disabled={processing}>
                                    {processing ? 'Saving…' : 'Save admission'}
                                </button>
                                <button type="button" className="btn btn-outline-secondary" onClick={() => router.visit('/')}>
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </AppLayout>
        </>
    );
}
