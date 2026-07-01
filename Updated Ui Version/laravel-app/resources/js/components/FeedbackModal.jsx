import { useState } from 'react';
import { motion, AnimatePresence } from 'framer-motion';
import { Star, X } from 'lucide-react';
import { getCsrfToken } from '../config/supabase';
import Button from './ui/Button';
import { useToast } from '../context/ToastContext';

export default function FeedbackModal({ order, onClose, onSubmitted }) {
    const [rating, setRating] = useState(5);
    const [text, setText] = useState('');
    const [loading, setLoading] = useState(false);
    const { toast } = useToast();

    const handleSubmit = async (e) => {
        e.preventDefault();
        setLoading(true);
        try {
            const res = await fetch(`/api/orders/${order.id}/feedback`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                    Accept: 'application/json',
                },
                body: JSON.stringify({ rating, feedback: text }),
            });
            const data = await res.json();
            if (!res.ok || !data.success) throw new Error(data.message || 'Failed to submit review');
            toast('Thank you! Your review has been submitted.', 'success');
            onSubmitted?.(data.feedback);
            onClose();
        } catch (err) {
            toast(err.message, 'error');
        } finally {
            setLoading(false);
        }
    };

    return (
        <AnimatePresence>
            <motion.div className="modal-backdrop" initial={{ opacity: 0 }} animate={{ opacity: 1 }} exit={{ opacity: 0 }} onClick={onClose}>
                <motion.div
                    className="modal-content feedback-modal"
                    initial={{ scale: 0.92, y: 20 }}
                    animate={{ scale: 1, y: 0 }}
                    exit={{ scale: 0.92, y: 20 }}
                    onClick={(e) => e.stopPropagation()}
                    role="dialog"
                    aria-labelledby="feedback-title"
                >
                    <button type="button" className="modal-close" onClick={onClose} aria-label="Close"><X size={18} /></button>
                    <h2 id="feedback-title" className="page-title" style={{ fontSize: '1.375rem', marginBottom: 8 }}>Rate Your Order</h2>
                    <p style={{ color: 'var(--text-secondary)', fontSize: '0.875rem', marginBottom: 20 }}>{order.order_number}</p>

                    <form onSubmit={handleSubmit}>
                        <div className="star-rating" role="group" aria-label="Rating">
                            {[1, 2, 3, 4, 5].map((n) => (
                                <button
                                    key={n}
                                    type="button"
                                    className={`star-rating__btn ${n <= rating ? 'active' : ''}`}
                                    onClick={() => setRating(n)}
                                    aria-label={`${n} star${n > 1 ? 's' : ''}`}
                                >
                                    <Star size={28} fill={n <= rating ? 'var(--accent)' : 'none'} color={n <= rating ? 'var(--accent)' : '#ddd'} />
                                </button>
                            ))}
                        </div>
                        <textarea
                            className="feedback-textarea"
                            placeholder="Tell us about your experience (optional)"
                            value={text}
                            onChange={(e) => setText(e.target.value)}
                            rows={4}
                            maxLength={1000}
                        />
                        <Button type="submit" variant="primary" size="lg" loading={loading} style={{ width: '100%', marginTop: 16 }}>
                            Submit Review
                        </Button>
                    </form>
                </motion.div>
            </motion.div>
        </AnimatePresence>
    );
}
