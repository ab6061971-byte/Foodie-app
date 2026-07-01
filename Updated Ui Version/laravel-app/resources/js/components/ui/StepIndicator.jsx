export default function StepIndicator({ steps, current }) {
    return (
        <div className="step-indicator" role="list" aria-label="Checkout progress">
            {steps.map((step, i) => {
                const done = i < current;
                const active = i === current;
                return (
                    <div
                        key={step}
                        className={`step-indicator__item ${done ? 'done' : ''} ${active ? 'active' : ''}`}
                        role="listitem"
                        aria-current={active ? 'step' : undefined}
                    >
                        <span className="step-indicator__dot">{done ? '✓' : i + 1}</span>
                        <span className="step-indicator__label">{step}</span>
                    </div>
                );
            })}
        </div>
    );
}
