import { createContext, useContext, useEffect, useState, useCallback } from 'react';

const MenuContext = createContext(null);

const CACHE_KEY = 'foodie_menu_cache';
const CACHE_TS_KEY = 'foodie_menu_cache_ts';
const CACHE_TTL_MS = 5 * 60 * 1000;

let inflight = null;

function readCache() {
    try {
        const ts = sessionStorage.getItem(CACHE_TS_KEY);
        if (!ts || Date.now() - Number(ts) > CACHE_TTL_MS) return null;
        const raw = sessionStorage.getItem(CACHE_KEY);
        return raw ? JSON.parse(raw) : null;
    } catch {
        return null;
    }
}

function writeCache(data) {
    try {
        sessionStorage.setItem(CACHE_KEY, JSON.stringify(data));
        sessionStorage.setItem(CACHE_TS_KEY, String(Date.now()));
    } catch {
        /* storage full or unavailable */
    }
}

function fetchMenuItems() {
    if (!inflight) {
        inflight = fetch('/api/menu-items')
            .then((r) => {
                if (!r.ok) throw new Error('Menu fetch failed');
                return r.json();
            })
            .finally(() => {
                inflight = null;
            });
    }
    return inflight;
}

export function MenuProvider({ children }) {
    const [items, setItems] = useState(() => readCache() || []);
    const [loading, setLoading] = useState(() => !(readCache()?.length));

    const loadMenu = useCallback(async () => {
        try {
            const data = await fetchMenuItems();
            setItems(data);
            writeCache(data);
        } catch {
            /* keep cached data on failure */
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        loadMenu();
    }, [loadMenu]);

    return (
        <MenuContext.Provider value={{ items, loading, refresh: loadMenu }}>
            {children}
        </MenuContext.Provider>
    );
}

export function useMenu() {
    const ctx = useContext(MenuContext);
    if (!ctx) throw new Error('useMenu must be used within MenuProvider');
    return ctx;
}
