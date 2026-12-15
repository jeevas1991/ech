import MasterResourcePage from '../../Components/MasterResourcePage';

export default function Beds({ rows, showingHidden, wardOptions, sort, direction }) {
    const columns = [
        { label: 'Bed', className: 'font-monospace fw-semibold', sortKey: 'code', render: (row) => row.code },
        { label: 'Ward', sortKey: 'ward', render: (row) => row.wardCode ?? '—' },
        {
            label: 'Current status',
            render: (row) => (row.occupied
                ? <span className="ech-chip initiated">Occupied</span>
                : <span className="ech-chip vacant">Free</span>),
        },
    ];

    const fields = [
        {
            name: 'ward_id',
            label: 'Ward',
            type: 'select',
            required: true,
            options: wardOptions,
            placeholder: 'Select a ward…',
        },
        { name: 'code', label: 'Bed code', type: 'text', required: true, placeholder: 'e.g. ICU 1 - 10' },
    ];

    // Beds arrive ordered by ward; keep that order and group them into an
    // accordion so one ward's beds are visible at a time.
    const groups = [];

    rows.forEach((row) => {
        const key = String(row.ward_id ?? row.wardCode ?? 'none');
        const last = groups[groups.length - 1];

        if (last && last.key === key) {
            last.rows.push(row);

            return;
        }

        groups.push({
            key,
            label: row.wardCode ?? 'No ward',
            meta: row.wardName && row.wardName.toLowerCase() !== String(row.wardCode).toLowerCase() ? row.wardName : null,
            wardSort: row.wardSort ?? 0,
            rows: [row],
        });
    });

    // Ward order, then natural code order (ICU 1 … ICU 3, TETRA 1 … TETRA 4).
    groups.sort((a, b) => (a.wardSort - b.wardSort)
        || String(a.label).localeCompare(String(b.label), undefined, { numeric: true, sensitivity: 'base' }));

    return (
        <MasterResourcePage
            title="Ward Beds"
            resource="beds"
            rows={rows}
            groups={groups}
            showingHidden={showingHidden}
            sort={sort}
            direction={direction}
            columns={columns}
            fields={fields}
            addLabel="Add bed"
            note="A bed can only be blocked when no active patient is occupying it."
        />
    );
}
