import { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { motion } from 'framer-motion';
import { Sparkles } from 'lucide-react';
import { saveSession, supabase } from '../config/supabase';
import FloatingInput from '../components/ui/FloatingInput';
import Button from '../components/ui/Button';

export default function Signup() {
    const [name, setName] = useState('');
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');
    const [confirm, setConfirm] = useState('');
    const [error, setError] = useState('');
    const [loading, setLoading] = useState(false);
    const navigate = useNavigate();

    const handleSubmit = async (e) => {
        e.preventDefault();
        if (password !== confirm) { setError('Passwords do not match.'); return; }
        if (password.length < 6) { setError('Password must be at least 6 characters.'); return; }

        setLoading(true);
        setError('');

        try {
            const { data, error: signUpError } = await supabase.auth.signUp({
                email: email.trim(),
                password,
                options: { data: { full_name: name } },
            });

            if (signUpError) {
                if (signUpError.message?.includes('already')) {
                    const { data: signInData, error: signInError } = await supabase.auth.signInWithPassword({ email: email.trim(), password });
                    if (!signInError && signInData.session) {
                        saveSession(signInData.session);
                        navigate('/');
                        return;
                    }
                }
                throw signUpError;
            }

            if (data.session) {
                saveSession(data.session);
                navigate('/');
            } else {
                const { data: signInData, error: signInError } = await supabase.auth.signInWithPassword({ email: email.trim(), password });
                if (!signInError && signInData.session) {
                    saveSession(signInData.session);
                    navigate('/');
                } else {
                    navigate('/login');
                }
            }
        } catch (err) {
            setError(err.message || 'Signup failed. Please try again.');
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="auth-page">
            <div className="auth-visual">
                <Sparkles size={64} style={{ marginBottom: 24, opacity: 0.9 }} />
                <h2>Join the Foodie Family</h2>
                <p>Create your account and unlock premium food delivery at your fingertips.</p>
            </div>
            <div className="auth-form-wrap">
                <motion.div className="auth-card" initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }}>
                    <h1>Create Account</h1>
                    <p className="auth-sub">Start your culinary journey today</p>

                    <form onSubmit={handleSubmit}>
                        <FloatingInput id="name" label="Full Name" value={name} onChange={(e) => setName(e.target.value)} required />
                        <FloatingInput id="email" type="email" label="Email Address" value={email} onChange={(e) => setEmail(e.target.value)} required />
                        <FloatingInput id="password" type="password" label="Password" value={password} onChange={(e) => setPassword(e.target.value)} required />
                        <FloatingInput id="confirm" type="password" label="Confirm Password" value={confirm} onChange={(e) => setConfirm(e.target.value)} required />
                        {error && <p className="field-error" role="alert">{error}</p>}
                        <Button type="submit" variant="primary" size="lg" loading={loading} style={{ width: '100%', marginTop: 8 }}>Create Account</Button>
                    </form>

                    <p className="auth-footer">
                        Already have an account? <Link to="/login">Sign in</Link>
                    </p>
                </motion.div>
            </div>
        </div>
    );
}
