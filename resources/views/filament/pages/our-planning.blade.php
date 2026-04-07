<x-filament-panels::page>
    <div class="fi-wi-widget">
        <div class="fi-wi-card p-6 bg-[#22c55e] rounded-xl shadow-sm">
            <div x-data="{
                    calendar: null,
                    title: '',
                    init() {
                        let loadCalendar = () => {
                            if (typeof FullCalendar === 'undefined') {
                                setTimeout(loadCalendar, 100);
                                
                                return;
                            }
                            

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
                                events: (fetchInfo, successCallback, failureCallback) => {
    fetch('/admin/events-json')
        .then(res => res.json())
        .then(data => successCallback(data))
        .catch(err => failureCallback(err));
},

                                headerToolbar: false,

                                // CLICK EVENT
                                eventClick: (info) => {
                                    info.jsEvent.preventDefault();
                                    window.location.href = '/admin/member-attendance?event=' + info.event.id;
                                },

                                // 🔥 COULEUR DYNAMIQUE
                                eventClassNames: function(arg) {
    if (arg.event.extendedProps.attendance_done) {
        return ['event-green-block'];
    }
    return ['event-blue-block'];
},
                                eventContent: function(arg) {
                                    let dot = '<span class=\'dot-green\'></span>';
                                    return { html: `<div style='width:100%;'>
                                        <div style='display:flex; align-items:center; gap:4px; margin-bottom:2px;'>
                                            ${dot}
                                            <span style='font-size:9px; font-weight:bold; opacity:0.9;'>${arg.timeText}</span>
                                        </div>
                                        <div style='font-size:10px; font-weight:bold; line-height:1.1;'>
                                            ${arg.event.title}
                                        </div>
                                    </div>` };
                                },

                                datesSet: (info) => { 
                                    this.title = info.view.title; 
                                }
                            });

                            this.calendar.render();
                        }

                        if (!document.getElementById('fullcalendar-script')) {
                            const script = document.createElement('script');
                            script.id = 'fullcalendar-script';
                            script.src = 'https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js';
                            script.onload = loadCalendar;
                            document.head.appendChild(script);
                        } else { 
                            loadCalendar(); 
                        }
                    },

                    changeView(view) { this.calendar.changeView(view); },
                    goToday() { 
                        this.calendar.changeView('timeGridDay'); 
                        this.calendar.today(); 
                    }
                }">

                <div class="flex items-center justify-between mb-6 text-white">
                    <div class="flex items-center gap-4">
                        <div class="flex gap-2">
                            <button @click="calendar.prev()"
                                class="p-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 shadow-sm transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M15 19l-7-7 7-7" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round"></path>
                                </svg>
                            </button>

                            <button @click="calendar.next()"
                                class="p-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 shadow-sm transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M9 5l7 7-7 7" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round"></path>
                                </svg>
                            </button>
                        </div>

                        <h1 class="text-xl font-bold tracking-tight uppercase">
                            OUR MEETINGS
                        </h1>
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