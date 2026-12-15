import { Head, Link, router, usePage } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '../../Layouts/AppLayout';
import ClearanceTimeline from '../../Components/ClearanceTimeline';
import FormTabs from '../../Components/FormTabs';
import SearchableSelect from '../../Components/SearchableSelect';
import StepButtons from '../../Components/StepButtons';
import StatusChip from '../../Components/StatusChip';
import { useNow } from '../../lib/useNow';

const ALL_STEPS = [
    { value: 'summary_committed', label: 'Summary committed', permission: 'clearance.summary' },
    { value: 'summary_completed', label: 'Summary completed', permission: 'clearance.summary' },
    { value: 'accounts', label: 'Accounts clearance', permission: 'clearance.accounts' },
    { value: 'pharmacy', label: 'Pharmacy clearance', permission: 'clearance.pharmacy' },
];

const TABS = [
    { key: 'admission', label: 'Admission details' },
    { key: 'patient', label: 'Patient details' },
    { key: 'bed', label: 'Bed / Room' },
    { key: 'clearance', label: 'Discharge / Clearances' },
    { key: 'remarks', label: 'Remarks' },
];

function InfoItem({ label, value, wide = false }) {
    const empty = value === null || value === undefined || value === '';

    return (
        <div className={`ech-info-item ${wide ? 'wide' : ''}`}>
            <span className="label">{label}</span>
            <span className={empty ? 'value text-muted' : 'value'}>{empty ? '—' : value}</span>
        </div>
    );
}

function InfoTile({ icon, label, value, tone = '' }) {
    return (
        <div className={`ech-info-tile ${tone}`}>
            <i className={`bi ${icon}`} />
            <div className="min-w-0">
                <div className="label">{label}</div>
                <div className="value text-truncate">{value || '—'}</div>
            </div>
        </div>
    );
}

