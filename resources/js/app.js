import Alpine from 'alpinejs';
import Swal from 'sweetalert2';
import { Notyf } from 'notyf';
import 'notyf/notyf.min.css';
import {
    Activity, AlertCircle, AlertTriangle, ArrowDown, ArrowDownLeft, ArrowLeft, ArrowRight, ArrowUp, ArrowUpRight,
    Award, BadgeCheck, Bell, BellOff, BookOpen, Briefcase, Building2, Calendar, CalendarCheck2, CalendarDays,
    CalendarOff, CalendarX, Camera, CameraOff, ChartNoAxesColumn, Check, CheckCircle, CheckCircle2, ChevronDown,
    ChevronLeft, ChevronRight, CircleAlert, CircleCheck, CircleX, ClipboardCheck, ClipboardList, Clock, Code,
    Command, CornerDownLeft, Crown, Database, Download, Edit3, ExternalLink, Eye, EyeOff, FileSpreadsheet, FileText,
    Filter, FolderGit2, Globe, GraduationCap, Handshake, HardDriveDownload, HeartPulse, History, Home, House,
    IdCard, Image, ImageOff, Images, Inbox, Info, KeyRound, Landmark, Layers, LayoutDashboard, Link2, ListChecks,
    Lock, LockKeyhole, LogIn, LogOut, Mail, MapPin, MapPinOff, Medal, Megaphone, Menu, MessageCircle, MessageSquare,
    MessageSquareHeart, Moon, MoreVertical, Network, NotebookPen, PanelLeft, Paperclip, Pencil, Phone, Pin, Play,
    Plus, PlusCircle, Printer, QrCode, Quote, Receipt, RefreshCw, Rocket, RotateCcw, Save, Scale, School, Search,
    Send, Settings, ShieldAlert, ShieldCheck, ShieldX, Siren, SlidersHorizontal, Smile, Sparkles, SprayCan, Star,
    Sun, SunMoon, Target, Trash2, TriangleAlert, Trophy, Upload, UserCheck, UserPlus, UserRound, UserRoundCheck,
    UserRoundX, Users, UsersRound, UserX, Wallet, WandSparkles, X,
    createIcons,
} from 'lucide';

/* Tree-shaken Lucide icon registry + kompatibilitas alias */
const iconRegistry = {
    Activity, AlertCircle, AlertTriangle, ArrowDown, ArrowDownLeft, ArrowLeft, ArrowRight, ArrowUp, ArrowUpRight,
    Award, BadgeCheck, Bell, BellOff, BookOpen, Briefcase, Building2, Calendar, CalendarCheck2, CalendarDays,
    CalendarOff, CalendarX, Camera, CameraOff, ChartNoAxesColumn, Check, CheckCircle, CheckCircle2, ChevronDown,
    ChevronLeft, ChevronRight, CircleAlert, CircleCheck, CircleX, ClipboardCheck, ClipboardList, Clock, Code,
    Command, CornerDownLeft, Crown, Database, Download, Edit3, ExternalLink, Eye, EyeOff, FileSpreadsheet, FileText,
    Filter, FolderGit2, Globe, GraduationCap, Handshake, HardDriveDownload, HeartPulse, History, Home, House,
    IdCard, Image, ImageOff, Images, Inbox, Info, KeyRound, Landmark, Layers, LayoutDashboard, Link2, ListChecks,
    Lock, LockKeyhole, LogIn, LogOut, Mail, MapPin, MapPinOff, Medal, Megaphone, Menu, MessageCircle, MessageSquare,
    MessageSquareHeart, Moon, MoreVertical, Network, NotebookPen, PanelLeft, Paperclip, Pencil, Phone, Pin, Play,
    Plus, PlusCircle, Printer, QrCode, Quote, Receipt, RefreshCw, Rocket, RotateCcw, Save, Scale, School, Search,
    Send, Settings, ShieldAlert, ShieldCheck, ShieldX, Siren, SlidersHorizontal, Smile, Sparkles, SprayCan, Star,
    Sun, SunMoon, Target, Trash2, Trophy, Upload, UserCheck, UserPlus, UserRound, UserRoundCheck,
    UserRoundX, Users, UsersRound, UserX, Wallet, WandSparkles, X,
    Github: FolderGit2,
    Linkedin: Briefcase,
    Incognito: EyeOff,
    ShieldHeart: MessageSquareHeart,
};

window.Alpine = Alpine;
window.Swal = Swal;

/* Toast sukses / gagal */
window.notyf = new Notyf({
    duration: 4000,
    position: { x: 'right', y: 'top' },
    dismissible: true,
    ripple: false,
    types: [
        { type: 'success', background: '#16A34A' },
        { type: 'error', background: '#DC2626' },
    ],
});

