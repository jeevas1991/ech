import { useEffect, useMemo, useRef, useState } from 'react';
import { cx } from '../lib/format';

/**
 * Searchable single-select (combobox).
 *
 * options: [{ value, label, group?, hint?, disabled?, keywords? }]
 * The trigger looks like a Bootstrap select; the panel adds a search field,
 * grouping, keyboard navigation and disabled entries (e.g. occupied beds).
 */
export default function SearchableSelect({
    options = [],
    value,
    onChange,
    placeholder = 'Select…',
    searchPlaceholder = 'Type to search…',
    emptyMessage = 'No matches',
    disabled = false,
    ariaLabel,
}) {
    const [open, setOpen] = useState(false);
    const [query, setQuery] = useState('');
    const [highlight, setHighlight] = useState(0);
    const boxRef = useRef(null);
    const inputRef = useRef(null);

    const selected = options.find((option) => String(option.value) === String(value ?? ''));

    const filtered = useMemo(() => {
        const needle = query.trim().toLowerCase();

        if (needle === '') {
            return options;
        }

        return options.filter((option) =>
            `${option.label} ${option.group ?? ''} ${option.keywords ?? ''}`.toLowerCase().includes(needle),
        );
    }, [options, query]);

    useEffect(() => {
        if (!open) {
            return undefined;
        }

        setQuery('');
        setHighlight(0);
        window.setTimeout(() => inputRef.current?.focus(), 0);

        const onPointerDown = (event) => {
            if (boxRef.current && !boxRef.current.contains(event.target)) {
                setOpen(false);
            }
        };

        document.addEventListener('mousedown', onPointerDown);

        return () => document.removeEventListener('mousedown', onPointerDown);
    }, [open]);

    const choose = (option) => {
        if (!option || option.disabled) {
            return;
        }

        onChange(option.value);
        setOpen(false);
    };

    const onKeyDown = (event) => {
        if (event.key === 'ArrowDown') {
            event.preventDefault();
            setHighlight((index) => Math.min(index + 1, filtered.length - 1));
        } else if (event.key === 'ArrowUp') {
            event.preventDefault();
            setHighlight((index) => Math.max(index - 1, 0));
        } else if (event.key === 'Enter') {
            event.preventDefault();
            choose(filtered[highlight]);
        } else if (event.key === 'Escape') {
            event.preventDefault();
            setOpen(false);
        }
    };

    let lastGroup = null;

    return (
        <div className="ech-combo" ref={boxRef}>
            <button
                type="button"
                className={cx('form-select text-start ech-combo-trigger', !selected && 'text-muted', open && 'is-open')}
                aria-label={ariaLabel}
                aria-expanded={open}
                aria-haspopup="listbox"
                disabled={disabled}
                onClick={() => setOpen((current) => !current)}
                onKeyDown={(event) => {
                    if (event.key === 'ArrowDown' || event.key === 'Enter' || event.key === ' ') {
                        event.preventDefault();
                        setOpen(true);
                    }
                }}
            >
                <span className="text-truncate">{selected ? selected.label : placeholder}</span>
                <i className={cx('bi small ms-2', open ? 'bi-chevron-up' : 'bi-chevron-down')} />
            </button>

            {open && (
                <div className="ech-combo-panel">
                    <input
                        ref={inputRef}
                        type="text"
                        className="form-control form-control-sm ech-combo-search"
                        placeholder={searchPlaceholder}
                        value={query}
                        onChange={(event) => {
                            setQuery(event.target.value);
                            setHighlight(0);
                        }}
                        onKeyDown={onKeyDown}
                        aria-label={searchPlaceholder}
                    />

                    <ul className="ech-combo-list" role="listbox">
                        {filtered.length === 0 && <li className="ech-combo-empty">{emptyMessage}</li>}

                        {filtered.map((option, index) => {
                            const showGroup = Boolean(option.group) && option.group !== lastGroup;
                            lastGroup = option.group ?? lastGroup;

                            return (
                                <li key={`${option.value}-${index}`}>
                                    {showGroup && <div className="ech-combo-group">{option.group}</div>}
                                    <button
                                        type="button"
                                        role="option"
                                        aria-selected={String(option.value) === String(value ?? '')}
                                        className={cx(
                                            'ech-combo-item',
                                            String(option.value) === String(value ?? '') && 'is-selected',
                                            index === highlight && 'is-highlighted',
                                            option.disabled && 'is-disabled',
                                        )}
                                        disabled={option.disabled}
                                        onMouseEnter={() => setHighlight(index)}
                                        onClick={() => choose(option)}
                                    >
                                        <span>{option.label}</span>
                                        {option.hint && <span className="ech-combo-hint">{option.hint}</span>}
                                    </button>
                                </li>
                            );
                        })}
                    </ul>
                </div>
            )}
        </div>
    );
}
