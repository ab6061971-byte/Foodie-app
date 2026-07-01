import { createContext, useCallback, useContext, useState } from 'react';
import { motion, AnimatePresence } from 'framer-motion';
import { CheckCircle, XCircle, Info, X } from 'lucide-react';

const ToastContext = createContext(null);

let toastId = 0;

export function ToastProvider({ children }) {
    const [toasts, setToasts] = useState([]);

    const dismiss = useCallback((id) => {
        setToasts((prev) => prev.filter((t) => t.id !== id));
    }, []);

    const toast = useCallback((message, type = 'success', duration = 3500) => {
        const id = ++toastId;
        setToasts((prev) => [...prev, { id, message, type }]);
        setTimeout(() => dismiss(id), duration);
    }, [dismiss]);

    const icons = {
        success: CheckCircle,
        error: XCircle,
        info: Info,
    };

    return (
        <ToastContext.Provider value={{ toast, dismiss }}>
            {children}
            <div className="toast-container" aria-live="polite" aria-atomic="true">
                <AnimatePresence>
                    {toasts.map((t) => {
                        const Icon = icons[t.type] || Info;
                        return (
                            <motion.div
                                key={t.id}
                                className={`toast toast--${t.type}`}
                                initial={{ opacity: 0, y: 16, scale: 0.95 }}
                                animate={{ opacity: 1, y: 0, scale: 1 }}
                                exit={{ opacity: 0, x: 80, scale: 0.95 }}
                                transition={{ type: 'spring', damping: 22, stiffness: 300 }}
                                role="alert"
                            >
                                <Icon size={20} className="toast__icon" />
                                <span className="toast__msg">{t.message}</span>
                                <button type="button" className="toast__close" onClick={() => dismiss(t.id)} aria-label="Dismiss">
                                    <X size={16} />
                                </button>
                            </motion.div>
                        );
                    })}
                </AnimatePresence>
            </div>
        </ToastContext.Provider>
    );
}

export function useToast() {
    const ctx = useContext(ToastContext);
    if (!ctx) throw new Error('useToast must be used within ToastProvider');
    return ctx;
}
