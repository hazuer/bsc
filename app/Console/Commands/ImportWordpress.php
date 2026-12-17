<?php

namespace App\Console\Commands;

use App\Models\Project;
use App\Models\Service;
use GdImage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Trae contenido del WordPress anterior según un archivo de database/import.
 * Se puede repetir: no toca los proyectos que ya tienen fotos, salvo con --force.
 */
class ImportWordpress extends Command
{
    private const HOST = 'buildingsolutionspro.net';

    private const MAX_PHOTOS = 12;

    private const MAX_SIDE = 1600;

    protected $signature = 'site:import-wordpress {file : Nombre del archivo en database/import, sin .json} {--force : Reemplaza textos y fotos ya importados}';

    protected $description = 'Importa servicios y proyectos del sitio WordPress anterior';

    public function handle(): int
    {
        $path = database_path('import/'.basename($this->argument('file')).'.json');

        if (! File::exists($path)) {
            $this->error("No existe {$path}");

            return self::FAILURE;
        }

        $data = File::json($path);
        $failed = 0;

        foreach ($data['services'] ?? [] as $item) {
            $failed += $this->attempt($item['title'], fn () => $this->importService($item));
        }

        foreach ($data['service_images'] ?? [] as $slug => $url) {
            $failed += $this->attempt("Foto de {$slug}", fn () => $this->importServiceImage($slug, $url));
        }

        foreach ($data['projects'] ?? [] as $item) {
            $failed += $this->attempt($item['title'], fn () => $this->importProject($item));
        }

        return $failed ? self::FAILURE : self::SUCCESS;
    }

    /** @param callable(): string $import */
    private function attempt(string $title, callable $import): int
    {
        try {
            $this->components->twoColumnDetail($title, $import());

            return 0;
        } catch (RuntimeException $e) {
            $this->components->twoColumnDetail($title, "<error>{$e->getMessage()}</error>");

            return 1;
        }
    }

    private function importService(array $item): string
    {
        $slug = Str::slug($item['title']);

        if (Service::where('slug', $slug)->exists()) {
            return 'ya existe';
        }

        $image = $this->photo($item['photo'], 'services');

        // "Specialty / Other" se mantiene al final de la lista.
        $last = Service::where('slug', 'specialty-other')->first();
        $order = $last->sort_order ?? Service::max('sort_order') + 1;
        $last?->increment('sort_order');

        Service::create([
            'title' => $item['title'],
            'slug' => $slug,
            'icon' => $item['icon'],
            'image' => $image,
            'summary' => $item['summary'],
            'description' => $this->html($item['description']),
            'items' => $item['items'],
            'sort_order' => $order,
        ]);

        return 'creado';
    }

    /** Solo completa los servicios que todavía no tienen foto. */
    private function importServiceImage(string $slug, string $url): string
    {
        $service = Service::where('slug', $slug)->first() ?? throw new RuntimeException("falta el servicio {$slug}");

        if ($service->image) {
            return 'ya tiene foto';
        }

        $service->update(['image' => $this->photo($url, 'services')]);

        return 'agregada';
    }

    private function importProject(array $item): string
    {
        $slug = Str::slug($item['title']);
        $project = Project::where('slug', $slug)->first()
            ?? Project::where('title', $item['replaces'] ?? null)->first()
            ?? new Project(['sort_order' => Project::max('sort_order') + 1]);

        if ($project->gallery && ! $this->option('force')) {
            return 'sin cambios (ya tiene fotos)';
        }

        $service = Service::where('slug', $item['service'])->first()
            ?? throw new RuntimeException("falta el servicio {$item['service']}");

        $photos = array_map(fn (string $url): string => $this->photo($url, 'projects'), array_slice($item['photos'], 0, self::MAX_PHOTOS));

        $project->fill([
            'service_id' => $service->id,
            'title' => $item['title'],
            'slug' => $slug,
            'location' => $item['location'],
            'summary' => $item['summary'],
            'description' => $this->html($item['description']),
            // La portada es un archivo aparte: cada campo es dueño del suyo.
            'cover_image' => $this->copy($photos[0]),
            'gallery' => $photos,
            'is_featured' => $item['is_featured'],
            'is_active' => true,
        ])->save();

        return count($photos).' fotos';
    }

    /** @param array<int, string> $paragraphs */
    private function html(array $paragraphs): string
    {
        return implode('', array_map(fn (string $text): string => '<p>'.e($text).'</p>', $paragraphs));
    }

    private function copy(string $path): string
    {
        $copy = dirname($path).'/'.Str::lower(Str::random(24)).'.webp';
        Storage::disk('public')->copy($path, $copy);

        return $copy;
    }

    /** Descarga una foto, corrige su orientación, la reduce y la guarda como WebP (sin datos GPS). */
    private function photo(string $url, string $directory): string
    {
        if (parse_url($url, PHP_URL_HOST) !== self::HOST) {
            throw new RuntimeException("dirección no permitida: {$url}");
        }

        $response = Http::timeout(90)->retry(3, app()->runningUnitTests() ? 0 : 1000, throw: false)->get($url);
        $image = $response->successful() ? @imagecreatefromstring($response->body()) : false;

        if (! $image) {
            throw new RuntimeException('no se pudo leer '.basename($url)." (HTTP {$response->status()})");
        }

        $path = $directory.'/'.Str::lower(Str::random(24)).'.webp';
        ob_start();
        imagewebp($this->resize($this->rotate($image, $response->body())), null, 80);
        Storage::disk('public')->put($path, ob_get_clean());

        return $path;
    }

    private function rotate(GdImage $image, string $bytes): GdImage
    {
        $exif = str_starts_with($bytes, "\xFF\xD8") ? @exif_read_data('data://image/jpeg;base64,'.base64_encode($bytes)) : [];
        $angle = [3 => 180, 6 => -90, 8 => 90][$exif['Orientation'] ?? 1] ?? 0;

        return $angle ? imagerotate($image, $angle, 0) : $image;
    }

    private function resize(GdImage $image): GdImage
    {
        imagepalettetotruecolor($image);
        $scale = min(1, self::MAX_SIDE / max(imagesx($image), imagesy($image)));

        return $scale < 1 ? imagescale($image, (int) round(imagesx($image) * $scale), (int) round(imagesy($image) * $scale)) : $image;
    }
}
