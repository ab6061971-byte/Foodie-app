import { useState } from 'react';
import { Link } from 'react-router-dom';
import { motion } from 'framer-motion';
import { Mail, ArrowLeft, CheckCircle } from 'lucide-react';
import { supabase } from '../config/supabase';
import FloatingInput from '../components/ui/FloatingInput';
import Button from '../components/ui/Button';

export default function ForgotPassword() {
    const [email, setEmail] = useState('');
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState('');
    const [sent, setSent] = useState(false);

    const handleSubmit = async (e) => {
        e.preventDefault();
        setLoading(true);
        setError('');

        try {
            const { error: resetError } = await supabase.auth.resetPasswordForEmail(email.trim(), {
                redirectTo: `${window.location.origin}/login`,
            });
            if (resetError) throw resetError;
            setSent(true);
        } catch (err) {
            setError(err.message || 'Failed to send reset email.');
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="auth-page">
            <div className="auth-visual">
                <Mail size={64} style={{ marginBottom: 24, opacity: 0.9 }} />
                <h2>Reset Your Password</h2>
                <p>We&apos;ll send you a secure link to reset your password and get back to ordering.</p>
            </div>
            <div className="auth-form-wrap">
                <motion.div className="auth-card" initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }}>
                    {sent ? (
                        <div style={{ textAlign: 'center' }}>
                            <div style={{ width: 64, height: 64, margin: '0 auto 16px', background: '#E8F5E9', borderRadius: '50%', display: 'flex', alignItems: 'center', justifyContent: 'center', color: 'var(--success)' }}>
                                <CheckCircle size={32} />
                            </div>
                            <h1>Check Your Email</h1>
                            <p className="auth-sub">We sent a password reset link to <strong>{email}</strong></p>
                            <Link to="/login"><Button variant="primary" size="lg" style={{ width: '100%', marginTop: 16 }}>Back to Sign In</Button></Link>
                        </div>
                    ) : (
                        <>
                            <h1>Forgot Password</h1>
                            <p className="auth-sub">Enter your email and we&apos;ll send a reset link</p>
                            <form onSubmit={handleSubmit}>
                                <FloatingInput id="email" type="email" label="Email Address" value={email} onChange={(e) => setEmail(e.target.value)} required />
                                {error && <p className="field-error" role="alert">{error}</p>}
                                <Button type="submit" variant="primary" size="lg" loading={loading} style={{ width: '100%', marginTop: 8 }}>Send Reset Link</Button>
                            </form>
                            <p className="auth-footer">
                                <Link to="/login" style={{ display: 'inline-flex', alignItems: 'center', gap: 6 }}><ArrowLeft size={16} /> Back to Sign In</Link>
                            </p>
                        </>
                    )}
                </motion.div>
            </div>
        </div>
    );
}
