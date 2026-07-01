import { motion } from 'framer-motion';

export default function EmptyState({ icon: Icon, title, description, action }) {
    return (
        <motion.div
            className="empty-state"
            initial={{ opacity: 0, y: 16 }}
            animate={{ opacity: 1, y: 0 }}
        >
            {Icon && (
                <div className="empty-state__icon" aria-hidden="true">
                    <Icon size={48} strokeWidth={1.5} />
                </div>
            )}
            <h2 className="empty-state__title">{title}</h2>
            {description && <p className="empty-state__desc">{description}</p>}
            {action}
        </motion.div>
    );
}
