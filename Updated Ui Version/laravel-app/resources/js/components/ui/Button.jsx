import { motion } from 'framer-motion';

export default function Button({
    children,
    variant = 'primary',
    size = 'md',
    className = '',
    loading = false,
    icon: Icon,
    ...props
}) {
    return (
        <motion.button
            className={`btn btn-${variant} btn-${size} ${className}`}
            whileHover={{ scale: props.disabled || loading ? 1 : 1.02 }}
            whileTap={{ scale: props.disabled || loading ? 1 : 0.97 }}
            disabled={loading || props.disabled}
            {...props}
        >
            {loading ? <span className="btn-spinner" aria-hidden="true" /> : Icon && <Icon size={18} strokeWidth={2.25} />}
            <span>{loading ? 'Please wait...' : children}</span>
        </motion.button>
    );
}
