import './bootstrap';
import { createIcons } from 'lucide';
import {
    ArrowRight, ArrowUpRight, BadgeCheck, Beef, ChartNoAxesCombined,
    FileSpreadsheet, HandCoins, Handshake, HeartHandshake, Info, KeyRound,
    Landmark, LockKeyhole, Mail, MapPin, MapPinned, Menu, MessagesSquare,
    MoveUpRight, ShieldCheck, Sprout, Store, UserRound, UsersRound, WalletCards, Wheat,
} from 'lucide/dist/esm/iconsAndAliases.mjs';

const icons = {
    ArrowRight, ArrowUpRight, BadgeCheck, Beef, ChartNoAxesCombined,
    FileSpreadsheet, HandCoins, Handshake, HeartHandshake, Info, KeyRound,
    Landmark, LockKeyhole, Mail, MapPin, MapPinned, Menu, MessagesSquare,
    MoveUpRight, ShieldCheck, Sprout, Store, UserRound, UsersRound, WalletCards, Wheat,
};

function renderIcons() {
    createIcons({ icons, attrs: { 'stroke-width': 1.8 } });
}

renderIcons();

document.addEventListener('livewire:navigated', renderIcons);
document.addEventListener('livewire:updated', renderIcons);

const menuToggle = document.querySelector('[data-menu-toggle]');
const mobileMenu = document.querySelector('[data-mobile-menu]');

menuToggle?.addEventListener('click', () => {
    const expanded = menuToggle.getAttribute('aria-expanded') === 'true';
    menuToggle.setAttribute('aria-expanded', String(!expanded));
    mobileMenu?.classList.toggle('hidden', expanded);
});

mobileMenu?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
        mobileMenu.classList.add('hidden');
        menuToggle?.setAttribute('aria-expanded', 'false');
    });
});
