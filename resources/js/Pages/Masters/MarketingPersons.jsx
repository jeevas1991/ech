import MasterResourcePage from '../../Components/MasterResourcePage';

export default function MarketingPersons({ rows, showingHidden, sort, direction }) {
    const columns = [
        { label: 'Name', className: 'fw-semibold', sortKey: 'name', render: (row) => row.name },
        { label: 'Mobile', className: 'text-nowrap', sortKey: 'mobile', render: (row) => row.mobile ?? '—' },
        { label: 'Email', sortKey: 'email', render: (row) => row.email ?? '—' },
        { label: 'WhatsApp', className: 'text-nowrap', render: (row) => row.whatsapp ?? '—' },
        { label: 'Address', render: (row) => row.address ?? '—' },
    ];

    const fields = [
        { name: 'name', label: 'Name', type: 'text', required: true, placeholder: 'e.g. Ravi Kumar' },
        { name: 'mobile', label: 'Mobile', type: 'tel', placeholder: '9876543210', col: 'col-sm-6' },
        { name: 'whatsapp', label: 'WhatsApp', type: 'tel', placeholder: '9876543210', col: 'col-sm-6' },
        { name: 'email', label: 'Email', type: 'email', placeholder: 'name@example.com' },
        { name: 'address', label: 'Address', type: 'textarea', placeholder: 'Street, city, state, PIN' },
    ];

    return (
        <MasterResourcePage
            title="Marketing Persons"
            resource="marketing-persons"
            rows={rows}
            showingHidden={showingHidden}
            sort={sort}
            direction={direction}
            columns={columns}
            fields={fields}
            addLabel="Add marketing person"
            note="Blocked marketing persons stay in the database and can be restored from the blocked view."
        />
    );
}
