import MasterResourcePage from '../../Components/MasterResourcePage';

export default function Departments({ rows, showingHidden, sort, direction }) {
    const columns = [
        { label: 'Code', className: 'font-monospace fw-semibold', sortKey: 'code', render: (row) => row.code },
        { label: 'Department name', sortKey: 'name', render: (row) => row.name },
        { label: 'Display order', sortKey: 'order', render: (row) => row.sort_order },
    ];

    const fields = [
        { name: 'code', label: 'Department code', type: 'text', required: true, placeholder: 'e.g. CARD', col: 'col-sm-5' },
        { name: 'name', label: 'Department name', type: 'text', required: true, placeholder: 'e.g. Cardiology', col: 'col-sm-7' },
        { name: 'sort_order', label: 'Display order', type: 'number', default: 0, help: 'Lower numbers are listed first.' },
    ];

    return (
        <MasterResourcePage
            title="Departments"
            resource="departments"
            rows={rows}
            showingHidden={showingHidden}
            sort={sort}
            direction={direction}
            columns={columns}
            fields={fields}
            addLabel="Add department"
            note="Blocked departments stay in the database and can be restored from the blocked view."
        />
    );
}
