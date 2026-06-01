<x-filament-panels::page>

    {{-- CONTENEDOR DEL CALENDARIO --}}
    <div class="bg-white dark:bg-gray-900 p-6 rounded-2xl shadow-md transition-colors duration-300">
        <div id="calendar" class="w-full min-h-[400px]"></div>
    </div>

    {{-- ESTILOS DE FULLCALENDAR --}}
    @push('styles')
        <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.css' rel='stylesheet' />
        <style>
            /* GENERAL */
            .fc {
                font-family: 'Inter', sans-serif;
                font-size: 0.9rem;
            }

            .fc .fc-toolbar-title {
                font-weight: 600;
                font-size: 1.25rem;
            }

            .fc .fc-button {
                background-color: #3b82f6;
                color: white;
                border: none;
                border-radius: 9999px;
                padding: 0.5rem 1rem;
                text-transform: capitalize;
                transition: background-color 0.3s ease;
            }

            .fc .fc-button:hover {
                background-color: #2563eb;
            }

            .fc .fc-daygrid-day-number {
                padding: 4px;
                font-weight: 500;
            }

            .fc .fc-event {
                background-color: #4ade80;
                border: none;
                border-radius: 0.5rem;
                font-weight: 500;
                padding: 2px 4px;
                font-size: 0.8rem;
                overflow: hidden;
                white-space: nowrap;
                text-overflow: ellipsis;
            }

            /* MODO OSCURO */
            .dark .fc {
                background-color: transparent;
                color: #f1f5f9;
            }

            .dark .fc .fc-toolbar-title,
            .dark .fc .fc-daygrid-day-number,
            .dark .fc .fc-event-title {
                color: #f1f5f9 !important;
            }

            .dark .fc .fc-daygrid-day,
            .dark .fc .fc-col-header-cell,
            .dark .fc .fc-scrollgrid {
                background-color: #1e293b !important;
                border-color: #334155 !important;
            }

            .dark .fc .fc-button {
                background-color: #334155 !important;
                color: #f1f5f9 !important;
            }

            .dark .fc .fc-button:hover {
                background-color: #1e40af !important;
            }

            .dark .fc .fc-event {
                color: #f1f5f9 !important;
                background-color: #22c55e !important;
            }
        </style>
    @endpush

    {{-- SCRIPT GLOBAL DE FULLCALENDAR + CONFIG --}}
    @push('scripts')
        <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>
        <script>
            window.addEventListener('load', function () {
                const calendarEl = document.getElementById('calendar');

                const calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    locale: 'es',
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,timeGridDay'
                    },
                    events: @json($events),

                    eventClick: function(info) {
                        window.location.href = '/dashboard/admin/reservas/' + info.event.id + '/edit';
                    },

                    dateClick: function(info) {
                        window.location.href = '/dashboard/admin/reservas/create?fecha_inicio=' + info.dateStr;
                    }
                });

                calendar.render();
            });
        </script>
    @endpush
</x-filament-panels::page>
