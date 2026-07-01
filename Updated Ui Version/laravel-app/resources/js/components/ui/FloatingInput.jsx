import { useState } from 'react';

export default function FloatingInput({
    label,
    id,
    type = 'text',
    error,
    className = '',
    ...props
}) {
    const [focused, setFocused] = useState(false);
    const hasValue = props.value !== undefined && props.value !== '';

    return (
        <div className={`floating-field ${error ? 'has-error' : ''} ${className}`}>
            <div className={`floating-input-wrap ${focused || hasValue ? 'active' : ''}`}>
                <input
                    id={id}
                    type={type}
                    className="floating-input"
                    onFocus={() => setFocused(true)}
                    onBlur={() => setFocused(false)}
                    aria-invalid={!!error}
                    aria-describedby={error ? `${id}-error` : undefined}
                    {...props}
                />
                <label htmlFor={id} className="floating-label">{label}</label>
            </div>
            {error && <p id={`${id}-error`} className="field-error" role="alert">{error}</p>}
        </div>
    );
}

export function FloatingTextarea({ label, id, error, rows = 3, className = '', ...props }) {
    const [focused, setFocused] = useState(false);
    const hasValue = props.value !== undefined && props.value !== '';

    return (
        <div className={`floating-field ${error ? 'has-error' : ''} ${className}`}>
            <div className={`floating-input-wrap textarea-wrap ${focused || hasValue ? 'active' : ''}`}>
                <textarea
                    id={id}
                    rows={rows}
                    className="floating-input"
                    onFocus={() => setFocused(true)}
                    onBlur={() => setFocused(false)}
                    {...props}
                />
                <label htmlFor={id} className="floating-label">{label}</label>
            </div>
            {error && <p className="field-error" role="alert">{error}</p>}
        </div>
    );
}
