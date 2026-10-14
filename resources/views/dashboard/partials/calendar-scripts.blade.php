@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">
    <style>
        [x-cloak] {
            display: none !important;
        }

        .fc .fc-button-primary {
            background-color: #063a68;
            border-color: #063a68;
            font-size: 0.8125rem;
            font-weight: 600;
            border-radius: 0.5rem;
            padding: 0.4rem 0.85rem;
            text-transform: capitalize;
        }

        .fc .fc-button-primary:hover {
            background-color: #042544;
            border-color: #042544;
        }

        .fc .fc-button-primary:not(:disabled).fc-button-active {
            background-color: #0284c7;
            border-color: #0284c7;
        }

        .fc-event {
            cursor: pointer;
            border-radius: 4px;
            padding: 2px 4px;
            font-size: 0.75rem;
            font-weight: 600;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let calendar;
            let currentAssetFilter = '';

            async function loadAssets() {
                try {
                    const response = await fetch('{{ route('calendar.assets') }}');
                    const assets = await response.json();
                    const select = document.getElementById('assetFilter');

                    if (!select) return;

                    assets.forEach(asset => {
                        const option = document.createElement('option');
                        option.value = asset.id;
                        option.textContent = `${asset.name} (${asset.type})`;
                        select.appendChild(option);
                    });

                    select.addEventListener('change', function() {
                        currentAssetFilter = this.value;
                        if (calendar) {
                            calendar.refetchEvents();
                        }
                    });
                } catch (error) {
                    console.error('Error loading assets:', error);
                }
            }

            window.initKantorCalendar = function() {
                const calendarEl = document.getElementById('calendar');
                if (!calendarEl) return;
                if (calendar) {
                    calendar.render();
                    return;
                }

                calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,listWeek'
                    },
                    locale: 'id',
                    buttonText: {
                        today: 'Hari Ini',
                        month: 'Bulan',
                        week: 'Minggu',
                        list: 'Daftar'
                    },
                    events: function(info, successCallback, failureCallback) {
                        const url = new URL('{{ route('calendar.bookings') }}', window.location.origin);
                        url.searchParams.append('start', info.startStr);
                        url.searchParams.append('end', info.endStr);
                        if (currentAssetFilter) {
                            url.searchParams.append('asset_id', currentAssetFilter);
                        }

                        fetch(url)
                            .then(response => response.json())
                            .then(data => successCallback(data))
                            .catch(error => {
                                console.error('Error loading events:', error);
                                failureCallback(error);
                            });
                    },
                    eventClick: function(info) {
                        const props = info.event.extendedProps;
                        const startDate = new Date(info.event.start).toLocaleString('id-ID', {
                            weekday: 'short',
                            year: 'numeric',
                            month: 'short',
                            day: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        });
                        const endDate = new Date(info.event.end).toLocaleString('id-ID', {
                            weekday: 'short',
                            year: 'numeric',
                            month: 'short',
                            day: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        });

                        window.dispatchEvent(new CustomEvent('calendar-event-selected', {
                            detail: {
                                asset_name: props.asset_name || info.event.title,
                                is_owner: props.is_owner || false,
                                status: props.status || 'Aktif',
                                status_color: props.status_color || 'info',
                                date_range: `${startDate} s/d ${endDate}`,
                                reason: props.reason || 'Peminjaman operasional'
                            }
                        }));
                    },
                    eventDidMount: function(info) {
                        info.el.title = `${info.event.title}`;
                    }
                });

                calendar.render();
            };

            const calendarParent = document.querySelector('[x-show="showCalendar"]');
            if (calendarParent) {
                const observer = new MutationObserver(function() {
                    if (calendarParent.style.display !== 'none') {
                        setTimeout(() => window.initKantorCalendar(), 50);
                    }
                });
                observer.observe(calendarParent, { attributes: true, attributeFilter: ['style'] });
            }

            loadAssets();
        });
    </script>
@endpush
