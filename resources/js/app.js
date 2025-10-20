import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// IMPORTACIONES PARA EL USOD DE FULLCALENDAR
import { Calendar } from 'fullcalendar';
window.Calendar = Calendar; // Hacemos 'Calendar' global para usarlo fácil en Blade