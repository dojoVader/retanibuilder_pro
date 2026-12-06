<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace local_retani_pro\local\blocks;

use local_retanipage_builder\local\block_renderer;

/**
 * Countdown: days, hours, minutes and seconds to a date.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class countdown extends pro_block {
    #[\Override]
    public function group(): string {
        return 'interactive';
    }

    #[\Override]
    public function sortorder(): int {
        return 60;
    }

    #[\Override]
    public function icon(): string {
        return 'M12 21a8 8 0 100-16 8 8 0 000 16zM12 9v4l2 2M9 2h6';
    }

    #[\Override]
    public function default_surface(): string {
        return 'Dark';
    }

    #[\Override]
    public function require_js(): void {
        $this->load_interactive();
    }

    #[\Override]
    public function default_content(): array {
        return [
            'title' => 'Enrolment closes in',
            'date' => date('Y-m-d', time() + 30 * DAYSECS) . ' 17:00',
            'endtext' => 'Enrolment is closed.',
            'cta' => 'Enrol now',
            'ctaurl' => '/login/signup.php',
            'align' => 'center',
        ];
    }

    #[\Override]
    public function content_fields(): array {
        return [
            self::f('content.title', 'text', 'heading'),
            self::f('content.date', 'text', 'countdowndate', ['hint' => self::str('countdowndatehint')]),
            self::f('content.endtext', 'text', 'endtext'),
            self::f('content.cta', 'text', 'buttonlabel'),
            self::f('content.ctaurl', 'text', 'buttonlink', ['hint' => self::str('urlhint')]),
            self::f('content.align', 'seg', 'alignment', ['opts' => self::align_opts()]),
        ];
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        $c = $block['content'];
        $target = \local_retani_pro\local\media::parse_datetime((string) $c['date']);
        $left = max(0, $target - time());
        $parts = [
            ['unit' => 'days', 'value' => intdiv($left, DAYSECS), 'label' => get_string('days')],
            ['unit' => 'hours', 'value' => intdiv($left % DAYSECS, HOURSECS), 'label' => get_string('hours')],
            ['unit' => 'minutes', 'value' => intdiv($left % HOURSECS, MINSECS), 'label' => get_string('minutes')],
            ['unit' => 'seconds', 'value' => $left % MINSECS, 'label' => get_string('seconds')],
        ];
        foreach ($parts as $i => $part) {
            $parts[$i]['value'] = str_pad((string) $part['value'], 2, '0', STR_PAD_LEFT);
        }
        return ['p' => $c, 'parts' => $parts, 'target' => $target * 1000, 'ended' => $target > 0 && $left === 0,
            'invalid' => $target === 0, 'href' => self::href($c['ctaurl']), 'center' => $c['align'] === 'center',
            'datelabel' => $target ? userdate($target, get_string('strftimedaydatetime', 'langconfig')) : ''];
    }
}
