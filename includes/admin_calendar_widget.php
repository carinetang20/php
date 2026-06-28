<?php

declare(strict_types=1);

/**
 * Admin schedule calendar widget.
 *
 * Required variables:
 * - $cal (array from adminCalendarBuildContext)
 * - $calBasePage (string) e.g. 'add_services.php' or 'admin_calendar.php'
 *
 * Optional:
 * - $calEmbedded (bool) compact layout, default false
 * - $calFillDate (bool) clicking a day fills #date input, default false
 * - $calShowHero (bool) show full hero section, default false
 * - $calShowManageLink (bool) show manage link in day panel, default true
 * - $calShowAddLink (bool) show add service button in toolbar, default false
 */

$calEmbedded       = $calEmbedded ?? false;
$calFillDate       = $calFillDate ?? false;
$calShowHero       = $calShowHero ?? false;
$calShowManageLink = $calShowManageLink ?? true;
$calShowAddLink    = $calShowAddLink ?? false;
$calBasePage       = $calBasePage ?? 'admin_calendar.php';

$widgetId = 'calWidget_' . substr(md5($calBasePage . ($calEmbedded ? 'embed' : 'full')), 0, 8);
?>

<div class="calendar-widget<?= $calEmbedded ? ' embedded' : '' ?>"
     id="<?= htmlspecialchars($widgetId) ?>"
     data-fill-date="<?= $calFillDate ? 'true' : 'false' ?>"
     data-default-date="<?= htmlspecialchars($cal['defaultSelected']) ?>"
     data-events="<?= htmlspecialchars($cal['eventsJson'], ENT_QUOTES, 'UTF-8') ?>">

    <?php if ($calShowHero): ?>
        <section class="calendar-hero">
            <span class="hero-badge"><i class="bi bi-calendar3"></i> Schedule</span>
            <h1>Service Calendar</h1>
            <p>View all community programmes by date — times, locations, capacity, and request activity.</p>
            <div class="hero-stats">
                <div class="hero-stat">
                    <strong><?= (int) $cal['monthStats']['total'] ?></strong>
                    <span>This month</span>
                </div>
                <div class="hero-stat">
                    <strong><?= (int) $cal['monthStats']['upcoming'] ?></strong>
                    <span>Upcoming</span>
                </div>
                <div class="hero-stat">
                    <strong><?= (int) $cal['monthStats']['full'] ?></strong>
                    <span>Fully booked</span>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <div class="calendar-layout<?= $calEmbedded ? ' embedded' : '' ?>">

        <div class="calendar-panel">
            <div class="calendar-toolbar">
                <h2><?= htmlspecialchars($cal['monthLabel']) ?></h2>
                <div class="toolbar-actions">
                    <a href="<?= htmlspecialchars(adminCalendarMonthUrl($calBasePage, $cal['prev']['year'], $cal['prev']['month'])) ?>"
                       class="cal-btn"
                       aria-label="Previous month">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                    <a href="<?= htmlspecialchars(adminCalendarMonthUrl($calBasePage, (int) date('Y'), (int) date('n'))) ?>"
                       class="cal-btn">Today</a>
                    <a href="<?= htmlspecialchars(adminCalendarMonthUrl($calBasePage, $cal['next']['year'], $cal['next']['month'])) ?>"
                       class="cal-btn"
                       aria-label="Next month">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                    <?php if ($calShowAddLink): ?>
                        <a href="add_services.php" class="cal-btn primary">
                            <i class="bi bi-plus-lg"></i> Add Service
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="cal-grid">
                <?php foreach (['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $weekday): ?>
                    <div class="weekday"><?= $weekday ?></div>
                <?php endforeach; ?>

                <?php for ($i = 0; $i < $cal['leadingEmpty']; $i++): ?>
                    <div class="cal-day other-month" aria-hidden="true"></div>
                <?php endfor; ?>

                <?php for ($day = 1; $day <= $cal['daysInMonth']; $day++):
                    $dateKey   = sprintf('%04d-%02d-%02d', $cal['year'], $cal['month'], $day);
                    $dayEvents = $cal['eventsByDate'][$dateKey] ?? [];
                    $isToday   = $dateKey === $cal['todayYmd'];
                    $isSelected = $dateKey === $cal['defaultSelected'];
                ?>
                    <button type="button"
                            class="cal-day<?= $isToday ? ' today' : '' ?><?= $isSelected ? ' selected' : '' ?>"
                            data-date="<?= htmlspecialchars($dateKey) ?>"
                            aria-label="<?= htmlspecialchars(date('j F Y', strtotime($dateKey))) ?><?= count($dayEvents) ? ', ' . count($dayEvents) . ' services' : '' ?>">
                        <span class="cal-day-num"><?= $day ?></span>
                        <?php if ($dayEvents !== []): ?>
                            <span class="event-dots">
                                <?php foreach (array_slice($dayEvents, 0, 3) as $event): ?>
                                    <span class="event-dot" style="background:<?= htmlspecialchars($event['color']) ?>"></span>
                                <?php endforeach; ?>
                                <?php if (count($dayEvents) > 3): ?>
                                    <span class="event-count">+<?= count($dayEvents) - 3 ?></span>
                                <?php elseif (count($dayEvents) > 1): ?>
                                    <span class="event-count"><?= count($dayEvents) ?></span>
                                <?php endif; ?>
                            </span>
                        <?php endif; ?>
                    </button>
                <?php endfor; ?>
            </div>

            <div class="legend">
                <span class="legend-item"><span class="event-dot" style="background:#22c55e"></span> Cleaning</span>
                <span class="legend-item"><span class="event-dot" style="background:#3b82f6"></span> Education</span>
                <span class="legend-item"><span class="event-dot" style="background:#ef4444"></span> Health</span>
                <span class="legend-item"><span class="event-dot" style="background:#f59e0b"></span> Workshop</span>
                <span class="legend-item"><span class="event-dot" style="background:#8b5cf6"></span> Donation</span>
            </div>

            <?php if ($calFillDate): ?>
                <p class="calendar-pick-hint"><i class="bi bi-hand-index"></i> Click a date to use it in the form</p>
            <?php endif; ?>
        </div>

        <div class="day-panel">
            <div class="day-panel-head">
                <div>
                    <h3 class="cal-selected-title">—</h3>
                    <p class="cal-selected-subtitle">Select a date to view scheduled services.</p>
                </div>
                <?php if ($calShowManageLink && !$calEmbedded): ?>
                    <a href="manage_services.php" class="cal-btn">Manage</a>
                <?php endif; ?>
            </div>
            <div class="day-events cal-day-events"></div>
        </div>

    </div>
</div>
