import MasterResourcePage from '../../Components/MasterResourcePage';

export default function Specialities({ rows, showingHidden, sort, direction }) {
    const columns = [
        { label: 'Speciality', className: 'fw-semibold', sortKey: 'name', render: (row) => row.name },
        { label: 'Display order', sortKey: 'order', render: (row) => row.sort_order },
        { label: 'Consultants', render: (row) => row.consultantsCount },
    ];

    const fields = [
        { name: 'name', label: 'Speciality name', type: 'text', required: true, placeholder: 'e.g. Cardiology', col: 'col-sm-8' },
        { name: 'sort_order', label: 'Display order', type: 'number', default: 0, col: 'col-sm-4' },
    ];

    return (
        <MasterResourcePage
            title="Specialities"
            resource="specialities"
            rows={rows}
            showingHidden={showingHidden}
            sort={sort}
            direction={direction}
            columns={columns}
            fields={fields}
            addLabel="Add speciality"
            note="Blocked specialities no longer appear when admitting a patient; existing records keep their value."
        />
    );
}
