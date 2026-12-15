import { router } from '@inertiajs/react';
import { cx, formatElapsed } from '../lib/format';

export default function StepButtons({ occupant, steps, now, permissions }) {
    const submit = (step) => {
        router.post(
            `/admissions/${occupant.id}/steps`,
            { step },
            { preserveScroll: true },
        );
    };

    return (
        <div className="d-flex flex-wrap gap-2">
            {steps.map((step) => {
                const state = occupant.steps[step.value] ?? { done: false, at: null };
                const allowed = permissions.includes(step.permission);

                return (
                    <button
                        key={step.value}
                        type="button"
                        className={cx('btn btn-sm', state.done ? 'btn-success' : 'btn-outline-primary')}
                        disabled={state.done || !allowed}
                        title={allowed ? undefined : 'Your role cannot record this step'}
                        onClick={() => submit(step.value)}
                    >
                        {state.done ? '✓ ' : ''}
                        {step.label}
                        <span className="ms-1 small opacity-75">
                            {state.done
                                ? formatElapsed(occupant.initiatedAt, new Date(state.at).getTime())
                                : formatElapsed(occupant.initiatedAt, now)}
                        </span>
                    </button>
                );
            })}
        </div>
    );
}
