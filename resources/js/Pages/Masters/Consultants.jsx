import MasterResourcePage from '../../Components/MasterResourcePage';

export default function Consultants({ rows, showingHidden, specialityOptions, sort, direction }) {
    const columns = [
        { label: 'Consultant', className: 'fw-semibold', sortKey: 'name', render: (row) => row.name },
        { label: 'Speciality', sortKey: 'speciality', render: (row) => row.specialityName ?? '—' },
    ];

    const fields = [
        { name: 'name', label: 'Consultant name', type: 'text', required: true, placeholder: 'e.g. Dr. Ravi Kumar' },
        {
            name: 'speciality_id',
            label: 'Speciality',
            type: 'select',
            options: specialityOptions,
            placeholder: 'No speciality',
            help: 'Appears in the speciality filter when admitting a patient.',
        },
    ];

    return (
        <MasterResourcePage
            title="Consultants"
            resource="consultants"
            rows={rows}
            showingHidden={showingHidden}
            sort={sort}
            direction={direction}
            columns={columns}
            fields={fields}
            addLabel="Add consultant"
            note="To appear in the admission form a doctor needs an active speciality."
        />
    );
}
