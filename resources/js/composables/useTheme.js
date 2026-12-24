import { ref, onMounted, onUnmounted } from 'vue';

const STORAGE_KEY = 'color-scheme';

function readStoredScheme() {
    try {
        const val = localStorage.getItem(STORAGE_KEY);
        return val === 'light' || val === 'dark' ? val : null;
    } catch {
        return null;
    }
}

function getSystemScheme() {
    if (typeof window === 'undefined' || !window.matchMedia) return 'light';
    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
}

function applyMetaScheme(storedScheme) {
    const meta = document.querySelector('meta[name="color-scheme"]');
    if (meta) {
        meta.content = storedScheme ?? 'light dark';
    }
    const resolved = storedScheme ?? getSystemScheme();
    const themeMeta = document.querySelector('meta[name="theme-color"]');
    if (themeMeta) {
        themeMeta.content = resolved === 'dark' ? '#0A1324' : '#0E1C36';
    }
}

export function useTheme() {
    const storedScheme = ref(readStoredScheme());
    const resolvedTheme = ref(storedScheme.value ?? getSystemScheme());

    const syncResolved = () => {
        resolvedTheme.value = storedScheme.value ?? getSystemScheme();
        applyMetaScheme(storedScheme.value);
    };

    // Modern Web Guidance: two-state toggle that reverts to system default when matching OS
    const toggleTheme = () => {
        const currentRendered = storedScheme.value ?? getSystemScheme();
        const target = currentRendered === 'dark' ? 'light' : 'dark';
        const system = getSystemScheme();

        if (target !== system) {
            storedScheme.value = target;
            try {
                localStorage.setItem(STORAGE_KEY, target);
            } catch {
                // Storage unavailable; still apply in-memory override
            }
        } else {
            storedScheme.value = null;
            try {
                localStorage.removeItem(STORAGE_KEY);
            } catch {
                // Storage unavailable
            }
        }

        syncResolved();
    };

    let mediaQuery = null;

    const handleSystemChange = () => {
        // Keep stored value intact if user explicitly pinned a scheme
        syncResolved();
    };

    const handleStorage = (event) => {
        if (event.key === STORAGE_KEY) {
            storedScheme.value = readStoredScheme();
            syncResolved();
        }
    };

    onMounted(() => {
        syncResolved();
        if (window.matchMedia) {
            mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
            mediaQuery.addEventListener?.('change', handleSystemChange);
        }
        window.addEventListener('storage', handleStorage);
    });

    onUnmounted(() => {
        mediaQuery?.removeEventListener?.('change', handleSystemChange);
        window.removeEventListener('storage', handleStorage);
    });

    return {
        resolvedTheme,
        toggleTheme,
    };
}
