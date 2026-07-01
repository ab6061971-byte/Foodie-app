import { useState } from 'react';
import { Link, useNavigate, useSearchParams } from 'react-router-dom';
import { motion } from 'framer-motion';
import { LOGO_SRC } from '../constants/brand';
import { saveSession, supabase } from '../config/supabase';
import FloatingInput from '../components/ui/FloatingInput';
import Button from '../components/ui/Button';

export default function Login() {
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');
    const [error, setError] = useState('');
    const [loading, setLoading] = useState(false);
    const navigate = useNavigate();
    const [params] = useSearchParams();

    const handleSubmit = async (e) => {
        e.preventDefault();
        setLoading(true);
        setError('');

        try {
            const { data, error: authError } = await supabase.auth.signInWithPassword({ email: email.trim(), password });
            if (authError) {
                throw new Error(authError.message.includes('Invalid') ? 'Invalid email or password.' : authError.message);
            }
            if (data.session) {
                saveSession(data.session);
                navigate(params.get('redirect') || '/');
            }
        } catch (err) {
            setError(err.message);
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="auth-page">
            <div className="auth-visual">
                <img src={LOGO_SRC} alt="Foodie" className="brand-logo-img" width={72} height={72} style={{ marginBottom: 24 }} />
                <h2>Welcome Back, Foodie</h2>
                <p>Sign in to track orders, save favorites, and enjoy a seamless ordering experience.</p>
            </div>
            <div className="auth-form-wrap">
                <motion.div className="auth-card" initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }}>
                    <h1>Sign In</h1>
                    <p className="auth-sub">Enter your credentials to continue</p>

                    <form onSubmit={handleSubmit}>
                        <FloatingInput id="email" type="email" label="Email Address" value={email} onChange={(e) => setEmail(e.target.value)} required />
                        <FloatingInput id="password" type="password" label="Password" value={password} onChange={(e) => setPassword(e.target.value)} required />
                        {error && <p className="field-error" role="alert">{error}</p>}
                        <div style={{ textAlign: 'right', marginBottom: 16 }}>
                            <Link to="/forgot-password" style={{ fontSize: '0.8125rem', color: 'var(--primary)', fontWeight: 600, textDecoration: 'none' }}>Forgot password?</Link>
                        </div>
                        <Button type="submit" variant="primary" size="lg" loading={loading} style={{ width: '100%' }}>Sign In</Button>
                    </form>

                    <p className="auth-footer">
                        Don&apos;t have an account? <Link to="/signup">Create one</Link>
                    </p>
                </motion.div>
            </div>
        </div>
    );
}