/* Lucide icons: <i data-lucide="home"></i> */
window.refreshIcons = () => createIcons({ icons: iconRegistry });

/* Preferensi reduksi gerak (aksesibilitas & hemat baterai) */
const prefersReducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* Dark mode (disimpan di localStorage) */
Alpine.data('themeToggle', () => ({
    dark: document.documentElement.classList.contains('dark'),
    toggle() {
        this.dark = !this.dark;
        document.documentElement.classList.toggle('dark', this.dark);
        try {
            localStorage.setItem('theme', this.dark ? 'dark' : 'light');
        } catch (e) { /* abaikan */ }
        window.dispatchEvent(new CustomEvent('theme-changed', { detail: { dark: this.dark } }));
        this.$nextTick(() => window.refreshIcons());
    },
}));

/* Animated Count-Up sekali saat masuk viewport (zero polling interval) */
Alpine.data('countUp', (target = 0, suffix = '', prefix = '') => ({
    display: `${prefix}${Number(target) || 0}${suffix}`,
    ran: false,
    init() {
        const endVal = Number(target) || 0;
        if (endVal <= 0 || prefersReducedMotion() || !('IntersectionObserver' in window)) {
            this.display = `${prefix}${endVal}${suffix}`;
            return;
        }
        const observer = new IntersectionObserver((entries) => {
            if (!entries[0]?.isIntersecting || this.ran) return;
            this.ran = true;
            observer.disconnect();
            const duration = 650;
            const start = performance.now();
            const step = (now) => {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                const val = Math.round(eased * endVal);
                this.display = `${prefix}${val}${suffix}`;
                if (progress < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        }, { threshold: 0.2 });
        observer.observe(this.$el);
    },
}));

/* Command Palette (⌘K / Ctrl+K) untuk navigasi cepat panel internal */
Alpine.data('commandPalette', (items = []) => ({
    open: false,
    query: '',
    selected: 0,
    items,
    init() {
        window.addEventListener('keydown', (e) => {
            if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                this.toggle();
            }
        });
        window.addEventListener('open-command-palette', () => this.show());
    },
    show() {
        this.open = true;
        this.query = '';
        this.selected = 0;
        this.$nextTick(() => {
            this.$refs.cmdInput?.focus();
            window.refreshIcons();
        });
    },
    toggle() {
        this.open ? this.close() : this.show();
    },
    close() {
        this.open = false;
    },
    get filtered() {
        const q = this.query.trim().toLowerCase();
        if (!q) return this.items.slice(0, 9);
        return this.items.filter((i) =>
            i.label.toLowerCase().includes(q) ||
            (i.group && i.group.toLowerCase().includes(q)) ||
            (i.keywords && i.keywords.toLowerCase().includes(q))
        ).slice(0, 10);
    },
    move(dir) {
        const len = this.filtered.length;
        if (!len) return;
        this.selected = (this.selected + dir + len) % len;
    },
    go(item = null) {
        const target = item || this.filtered[this.selected];
        if (!target) return;
        if (target.action === 'toggle-theme') {
            const isDark = !document.documentElement.classList.contains('dark');
            document.documentElement.classList.toggle('dark', isDark);
            try { localStorage.setItem('theme', isDark ? 'dark' : 'light'); } catch (e) {}
            window.dispatchEvent(new CustomEvent('theme-changed', { detail: { dark: isDark } }));
            this.close();
            this.$nextTick(() => window.refreshIcons());
            return;
        }
        if (target.url) window.location.href = target.url;
    },
}));

/* Lonceng notifikasi: gunakan data awal server (0 request tambahan saat load) + polling 45 detik */
Alpine.data('notifBell', (urls) => ({
    open: false,
    count: urls.initial?.count ?? 0,
    items: urls.initial?.items ?? [],
    timer: null,
    init() {
        if (!urls.initial) {
            this.fetchUnread();
        }
        this.timer = setInterval(() => this.fetchUnread(), 45000);
    },
    async fetchUnread() {
        try {
            const res = await fetch(urls.unread, { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
            if (!res.ok) return;
            const data = await res.json();
            this.count = data.count;
            this.items = data.items;
            this.$nextTick(() => window.refreshIcons());
        } catch (e) { /* jaringan putus: abaikan */ }
    },
    async post(url) {
        await fetch(url, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            credentials: 'same-origin',
        });
    },
    async markRead(item) {
        await this.post(urls.read.replace('__ID__', item.id));
        if (item.link) {
            window.location.href = item.link;
        } else {
            this.fetchUnread();
        }
    },
    async markAll() {
        await this.post(urls.readAll);
        this.fetchUnread();
    },
}));

/* Konfirmasi SweetAlert untuk form dengan atribut data-confirm */
document.addEventListener('submit', async (e) => {
    const form = e.target;
    const message = form.dataset?.confirm;

    if (!message || form.dataset.confirmed === '1') return;

    e.preventDefault();

    const result = await Swal.fire({
        title: form.dataset.confirmTitle ?? 'Apakah kamu yakin?',
        text: message,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: form.dataset.confirmOk ?? 'Ya, lanjutkan',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#DC2626',
        reverseButtons: true,
    });

    if (result.isConfirmed) {
        form.dataset.confirmed = '1';
        form.submit();
    }
});

/* Unified Scroll Reveal + Stagger Engine (satu IntersectionObserver, auto-unobserve) */
const initScrollReveal = () => {
    // Terapkan index delay stagger untuk grid dengan [data-stagger]
    document.querySelectorAll('[data-stagger]').forEach((container) => {
        const step = Number(container.dataset.staggerStep || 55);
        const cap = Number(container.dataset.staggerCap || 385);
        Array.from(container.children).forEach((child, idx) => {
            if (!child.classList.contains('reveal-on-scroll') && !child.classList.contains('reveal-scale')) {
                child.classList.add('reveal-on-scroll');
            }
            if (!child.style.transitionDelay) {
                child.style.transitionDelay = `${Math.min(idx * step, cap)}ms`;
            }
        });
    });

    const targets = document.querySelectorAll('.reveal-on-scroll, .reveal-scale, .reveal-left, .reveal-right');
    if (!targets.length) return;

    if (prefersReducedMotion() || !('IntersectionObserver' in window)) {
        targets.forEach((el) => el.classList.add('is-revealed'));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            el.classList.add('is-revealed');
            el.addEventListener('transitionend', () => {
                el.style.willChange = 'auto';
            }, { once: true });
            observer.unobserve(el);
        });
    }, { threshold: 0.08, rootMargin: '0px 0px -24px 0px' });

    targets.forEach((el) => observer.observe(el));
};

