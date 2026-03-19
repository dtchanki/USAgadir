<x-filament-panels::page>
    <div class="fi-wi-widget">
        <div class="fi-wi-card p-6 bg-[#22c55e] rounded-xl shadow-sm">
            <style>
                :root { --cal-blue: #1e70bb; --cal-blue-dark: #1e3a8a; --cal-dot: #4ade80; }
                .dark .fc { --fc-page-bg-color: transparent; --fc-neutral-bg-color: rgba(255, 255, 255, 0.1); --fc-border-color: rgba(255, 255, 255, 0.1); }

                /* --- TRAIT ROUGE TEMPS RÉEL --- */
                .fc .fc-timegrid-now-indicator-line {
                    border-color: #ff0000 !important;
                    border-width: 3px !important;
                    z-index: 100 !important;
                    position: absolute !important;
                }
                .fc .fc-timegrid-now-indicator-arrow {
                    border-left-color: #ff0000 !important;
                    border-width: 6px !important;
                    z-index: 100 !important;
                }

                .fc-daygrid-day-frame { display: flex !important; flex-direction: column !important; min-height: 100px !important; }
                .fc-daygrid-day-events { flex-grow: 1 !important; display: flex !important; flex-direction: column !important; }
                .fc-daygrid-event-harness { flex-grow: 1 !important; display: flex !important; margin: 1px 2px !important; }
                .fc-daygrid-event { flex-grow: 1 !important; display: flex !important; width: 100% !important; border: none !important; background: transparent !important; }
                .fc-event-main { flex-grow: 1 !important; display: flex !important; width: 100% !important; padding: 0 !important; }

                /* --- STYLE DES ÉVÉNEMENTS --- */
                .event-blue-block {
                    background: var(--cal-blue) !important;
                    color: white !important;
                    border-radius: 4px !important;
                    padding: 6px 8px !important;
                    width: 100% !important;
                    display: flex !important;
                    flex-direction: column !important;
                    justify-content: center;
                    overflow: hidden;
                    cursor: pointer !important;
                    transition: filter 0.2s;
                }
                .event-blue-block:hover { filter: brightness(1.1); }
                .dark .event-blue-block { background: var(--cal-blue-dark) !important; }

                .dot-green { width: 8px; height: 8px; background: var(--cal-dot); border-radius: 50%; display: inline-block; box-shadow: 0 0 5px rgba(74,222,128,0.8); flex-shrink: 0; }
                .view-btn { background: var(--cal-blue); color: white; border-radius: 8px; padding: 8px 18px; font-size: 0.875rem; font-weight: 600; border: none; cursor: pointer; }
                .fc-header-toolbar { display: none !important; }
                .fc-view-harness { background: white; border-radius: 8px; min-height: 600px; }
                .dark .fc-view-harness { background: #0f172a; }
            </style>

            <div x-data="{
                    calendar: null,
                    title: '',
                    init() {
                        let loadCalendar = () => {
                            if (typeof FullCalendar === 'undefined') { setTimeout(loadCalendar, 100); return; }
                            this.calendar = new FullCalendar.Calendar(this.$refs.calendar, {
                                initialView: 'dayGridMonth',
                                locale: 'en',
                                firstDay: 0,
                                nowIndicator: true,
                                allDaySlot: false,
                                slotMinTime: '08:00:00',
                                slotMaxTime: '22:00:00',
                                slotLabelFormat: { hour: '2-digit', minute: '2-digit', hour12: false },
                                eventTimeFormat: { hour: '2-digit', minute: '2-digit', hour12: false },
                                dayMaxEvents: 2,
                                events: @js($this->getEvents()),
                                headerToolbar: false,

                                // --- LOGIQUE DE CLIC AUTOMATIQUE ---
                                eventClick: (info) => {
                                    info.jsEvent.preventDefault();
                                    // On envoie l'ID de l'événement cliqué vers la page de présence
                                    window.location.href = '/admin/member-attendance?event=' + info.event.id;
                                },

                                eventClassNames: function(arg) { return ['event-blue-block']; },
                                eventContent: function(arg) {
                                    let dot = '<span class=\'dot-green\'></span>';
                                    return { html: `<div style='width:100%;'>
                                        <div style='display:flex; align-items:center; gap:4px; margin-bottom:2px;'>
                                            ${dot}<span style='font-size:9px; font-weight:bold; opacity:0.9;'>${arg.timeText}</span>
                                        </div>
                                        <div style='font-size:10px; font-weight:bold; line-height:1.1;'>${arg.event.title}</div>
                                    </div>` };
                                },
                                datesSet: (info) => { this.title = info.view.title; }
                            });
                            this.calendar.render();
                        }
                        if (!document.getElementById('fullcalendar-script')) {
                            const script = document.createElement('script');
                            script.id = 'fullcalendar-script';
                            script.src = 'https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js';
                            script.onload = loadCalendar;
                            document.head.appendChild(script);
                        } else { loadCalendar(); }
                    },
                    changeView(view) { this.calendar.changeView(view); },
                    goToday() { this.calendar.changeView('timeGridDay'); this.calendar.today(); }
                }">

                <div class="flex items-center justify-between mb-6 text-white">
                    <div class="flex items-center gap-4">
                        <div class="flex gap-2">
                            <button @click="calendar.prev()" class="p-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 shadow-sm transition-colors"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></button>
                            <button @click="calendar.next()" class="p-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 shadow-sm transition-colors"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></button>
                        </div>
                        <h1 class="text-xl font-bold tracking-tight uppercase">OUR EVENTS</h1>
                    </div>
                    <h2 x-text="title" class="text-2xl font-bold capitalize hidden md:block"></h2>
                    <div class="w-16"></div>
                </div>

                <div x-ref="calendar" wire:ignore></div>

                <div class="flex items-center justify-between mt-6 pt-4 border-t border-white/20">
                    <button @click="goToday()" class="view-btn">Today</button>
                    <div class="flex gap-2">
                        <button @click="changeView('dayGridMonth')" class="view-btn">Month</button>
                        <button @click="changeView('timeGridWeek')" class="view-btn">Week</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>
