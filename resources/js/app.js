import './bootstrap';
import { Calendar } from '@fullcalendar/core'
import dayGridPlugin from '@fullcalendar/daygrid'
import '@fullcalendar/daygrid/main.css'


// Alpine.js
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();

window.FullCalendar = { Calendar, dayGridPlugin };

// Ici il n'y a PAS de `->vite([...])` !
// Le JS est compilé par Vite via ton `vite.config.js` et panel provider
