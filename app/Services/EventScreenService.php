<?php

namespace App\Services;

use App\Models\Event;
use App\Models\EventScheduleDocumentFile;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/**
 * Chuẩn bị dữ liệu cho màn hình trình chiếu sự kiện (/event-screen/{id}).
 *
 * Trang này công khai (chiếu lên màn hình tại sự kiện), nên:
 * - Mô tả lịch trình (rich text, thường chứa bảng "Thời gian | Nội dung") được lọc qua
 *   HtmlSanitizer trước khi in ra, giữ bảng/định dạng nhưng bỏ script, style, sự kiện JS.
 * - Tài liệu lưu ở disk private; chỉ tài liệu miễn phí mới được mở qua link có chữ ký,
 *   hết hạn sau SIGNED_URL_HOURS giờ. Tài liệu trả phí chỉ hiện tên, không có link.
 */
class EventScreenService
{
    public const SIGNED_URL_HOURS = 24;

    private const OFFICE_EXTENSIONS = ['ppt', 'pptx', 'pps', 'ppsx', 'doc', 'docx', 'xls', 'xlsx'];
    private const IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    private const VIDEO_EXTENSIONS = ['mp4', 'webm', 'mov'];

    private HtmlSanitizer $sanitizer;

    public function __construct()
    {
        $this->sanitizer = new HtmlSanitizer(
            (new HtmlSanitizerConfig())
                ->allowSafeElements()
                ->allowLinkSchemes(['https', 'http', 'mailto'])
                ->forceAttribute('a', 'target', '_blank')
                ->forceAttribute('a', 'rel', 'noopener noreferrer')
        );
    }

    public function build(Event $event): array
    {
        $schedules = $event->schedules()
            ->with('documents.files')
            ->orderBy('start_time')
            ->orderBy('sort')
            ->get()
            ->map(fn($schedule) => [
                'title' => $schedule->title,
                'time' => $this->timeRange($schedule->start_time, $schedule->end_time),
                'date' => $this->formatDate($schedule->start_time),
                'html' => $this->sanitizeDescription($schedule->description),
                'files' => $schedule->documents
                    ->flatMap(fn($document) => $document->files->map(
                        fn($file) => $this->presentFile($event, $file, (float) ($document->price ?? 0) <= 0)
                    ))
                    ->values()
                    ->all(),
            ]);

        // Mỗi file xem được trên trình duyệt thành một slide trình chiếu riêng
        $presentations = $schedules
            ->flatMap(fn($schedule) => collect($schedule['files'])
                ->filter(fn($file) => $file['viewer'] !== null)
                ->map(fn($file) => $file + ['schedule' => $schedule['title']]))
            ->values();

        // Gán chỉ số slide (slide 0 = thông tin, slide 1 = lịch trình) để nút file nhảy tới đúng slide
        $slideIndexByKey = $presentations->mapWithKeys(fn($file, $i) => [$file['key'] => $i + 2]);
        $schedules = $schedules->map(function ($schedule) use ($slideIndexByKey) {
            $schedule['files'] = array_map(
                fn($file) => $file + ['slide' => $slideIndexByKey[$file['key']] ?? null],
                $schedule['files']
            );
            return $schedule;
        });

        return [
            'date' => $this->formatDate($event->day_represent),
            'time' => $this->timeRange($event->start_time, $event->end_time),
            'schedules' => $schedules->all(),
            'presentations' => $presentations->all(),
        ];
    }

    private function presentFile(Event $event, EventScheduleDocumentFile $file, bool $isFree): array
    {
        $ext = strtolower($file->file_extension ?: pathinfo($file->file_path, PATHINFO_EXTENSION));
        $kind = match (true) {
            in_array($ext, self::OFFICE_EXTENSIONS, true) => 'office',
            $ext === 'pdf' => 'pdf',
            in_array($ext, self::IMAGE_EXTENSIONS, true) => 'image',
            in_array($ext, self::VIDEO_EXTENSIONS, true) => 'video',
            default => null,
        };

        $url = null;
        $viewer = null;
        if ($isFree) {
            // Tên file (có đuôi) nằm trong URL để Office Online nhận đúng loại tài liệu
            $name = (Str::slug(pathinfo($file->file_name, PATHINFO_FILENAME)) ?: 'file') . ($ext ? '.' . $ext : '');
            $url = url(URL::temporarySignedRoute(
                'event.screen.file',
                now()->addHours(self::SIGNED_URL_HOURS),
                ['id' => $event->id, 'file' => $file->id, 'name' => $name],
                absolute: false,
            ));
            $viewer = match ($kind) {
                'office' => 'https://view.officeapps.live.com/op/embed.aspx?src=' . rawurlencode($url),
                null => null,
                default => $url,
            };
        }

        return [
            'key' => (string) $file->id,
            'name' => $file->file_name,
            'ext' => $ext,
            'size' => $this->formatSize((int) $file->file_size),
            'kind' => $kind,
            'url' => $url,
            'viewer' => $viewer,
            'locked' => !$isFree,
        ];
    }

    private function sanitizeDescription(?string $html): string
    {
        $clean = trim($this->sanitizer->sanitize($html ?? ''));
        // Rich editor để lại "<p></p>" khi trống
        return trim(strip_tags($clean)) === '' ? '' : $clean;
    }

    private function formatDate($value): string
    {
        return $value ? Carbon::parse($value)->format('d/m/Y') : '';
    }

    private function timeRange($start, $end): string
    {
        $from = $start ? Carbon::parse($start)->format('H:i') : '';
        $to = $end ? Carbon::parse($end)->format('H:i') : '';

        return trim($from . ($from && $to ? ' – ' : '') . $to);
    }

    private function formatSize(int $bytes): string
    {
        return $bytes >= 1048576
            ? number_format($bytes / 1048576, 1) . ' MB'
            : number_format(max($bytes, 0) / 1024, 0) . ' KB';
    }
}
