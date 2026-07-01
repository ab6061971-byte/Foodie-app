import { motion, AnimatePresence } from 'framer-motion';
import { Sparkles, Truck, Shield, X } from 'lucide-react';
import Button from './ui/Button';

export default function WelcomeModal({ onClose }) {
    return (
        <AnimatePresence>
            <motion.div
                className="modal-backdrop"
                initial={{ opacity: 0 }}
                animate={{ opacity: 1 }}
                exit={{ opacity: 0 }}
                onClick={onClose}
                role="dialog"
                aria-modal="true"
                aria-labelledby="welcome-title"
            >
                <motion.div
                    className="modal-content"
                    style={{ textAlign: 'center', padding: '40px 32px' }}
                    initial={{ scale: 0.9, y: 24 }}
                    animate={{ scale: 1, y: 0 }}
                    exit={{ scale: 0.9, y: 24 }}
                    transition={{ type: 'spring', damping: 24, stiffness: 300 }}
                    onClick={(e) => e.stopPropagation()}
                >
                    <button type="button" className="modal-close" onClick={onClose} aria-label="Close welcome dialog">
                        <X size={18} />
                    </button>
                    <div style={{ width: 72, height: 72, margin: '0 auto 20px', background: 'var(--primary-light)', borderRadius: '50%', display: 'flex', alignItems: 'center', justifyContent: 'center', color: 'var(--primary)' }}>
                        <Sparkles size={36} />
                    </div>
                    <h2 id="welcome-title" className="page-title" style={{ marginBottom: 12 }}>Welcome to Foodie</h2>
                    <p className="page-subtitle" style={{ margin: '0 auto 24px' }}>
                        Pakistan&apos;s premium food experience — bold flavors, lightning delivery, unforgettable taste.
                    </p>
                    <div style={{ display: 'flex', gap: 12, justifyContent: 'center', flexWrap: 'wrap', marginBottom: 28 }}>
                        {[
                            { icon: Sparkles, label: 'Premium Quality' },
                            { icon: Truck, label: '30 Min Delivery' },
                            { icon: Shield, label: 'Secure Orders' },
                        ].map(({ icon: Icon, label }) => (
                            <div key={label} style={{ padding: '10px 16px', background: 'var(--bg)', borderRadius: 12, fontSize: '0.8125rem', fontWeight: 600, display: 'flex', alignItems: 'center', gap: 8 }}>
                                <Icon size={16} color="var(--primary)" /> {label}
                            </div>
                        ))}
                    </div>
                    <Button variant="primary" size="lg" onClick={onClose}>Start Ordering</Button>
                </motion.div>
            </motion.div>
        </AnimatePresence>
    );
}