export default function AdmissionShow({ admission, referrals = [], vacantBeds }) {
    const { auth } = usePage().props;
    const permissions = auth?.user?.permissions ?? [];
    const [bedId, setBedId] = useState('');
    const [tab, setTab] = useState('admission');
    const now = useNow(1000);

    const profile = admission.profile ?? {};
    const hasProfile = Object.values(profile).some((value) => value !== null && value !== undefined && value !== '');
    const maskedAadhar = profile.aadhar ? `XXXX XXXX ${String(profile.aadhar).slice(-4)}` : '—';
    const locality = [profile.city, profile.state, profile.pincode].filter(Boolean).join(', ');
    const initials = (admission.name ?? '?')
        .split(/\s+/)
        .filter(Boolean)
        .slice(0, 2)
        .map((part) => part.charAt(0).toUpperCase())
        .join('');

    const moveBed = () => {
        if (!bedId) {
            return;
        }

        router.post(`/admissions/${admission.id}/room`, { bed_id: bedId }, {
            preserveScroll: true,
            onSuccess: () => setBedId(''),
        });
    };

    return (
        <>
            <Head title={`${admission.ipNo} · ${admission.name}`} />
            <AppLayout
                title={admission.name}
                subtitle={`${admission.ipNo} · ${admission.bedCode ?? 'Unassigned'}`}
                actions={
                    permissions.includes('admissions.update') && (
                        <Link href={`/admissions/${admission.id}/edit`} className="btn btn-sm btn-primary">
                            <i className="bi bi-pencil-square me-1" />
                            Edit details
                        </Link>
                    )
                }
            >
                <div className="ech-card p-3 mb-3">
                    <div className="d-flex flex-wrap align-items-center gap-3">
                        <span className="ech-avatar">{initials || '?'}</span>

                        <div className="flex-grow-1 min-w-0">
                            <div className="fw-bold fs-5 text-truncate">
                                {profile.salutation ? `${profile.salutation} ` : ''}
                                {admission.name}
                            </div>
                            <div className="d-flex flex-wrap gap-2 mt-1 small text-muted">
                                <span><i className="bi bi-hash me-1" />{admission.ipNo}</span>
                                <span><i className="bi bi-gender-ambiguous me-1" />{admission.age} / {admission.genderLabel}</span>
                                <span><i className="bi bi-door-open me-1" />{admission.bedCode ?? 'Unassigned'}</span>
                                {profile.huid && <span><i className="bi bi-person-vcard me-1" />{profile.huid}</span>}
                            </div>
                        </div>

                        <div className="d-flex align-items-center gap-2">
                            {profile.isVip && <span className="ech-chip initiated">VIP</span>}
                            {profile.isMlc && <span className="ech-chip duplicate">MLC</span>}
                            <StatusChip status={admission.status} />
                        </div>
                    </div>
                </div>

                <FormTabs active={tab} onChange={setTab} tabs={TABS} />

                {tab === 'patient' && (
                    hasProfile ? (
                        <div className="row g-3">
                            <div className="col-12 col-xl-7">
                                <div className="ech-card p-3 h-100">
                                    <div className="fw-semibold small text-uppercase text-muted mb-2">Contact</div>
                                    <div className="ech-info-grid">
                                        <InfoItem label="Mobile" value={profile.mobile} />
                                        <InfoItem label="Alternate" value={profile.alternateMobile} />
                                        <InfoItem label="WhatsApp" value={profile.whatsapp} />
                                        <InfoItem label="Email" value={profile.email} />
                                    </div>

                                    <div className="fw-semibold small text-uppercase text-muted mt-3 mb-2">Identity</div>
                                    <div className="ech-info-grid">
                                        <InfoItem label="UHID / MRN" value={profile.huid} />
                                        <InfoItem label="Aadhaar" value={maskedAadhar} />
                                        <InfoItem label="ABHA" value={profile.abhaNumber} />
                                        <InfoItem label="National ID" value={profile.nationalId} />
                                        <InfoItem label="Date of birth" value={profile.dob} />
                                        <InfoItem label="Marital status" value={profile.maritalStatus} />
                                        <InfoItem label="Blood group" value={profile.bloodGroup} />
                                        <InfoItem label="Religion" value={profile.religion} />
                                        <InfoItem label="Occupation" value={profile.occupation} />
                                        <InfoItem label="Nationality" value={profile.nationality} />
                                    </div>
                                </div>
                            </div>

                            <div className="col-12 col-xl-5">
                                <div className="ech-card p-3 mb-3">
                                    <div className="fw-semibold small text-uppercase text-muted mb-2">Address</div>
                                    <div className="small text-secondary-emphasis">
                                        {profile.address ?? '—'}
                                        {locality && <><br />{locality}</>}
                                        <br />
                                        {profile.country ?? '—'}
                                    </div>
                                </div>

                                <div className="ech-card p-3">
                                    <div className="fw-semibold small text-uppercase text-muted mb-2">Emergency / relation</div>
                                    <div className="ech-info-grid one">
                                        <InfoItem label="Relation" value={profile.relation} />
                                        <InfoItem label="Name" value={profile.relationName} />
                                        <InfoItem label="Mobile" value={profile.relationMobile} />
                                    </div>
                                </div>
                            </div>
                        </div>
                    ) : (
                        permissions.includes('admissions.update') ? (
                            <div className="alert alert-light border small mb-0">
                                Identity and contact details were not captured for this admission.{' '}
                                <Link href={`/admissions/${admission.id}/edit`}>Add them</Link>.
                            </div>
                        ) : (
                            <div className="alert alert-light border small mb-0">No patient details recorded.</div>
                        )
                    )
                )}

                {tab === 'admission' && (
                    <div className="row g-3">
                        <div className="col-12">
                            <div className="ech-info-tiles">
                                <InfoTile icon="bi-door-open" label="Bed" value={admission.bedCode ?? 'Unassigned'} />
                                <InfoTile icon="bi-person-badge" label="Consultant" value={admission.consultant} />
                                <InfoTile icon="bi-heart-pulse" label="Speciality" value={admission.speciality} />
                                <InfoTile icon="bi-credit-card" label="Payment" value={admission.paymentMode} />
                            </div>
                        </div>

                        <div className="col-12 col-lg-7">
                            <div className="ech-card p-3 h-100">
                                <div className="fw-semibold small text-uppercase text-muted mb-2">Episode</div>
                                <div className="ech-info-grid">
                                    <InfoItem label="IP number" value={admission.ipNo} />
                                    <InfoItem label="Admitted" value={admission.admittedAtLabel} />
                                    <InfoItem label="Ward / bed" value={admission.bedCode ?? 'Unassigned'} />
                                    <InfoItem label="Payment mode" value={admission.paymentModeName ?? admission.paymentMode} />
                                </div>

                                <div className="fw-semibold small text-uppercase text-muted mt-3 mb-2">Clinical</div>
                                <div className="ech-info-grid">
                                    <InfoItem label="Diagnosis" value={admission.diagnosis} wide />
                                </div>
                            </div>
                        </div>

                        <div className="col-12 col-lg-5">
                            <div className="ech-card p-3 h-100">
                                <div className="fw-semibold small text-uppercase text-muted mb-2">Discharge</div>
                                <div className="ech-info-grid one">
                                    <InfoItem label="Status" value={admission.statusLabel} />
                                    <InfoItem
                                        label="Intimated"
                                        value={admission.initiatedAt
                                            ? new Date(admission.initiatedAt).toLocaleString('en-GB', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' })
                                            : null}
                                    />
                                    <InfoItem
                                        label="Discharged"
                                        value={admission.dischargedAt
                                            ? new Date(admission.dischargedAt).toLocaleString('en-GB', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' })
                                            : null}
                                    />
                                </div>
                            </div>
                        </div>

                        <div className="col-12">
                            <div className="ech-card p-3">
                                <div className="fw-semibold small text-uppercase text-muted mb-2">Referrals</div>
                                {referrals.length === 0 ? (
                                    <div className="text-muted small">No referral recorded for this admission.</div>
                                ) : (
                                    <ul className="list-unstyled small mb-0">
                                        {referrals.map((referral) => (
                                            <li key={referral.id} className="d-flex justify-content-between align-items-center border-bottom py-2">
                                                <span><i className="bi bi-arrow-right-short me-1" />{referral.label}</span>
                                                <span className="badge bg-secondary-subtle text-secondary-emphasis">{referral.type.replace('_', ' ')}</span>
                                            </li>
                                        ))}
                                    </ul>
                                )}
                            </div>
                        </div>
                    </div>
                )}

                {tab === 'remarks' && (
                    <div className="ech-card p-3">
                        <div className="fw-semibold small text-uppercase text-muted mb-2">Remarks</div>
                        {admission.remarks
                            ? <div className="small text-secondary-emphasis">{admission.remarks}</div>
                            : <div className="text-muted small">No remarks recorded.</div>}
                    </div>
                )}

                {tab === 'clearance' && (
                    <div className="ech-card p-3">
                        <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <div className="fw-semibold">Discharge intimation &amp; clearances</div>
                                <div className="text-muted small">Each step is measured from the discharge intimation.</div>
                            </div>

                            {admission.status === 'discharged' && (
                                <span className="text-success small">
                                    <i className="bi bi-check2-circle me-1" />
                                    All clearances complete — discharged
                                </span>
                            )}

                            {admission.status === 'in_admission' && admission.bedCode
                                && permissions.includes('discharge.initiate') && (
                                    <button
                                        type="button"
                                        className="btn btn-sm btn-primary"
                                        onClick={() => router.post(`/admissions/${admission.id}/discharge`, {}, { preserveScroll: true })}
                                    >
                                        Start discharge
                                    </button>
                                )}
                        </div>

                        {admission.status === 'discharge_initiated' && (
                            <div className="mb-3 pb-3 border-bottom">
                                <StepButtons occupant={admission} steps={ALL_STEPS} now={now} permissions={permissions} />
                            </div>
                        )}

                        <ClearanceTimeline admission={admission} now={now} />

                        {admission.status === 'in_admission' && !admission.bedCode && (
                            <div className="text-muted small mt-3">
                                Assign a room before discharge can be initiated.
                            </div>
                        )}
                    </div>
                )}

                {tab === 'bed' && (
                    <div className="row g-3">
                        <div className="col-12 col-lg-6">
                            {admission.status === 'in_admission' && permissions.includes('rooms.change') ? (
                                <div className="ech-card p-3 h-100">
                                    <div className="fw-semibold small text-uppercase text-muted mb-2">Change bed</div>
                                    <div className="d-flex flex-column flex-sm-row gap-2">
                                        <div className="flex-grow-1">
                                            <SearchableSelect
                                                ariaLabel="Vacant bed"
                                                options={vacantBeds.map((bed) => ({ value: bed.id, label: bed.code, group: bed.ward }))}
                                                value={bedId}
                                                onChange={setBedId}
                                                placeholder="Search vacant bed…"
                                                searchPlaceholder="Type a bed or ward (e.g. ICU 2, E1)"
                                                emptyMessage="No vacant bed matches that search"
                                            />
                                        </div>
                                        <button type="button" className="btn btn-success" disabled={!bedId} onClick={moveBed}>
                                            Move patient
                                        </button>
                                    </div>
                                </div>
                            ) : (
                                <div className="ech-card p-3 h-100">
                                    <div className="fw-semibold small text-uppercase text-muted mb-2">Change bed</div>
                                    <div className="text-muted small">
                                        {admission.status === 'in_admission'
                                            ? 'You do not have permission to change beds.'
                                            : 'The room cannot be changed after discharge intimation.'}
                                    </div>
                                </div>
                            )}
                        </div>

                        <div className="col-12 col-lg-6">
                            <div className="ech-card p-3 h-100">
                                <div className="fw-semibold small text-uppercase text-muted mb-2">Transfer history</div>
                                {admission.roomChanges.length === 0 ? (
                                    <div className="text-muted small">No bed transfers recorded.</div>
                                ) : (
                                    <ul className="list-unstyled small mb-0">
                                        {admission.roomChanges.map((change) => (
                                            <li key={change.id} className="d-flex justify-content-between border-bottom py-2">
                                                <span>
                                                    {change.from} <i className="bi bi-arrow-right mx-1" /> <strong>{change.to}</strong>
                                                </span>
                                                <span className="text-muted">{change.at}</span>
                                            </li>
                                        ))}
                                    </ul>
                                )}
                            </div>
                        </div>
                    </div>
                )}
            </AppLayout>
        </>
    );
}
