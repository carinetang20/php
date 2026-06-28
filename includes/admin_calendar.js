(function () {
    document.querySelectorAll('.calendar-widget').forEach(function (widget) {
        const eventsByDate = JSON.parse(widget.dataset.events || '{}');
        const defaultDate = widget.dataset.defaultDate || '';
        const fillDate = widget.dataset.fillDate === 'true';
        const dateInput = fillDate ? document.getElementById('date') : null;
        const dayButtons = widget.querySelectorAll('.cal-day[data-date]');
        const dayEventsEl = widget.querySelector('.cal-day-events');
        const dayTitleEl = widget.querySelector('.cal-selected-title');
        const daySubtitleEl = widget.querySelector('.cal-selected-subtitle');

        if (!dayEventsEl || !dayTitleEl || !daySubtitleEl) {
            return;
        }

        function formatTime(time) {
            if (!time) {
                return '';
            }
            const parts = time.split(':');
            let hours = parseInt(parts[0], 10);
            const minutes = parts[1] || '00';
            const suffix = hours >= 12 ? 'PM' : 'AM';
            hours = hours % 12 || 12;
            return hours + ':' + minutes + ' ' + suffix;
        }

        function escapeHtml(value) {
            return String(value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function renderDay(dateKey) {
            dayButtons.forEach(function (btn) {
                btn.classList.toggle('selected', btn.dataset.date === dateKey);
            });

            if (fillDate && dateInput) {
                dateInput.value = dateKey;
                dateInput.dispatchEvent(new Event('change', { bubbles: true }));
            }

            const events = eventsByDate[dateKey] || [];
            const dateObj = new Date(dateKey + 'T12:00:00');
            const title = dateObj.toLocaleDateString(undefined, {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });

            dayTitleEl.textContent = title;
            daySubtitleEl.textContent = events.length === 1
                ? '1 service scheduled'
                : events.length + ' services scheduled';

            if (events.length === 0) {
                daySubtitleEl.textContent = fillDate
                    ? 'No services on this date — good slot for a new programme.'
                    : 'No services scheduled for this day.';
                dayEventsEl.innerHTML =
                    '<div class="day-empty">' +
                        '<i class="bi bi-calendar-x"></i>' +
                        '<p>No programmes on this date.</p>' +
                    '</div>';
                return;
            }

            dayEventsEl.innerHTML = events.map(function (event) {
                const timeRange = formatTime(event.start_time) + ' – ' + formatTime(event.end_time);
                const fullClass = event.is_full ? ' danger' : '';
                const slotsLabel = event.is_full ? 'Full' : event.remaining_slots + ' slots left';

                return '<article class="event-card" style="border-left-color:' + event.color + '">' +
                    '<div class="event-card-top">' +
                        '<h4>' + escapeHtml(event.title) + '</h4>' +
                        '<span class="event-category" style="background:' + event.color + '22;color:' + event.color + '">' +
                            escapeHtml(event.category) +
                        '</span>' +
                    '</div>' +
                    '<div class="event-meta">' +
                        '<span><i class="bi bi-clock"></i>' + escapeHtml(timeRange) + '</span>' +
                        '<span><i class="bi bi-geo-alt"></i>' + escapeHtml(event.location) + '</span>' +
                    '</div>' +
                    '<div class="event-stats">' +
                        '<span class="event-stat' + fullClass + '"><i class="bi bi-people me-1"></i>' + slotsLabel + '</span>' +
                        '<span class="event-stat"><i class="bi bi-check-circle me-1"></i>' + event.approved_count + ' approved</span>' +
                        (event.pending_count > 0
                            ? '<span class="event-stat warn"><i class="bi bi-hourglass-split me-1"></i>' + event.pending_count + ' pending</span>'
                            : '') +
                    '</div>' +
                '</article>';
            }).join('');
        }

        dayButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                renderDay(button.dataset.date);
            });
        });

        if (defaultDate) {
            renderDay(defaultDate);
        }
    });
})();
