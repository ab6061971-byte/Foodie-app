import { createContext, useContext, useEffect, useState } from 'react';
import { clearSession, getStoredSession, saveSession, supabase } from '../config/supabase';

const AuthContext = createContext(null);

export function AuthProvider({ children }) {
    const [user, setUser] = useState(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        const stored = getStoredSession();
        if (stored?.user) {
            setUser(stored.user);
        }

        const { data: { subscription } } = supabase.auth.onAuthStateChange((event, session) => {
            if (session?.user) {
                saveSession(session);
                setUser(session.user);
            } else if (event === 'SIGNED_OUT') {
                clearSession();
                setUser(null);
            }
            setLoading(false);
        });

        supabase.auth.getSession().then(({ data: { session } }) => {
            if (session?.user) {
                saveSession(session);
                setUser(session.user);
            }
            setLoading(false);
        });

        return () => subscription.unsubscribe();
    }, []);

    const logout = async () => {
        await supabase.auth.signOut();
        clearSession();
        setUser(null);
    };

    const displayName = user
        ? (user.user_metadata?.full_name || user.email?.split('@')[0] || 'Foodie')
        : null;

    return (
        <AuthContext.Provider value={{ user, displayName, loading, logout }}>
            {children}
        </AuthContext.Provider>
    );
}

export function useAuth() {
    return useContext(AuthContext);
}