/* Top Scroll Progress Bar (GPU scaleX tanpa layout reflow) */
const initScrollProgress = () => {
    const bar = document.getElementById('scroll-progress-bar');
    if (!bar) return;

    let ticking = false;
    const update = () => {
        const scrollTop = window.scrollY || document.documentElement.scrollTop;
        const max = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const ratio = max > 0 ? Math.min(1, Math.max(0, scrollTop / max)) : 0;
        bar.style.transform = `scaleX(${ratio})`;
        ticking = false;
    };

    window.addEventListener('scroll', () => {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(update);
    }, { passive: true });
    update();
};

/* Interactive Cursor Spotlight Glow (hemat CPU/GPU: rAF berhenti otomatis saat kursor diam) */
const initCursorSpotlight = () => {
    if (prefersReducedMotion() || window.matchMedia('(pointer: coarse)').matches) return;

    let spotlight = document.querySelector('.cursor-spotlight');
    if (!spotlight) {
        spotlight = document.createElement('div');
        spotlight.className = 'cursor-spotlight opacity-0';
        document.body.appendChild(spotlight);
    }

    let mouseX = -1000, mouseY = -1000;
    let spotX = -1000, spotY = -1000;
    let rafId = null;

    const tick = () => {
        const dx = mouseX - spotX;
        const dy = mouseY - spotY;
        spotX += dx * 0.22;
        spotY += dy * 0.22;
        spotlight.style.transform = `translate3d(${spotX}px, ${spotY}px, 0)`;

        if (Math.abs(dx) > 0.5 || Math.abs(dy) > 0.5) {
            rafId = requestAnimationFrame(tick);
        } else {
            spotX = mouseX;
            spotY = mouseY;
            spotlight.style.transform = `translate3d(${spotX}px, ${spotY}px, 0)`;
            rafId = null;
        }
    };

    window.addEventListener('mousemove', (e) => {
        mouseX = e.clientX;
        mouseY = e.clientY;
        if (spotlight.classList.contains('opacity-0')) {
            spotX = mouseX;
            spotY = mouseY;
            spotlight.classList.remove('opacity-0');
        }
        if (!rafId) rafId = requestAnimationFrame(tick);
    }, { passive: true });

    document.addEventListener('mouseleave', () => {
        spotlight.classList.add('opacity-0');
    });
};

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    window.refreshIcons();
    initScrollReveal();
    initScrollProgress();
    initCursorSpotlight();
});
