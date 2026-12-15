import MasterResourcePage from '../../Components/MasterResourcePage';

export default function PaymentModes({ rows, showingHidden, sort, direction }) {
    const columns = [
        { label: 'Code', className: 'font-monospace fw-semibold', sortKey: 'code', render: (row) => row.code },
        { label: 'Name', sortKey: 'name', render: (row) => row.name },
        { label: 'Display order', sortKey: 'order', render: (row) => row.sort_order },
        { label: 'Active admissions', render: (row) => row.activeCount },
    ];

    const fields = [
        { name: 'code', label: 'Code', type: 'text', required: true, placeholder: 'e.g. INS', col: 'col-sm-5' },
        { name: 'name', label: 'Name', type: 'text', required: true, placeholder: 'e.g. Insurance', col: 'col-sm-7' },
        { name: 'sort_order', label: 'Display order', type: 'number', default: 0, help: 'Lower numbers are listed first.' },
    ];

    return (
        <MasterResourcePage
            title="Payment Modes"
            resource="payment-modes"
            rows={rows}
            showingHidden={showingHidden}
            sort={sort}
            direction={direction}
            columns={columns}
            fields={fields}
            addLabel="Add payment mode"
            note="Blocked modes can no longer be chosen on new admissions; past records keep their mode."
        />
    );
}
