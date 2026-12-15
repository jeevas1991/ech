import { Head, Link, useForm } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '../../Layouts/AppLayout';
import AdmissionFields from '../../Components/AdmissionFields';
import ReferralFields from '../../Components/ReferralFields';
import FormTabs from '../../Components/FormTabs';

export default function Edit({ admission, beds, consultants, specialities, paymentModes, profileOptions, lookups = {}, referrals = [], marketingPersons = [] }) {
    const { data, setData, put, processing, errors } = useForm({
        admitted_at: admission.admittedAt,
        ip_no: admission.ipNo,
        huid: admission.huid ?? '',
        salutation: admission.salutation ?? '',
        patient_name: admission.name,
        gender: admission.gender,
        age: admission.age,
        dob: admission.dob ?? '',
        marital_status: admission.maritalStatus ?? '',
        nationality: admission.nationality ?? '',
        mobile: admission.mobile ?? '',
        alternate_mobile: admission.alternateMobile ?? '',
        whatsapp: admission.whatsapp ?? '',
        email: admission.email ?? '',
        aadhar: admission.aadhar ?? '',
        blood_group: admission.bloodGroup ?? '',
        religion: admission.religion ?? '',
        occupation: admission.occupation ?? '',
        abha_number: admission.abhaNumber ?? '',
        national_id: admission.nationalId ?? '',
        relation: admission.relation ?? '',
        relation_name: admission.relationName ?? '',
        relation_mobile: admission.relationMobile ?? '',
        patient_tag: '',
        is_vip: !!admission.isVip,
        is_mlc: !!admission.isMlc,
        consultant_id: admission.consultantId ? String(admission.consultantId) : '',
        speciality_id: admission.specialityId ? String(admission.specialityId) : '',
        payment_mode_id: admission.paymentModeId ? String(admission.paymentModeId) : '',
        department_id: admission.departmentId ? String(admission.departmentId) : '',
        patient_type_id: admission.patientTypeId ? String(admission.patientTypeId) : '',
        price_list_id: admission.priceListId ? String(admission.priceListId) : '',
        case_type_id: admission.caseTypeId ? String(admission.caseTypeId) : '',
        source_of_admission_id: admission.sourceOfAdmissionId ? String(admission.sourceOfAdmissionId) : '',
        referral_source_id: admission.referralSourceId ? String(admission.referralSourceId) : '',
        referral_source_name: admission.referralSourceName ?? '',
        referral_doctor_id: admission.referralDoctorId ? String(admission.referralDoctorId) : '',
        secondary_doctor_id: admission.secondaryDoctorId ? String(admission.secondaryDoctorId) : '',
        patient_status_id: admission.patientStatusId ? String(admission.patientStatusId) : '',
        estimated_amount: admission.estimatedAmount ?? '',
        admission_type: admission.admissionType ?? '',
        day_care: !!admission.dayCare,
        bed_type_id: admission.bedTypeId ? String(admission.bedTypeId) : '',
        billable_bed_type_id: admission.billableBedTypeId ? String(admission.billableBedTypeId) : '',
        expected_discharge_date: admission.expectedDischargeDate ?? '',
        estimated_remarks: admission.estimatedRemarks ?? '',
        pharmacy_pay_type_id: admission.pharmacyPayTypeId ? String(admission.pharmacyPayTypeId) : '',
        diagnosis: admission.diagnosis ?? '',
        referrals,
        address: admission.address ?? '',
        city: admission.city ?? '',
        state: admission.state ?? '',
        pincode: admission.pincode ?? '',
        country: admission.country ?? 'India',
        bed_id: admission.bedId ? String(admission.bedId) : '',
        remarks: admission.remarks ?? '',
    });

    const originalBedId = admission.bedId ? String(admission.bedId) : '';
    const bedChanged = String(data.bed_id ?? '') !== originalBedId;
    const targetBed = beds.find((bed) => String(bed.id) === String(data.bed_id));
    const discharged = admission.status === 'discharged';

    const submit = (event) => {
        event.preventDefault();
        put(`/admissions/${admission.id}`);
    };

    const [tab, setTab] = useState('patient');
    const errorCount = Object.keys(errors).length;

    return (
        <>
            <Head title={`Edit ${admission.ipNo}`} />
            <AppLayout
                title={`Edit · ${admission.name}`}
                subtitle={`${admission.ipNo} · ${admission.statusLabel}`}
            >
                {discharged && (
                    <div className="alert alert-secondary py-2 small">
                        This patient is discharged. Details can still be corrected, but the bed can no longer be changed.
                    </div>
                )}

                <div className="alert alert-light border py-2 small">
                    Patient demographics belong to the shared patient record (UHID / MRN {admission.huid ?? '—'}). Changes here
                    apply to every admission for this patient.
                </div>

                <div className="ech-card">
                    <div className="card-body p-3 p-md-4">
                        <form onSubmit={submit} noValidate>
                            <FormTabs active={tab} onChange={setTab} errors={errors} />

                            {errorCount > 0 && (
                                <div className="alert alert-danger py-2 small">
                                    {errorCount} field(s) need attention. Check the tabs marked in red.
                                </div>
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

                            {bedChanged && !discharged && (
                                <div className="alert alert-info py-2 small mt-3 mb-0">
                                    Bed will change from <strong>{admission.bedCode ?? 'Unassigned'}</strong> to{' '}
                                    <strong>{targetBed?.code ?? 'Unassigned'}</strong>. The transfer is saved to the
                                    room-change history with your name and the time.
                                </div>
                            )}

                            <div className="d-flex flex-wrap gap-2 mt-4">
                                <button
                                    type="submit"
                                    className="btn btn-primary fw-semibold px-4"
                                    disabled={processing || (discharged && bedChanged)}
                                >
                                    {processing ? 'Saving…' : 'Save changes'}
                                </button>
                                <Link href={`/admissions/${admission.id}`} className="btn btn-outline-secondary">
                                    Cancel
                                </Link>
                            </div>
                        </form>
                    </div>
                </div>
            </AppLayout>
        </>
    );
}
