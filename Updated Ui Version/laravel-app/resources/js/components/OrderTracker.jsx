const STEPS = [
    { key: 'pending', label: 'Placed', icon: '📋' },
    { key: 'preparing', label: 'Preparing', icon: '👨‍🍳' },
    { key: 'out_for_delivery', label: 'On the way', icon: '🛵' },
    { key: 'delivered', label: 'Delivered', icon: '✅' },
];

const STATUS_ORDER = ['pending', 'preparing', 'out_for_delivery', 'delivered'];

function getStepIndex(status) {
    if (status === 'cancelled') return -1;
    const idx = STATUS_ORDER.indexOf(status);
    return idx >= 0 ? idx : 0;
}

export default function OrderTracker({ status }) {
    const current = getStepIndex(status);
    const cancelled = status === 'cancelled';

    if (cancelled) {
        return (
            <div className="order-tracker order-tracker--cancelled" role="status">
                <span>Order cancelled</span>
            </div>
        );
    }

    return (
        <div className="order-tracker" role="list" aria-label="Order progress">
            {STEPS.map((step, i) => {
                const done = i < current;
                const active = i === current;
                return (
                    <div
                        key={step.key}
                        className={`order-tracker__step ${done ? 'done' : ''} ${active ? 'active' : ''}`}
                        role="listitem"
                        aria-current={active ? 'step' : undefined}
                    >
                        <div className="order-tracker__dot">
                            {done ? '✓' : step.icon}
                        </div>
                        <span className="order-tracker__label">{step.label}</span>
                    </div>
                );
            })}
        </div>
    );
}
