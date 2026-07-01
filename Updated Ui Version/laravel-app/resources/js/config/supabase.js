import { createClient } from '@supabase/supabase-js';

const SUPABASE_URL = 'https://cgqpppfxcavmqyjlrvhs.supabase.co';
const SUPABASE_ANON_KEY = 'sb_publishable_8g2Ojjl2-80D5MUBVjlvDw_g3HE2TUx';

export const supabase = createClient(SUPABASE_URL, SUPABASE_ANON_KEY);

export const SESSION_KEY = 'supabase_session';

export function saveSession(session) {
    const sessionData = {
        access_token: session.access_token,
        refresh_token: session.refresh_token,
        expires_at: session.expires_at,
        user: session.user,
    };
    localStorage.setItem(SESSION_KEY, JSON.stringify(sessionData));
}

export function clearSession() {
    localStorage.removeItem(SESSION_KEY);
}

export function getStoredSession() {
    try {
        const raw = localStorage.getItem(SESSION_KEY);
        if (!raw) return null;
        const data = JSON.parse(raw);
        if (!data.access_token || !data.user) return null;
        if (data.expires_at) {
            const expiresAt = typeof data.expires_at === 'number'
                ? data.expires_at * 1000
                : new Date(data.expires_at).getTime();
            if (expiresAt < Date.now()) {
                clearSession();
                return null;
            }
        }
        return data;
    } catch {
        return null;
    }
}

export function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}
