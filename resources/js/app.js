import {
    createIcons,
    AlertCircle,
    BarChart3,
    BookOpen,
    Boxes,
    Calendar,
    Check,
    CheckCircle2,
    ChevronRight,
    ChevronsLeft,
    ChevronsRight,
    CirclePlus,
    Coffee,
    FileText,
    FlaskConical,
    Layers,
    List,
    LogOut,
    Package,
    Plus,
    Printer,
    ShieldCheck,
    ShoppingCart,
    SquarePen,
    Trash2,
    Users,
    X,
} from 'lucide';
import './transaksi-baru';

document.addEventListener('DOMContentLoaded', () => {
    createIcons({
        icons: {
            AlertCircle,
            BarChart3,
            BookOpen,
            Boxes,
            Calendar,
            Check,
            CheckCircle2,
            ChevronRight,
            ChevronsLeft,
            ChevronsRight,
            CirclePlus,
            Coffee,
            FileText,
            FlaskConical,
            Layers,
            List,
            LogOut,
            Package,
            Plus,
            Printer,
            ShieldCheck,
            ShoppingCart,
            SquarePen,
            Trash2,
            Users,
            X,
        },
    });

    // Toggle collapse sidebar
    const sidebar = document.getElementById('sidebar-utama');
    const btnToggle = document.getElementById('btn-toggle-sidebar');
    const ikonKiri = document.getElementById('ikon-collapse-kiri');
    const ikonKanan = document.getElementById('ikon-collapse-kanan');

    if (sidebar && btnToggle) {
        const aturStatusSidebar = (collapsed) => {
            sidebar.dataset.collapsed = collapsed ? 'true' : 'false';
            if (ikonKiri && ikonKanan) {
                ikonKiri.classList.toggle('hidden', collapsed);
                ikonKanan.classList.toggle('hidden', !collapsed);
            }
        };

        const tersimpan = localStorage.getItem('krk_sidebar_collapsed') === 'true';
        aturStatusSidebar(tersimpan);

        btnToggle.addEventListener('click', () => {
            const baru = sidebar.dataset.collapsed !== 'true';
            aturStatusSidebar(baru);
            localStorage.setItem('krk_sidebar_collapsed', baru ? 'true' : 'false');
        });
    }
});
