@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">
    <style>
        [x-cloak] {
            display: none !important;
        }

        .fc .fc-button-primary {
            background-color: #4f46e5;
            border-color: #4f46e5;
        }

        .fc .fc-button-primary:hover {
            background-color: #4338ca;
            border-color: #4338ca;
        }

        .fc .fc-button-primary:not(:disabled).fc-button-active {
            background-color: #4338ca;
            border-color: #4338ca;
        }

        .fc-event {
            cursor: pointer;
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

            function initCalendar() {
                const calendarEl = document.getElementById('calendar');
                if (!calendarEl || calendar) return;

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
                        const startDate = new Date(info.event.start).toLocaleDateString('id-ID', {
                            weekday: 'long',
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric'
                        });
                        const endDate = new Date(info.event.end).toLocaleDateString('id-ID', {
                            weekday: 'long',
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric'
                        });

                        const component = Alpine.$data(document.querySelector('[x-data]'));
                        if (component) {
                            component.eventDetail = {
                                asset_name: props.asset_name || 'N/A',
                                user_name: props.user_name || 'N/A',
                                status: props.status || 'N/A',
                                date_range: `${startDate} - ${endDate}`,
                                reason: props.reason || ''
                            };
                            component.showEventModal = true;
                        }
                    },
                    eventDidMount: function(info) {
                        info.el.title = `${info.event.extendedProps.asset_name} - ${info.event.extendedProps.user_name}`;
                    }
                });

                calendar.render();
            }

            const calendarContainer = document.querySelector('[x-data]');
            if (calendarContainer) {
                const observer = new MutationObserver(function(mutations) {
                    mutations.forEach(function(mutation) {
                        if (mutation.attributeName === 'style' || mutation.attributeName === 'x-show') {
                            const calendarSection = document.querySelector('#calendar')?.closest('[x-show]');
                            if (calendarSection && calendarSection.style.display !== 'none') {
                                setTimeout(() => {
                                    initCalendar();
                                }, 100);
                            }
                        }
                    });
                });

                const calendarParent = document.querySelector('[x-show="showCalendar"]');
                if (calendarParent) {
                    observer.observe(calendarParent, {
                        attributes: true,
                        attributeOldValue: true
                    });
                }
            }

            loadAssets();
        });
    </script>
@endpush
