import MasterResourcePage from '../../Components/MasterResourcePage';

export default function Wards({ rows, showingHidden, sort, direction }) {
    const columns = [
        { label: 'Code', className: 'font-monospace fw-semibold', sortKey: 'code', render: (row) => row.code },
        { label: 'Ward name', sortKey: 'name', render: (row) => row.name },
        { label: 'Display order', sortKey: 'order', render: (row) => row.sort_order },
        { label: 'Beds', render: (row) => row.bedsCount },
    ];

    const fields = [
        { name: 'code', label: 'Ward code', type: 'text', required: true, placeholder: 'e.g. ICU 4', col: 'col-sm-6' },
        { name: 'name', label: 'Ward name', type: 'text', required: true, placeholder: 'e.g. ICU 4', col: 'col-sm-6' },
        { name: 'sort_order', label: 'Display order', type: 'number', default: 0, help: 'Lower numbers are listed first.' },
    ];

    return (
        <MasterResourcePage
            title="Wards"
            resource="wards"
            rows={rows}
            showingHidden={showingHidden}
            sort={sort}
            direction={direction}
            columns={columns}
            fields={fields}
            addLabel="Add ward"
            note="Blocked wards disappear from admission forms, bed lists and TV boards until restored."
        />
    );
}
