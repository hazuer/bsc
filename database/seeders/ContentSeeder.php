<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Slide;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Contenido inicial tomado del sitio estático. No hace nada si ya hay contenido. */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        if (Service::exists() || Project::exists() || Slide::exists()) {
            $this->command?->warn('Ya hay contenido: no se cargó el contenido inicial.');

            return;
        }

        $this->settings();
        $this->slides();
        $this->services();
        $this->projects();
    }

    private function settings(): void
    {
        Setting::put([
            'company_name' => 'Building Solutions Contractors',
            'legal_name' => 'Building Solutions Contractors Inc',
            'meta_description' => 'Building Solutions Contractors: concrete work, fence installation, stucco, pools, plumbing and remodeling for homes and businesses.',
            'footer_text' => 'We build quality. We deliver trust. Your ideal partner for any residential or commercial construction and remodeling project.',
            // Del sitio publicado. La dirección queda vacía: allí aparecen dos distintas.
            'phone' => '+1 (213) 369-6782',
            'email' => 'contact@buildingsolutionspro.net',
            'business_hours' => 'Mon - Sat: 9:00 am - 8:00 pm',
            'hero_title' => 'We build quality.',
            'hero_highlight' => 'We deliver trust.',
            'hero_button_quote' => 'Request a Quote',
            'hero_button_work' => 'See Our Work',
            'hero_description' => 'We transform your vision into reality with the highest standards of quality and durability in every residential and commercial project.',
            'about_title' => 'Building strong foundations for your future',
            'about_text' => '<p>At <strong>Building Solutions Contractors</strong>, we are more than just a construction company; we are your partners in developing life projects. With years of experience in the industry, we take pride in delivering exceptional results that exceed expectations.</p>',
            'about_image' => $this->image('remodeling', 'settings'),
            'about_mission' => 'Our mission is to provide total customer satisfaction through construction excellence, integrity, and professional service.',
            'about_features' => [
                ['title' => 'Superior Quality', 'text' => 'Premium materials and expert craftsmanship.'],
                ['title' => 'Reliability', 'text' => 'Projects delivered on time and within budget.'],
            ],
            'years_experience' => '15+',
            'services_title' => 'Comprehensive Construction Solutions',
            'services_description' => 'We offer a wide range of specialized services to cover all your construction and remodeling needs.',
            'projects_title' => 'Recent Projects',
            'projects_description' => 'Explore some of our recent projects and see the quality of our work for yourself.',
            'contact_title' => 'Ready to start your project?',
            'contact_description' => 'Fill out the form to request a free quote. Our team will get back to you as soon as possible.',
        ]);
    }

    private function slides(): void
    {
        // "Casa en obra" queda oculta: muestra el letrero de otra empresa.
        foreach (['Baños remodelados' => 'hero-2', 'Concreto' => 'hero-3', 'Casa en obra (letrero ajeno)' => 'hero-1'] as $name => $image) {
            Slide::create([
                'name' => $name,
                'image' => $this->image($image, 'slides'),
                'is_active' => $image !== 'hero-1',
                'sort_order' => Slide::count() + 1,
            ]);
        }
    }

    private function services(): void
    {
        // [nombre, icono, foto, en inicio, resumen, trabajos]
        $services = [
            ['Concrete Work', 'fa-cubes', 'concrete', true, 'Driveways, patios, walkways, and foundations. We design durable structures with flawless finishes.', ['Concrete Slabs', 'Concrete Pool Decks', 'Concrete Pour & Steps', 'Concrete Overlay', 'Concrete Countertops', 'Concrete Trench Drains', 'Concrete Sidewalks', 'Concrete Board', 'Concrete Footings', 'Stamped Concrete', 'Surface / Adhesive Removal', 'Concrete Fireplace', 'Concrete Polishing']],
            ['Remodeling', 'fa-hammer', 'remodeling', true, 'Kitchen and bathroom renovations, home additions, and all types of home improvements.', ['Mobile Home Remodeling', 'Manufactured Home Remodeling', 'Kitchen Remodeling', 'Bathroom Remodeling', 'Interior Remodeling', 'Exterior Remodeling']],
            ['Fencing & Railings', 'fa-border-all', 'fence', true, 'Security and privacy for your property. We install wood, vinyl, glass, and chain-link fences with maximum strength.', ['Wood Fence', 'Vinyl Fence', 'Chain Link Fence', 'Glass Railings', 'Glass Fences']],
            ['Pool Construction', 'fa-water', 'pool', true, 'Design and construction of custom pools. We create the perfect oasis in your backyard.', []],
            ['Showers & Tile', 'fa-shower', 'bathroom', false, 'Shower and tile installation, remodeling, and repairs, indoors and outdoors.', ['Shower Tile', 'Bathroom Showers', 'Shower Remodeling', 'Tile Installation', 'Outdoor Showers', 'Shower Repairs']],
            ['Stucco', 'fa-layer-group', 'stucco', true, 'Exterior and interior stucco application and repair. We enhance the appearance and insulation of your home.', ['Stucco Installation', 'Stucco Repair', 'Stucco for Bathrooms', 'Roofing & Stucco']],
            ['Roofing', 'fa-home', null, false, 'Roof installation and repair.', ['Roof Installation', 'Roof Repair', 'Roofing & Stucco']],
            ['Framing', 'fa-drafting-compass', null, false, 'Framing installation, shade structures, and repairs.', ['Framing Installation', 'Shade Structure Framing', 'Framing Repair']],
            ['Flooring', 'fa-shoe-prints', null, false, 'Floor polishing, staining, and epoxy finishes.', ['Concrete Polishing', 'Outdoor Floor Polishing', 'Floor Staining', 'Epoxy Flooring']],
            ['Plumbing', 'fa-wrench', 'plumbing', true, 'Installations, repairs, and maintenance of plumbing systems for residential and commercial properties.', ['Plumbing Repair', 'Kitchen Plumbing', 'Bathroom Plumbing', 'Drainage']],
            ['Cabinets & Kitchen', 'fa-kitchen-set', null, false, 'Cabinet installation and kitchen remodeling.', ['Cabinet Installation', 'Kitchen Remodeling', 'Custom Cabinets']],
            ['Landscaping & Cleanup', 'fa-leaf', null, false, 'Gardening, yard work, and construction cleanup.', ['Gardening', 'Garden Cleanup', 'Construction Cleanup', 'Yard Cleanup']],
            ['Specialty / Other', 'fa-star', null, false, 'Stone work, epoxy, and stain.', ['Stone Work', 'Epoxy', 'Stain']],
        ];

        foreach ($services as $i => [$title, $icon, $image, $featured, $summary, $items]) {
            Service::create([
                'title' => $title,
                'icon' => $icon,
                'image' => $image ? $this->image($image, 'services') : null,
                'is_featured' => $featured,
                'summary' => $summary,
                'items' => $items,
                'sort_order' => $i + 1,
            ]);
        }
    }

    private function projects(): void
    {
        $services = Service::pluck('id', 'title');

        $published = [
            ['Pool Desert Hot Springs', 'Desert Hot Springs, CA', 'dhs', 4, 'A complete pool construction project located in Desert Hot Springs. We handled the entire process from design and excavation to the final finishing touches. The result is a stunning, durable pool perfect for the desert climate, providing a refreshing oasis for the homeowners.'],
            ['Pool Yucca Valley', 'Yucca Valley, CA', 'yucca', 3, 'This beautiful project in Yucca Valley highlights our commitment to quality craftsmanship. We designed and built a modern pool that integrates perfectly with the surrounding landscape. The project featured high-end materials, precise leveling, and custom concrete surrounding areas.'],
            ['Swimming Sierra Surface', null, 'sierra', 4, 'A premium pool installation emphasizing smooth surfacing and elegant finishes. The Sierra Surface project features meticulous attention to detail in the tiling, coping, and plastering, creating a luxurious and inviting swimming environment for family and friends.'],
        ];

        foreach ($published as [$title, $location, $prefix, $count, $text]) {
            Project::create([
                'service_id' => $services['Pool Construction'],
                'title' => $title,
                'location' => $location,
                'summary' => Str::before($text, '. ').'.',
                'description' => "<p>{$text}</p>",
                'cover_image' => $this->image("{$prefix}-1", 'projects'),
                'gallery' => array_map(fn (int $n): string => $this->image("{$prefix}-{$n}", 'projects'), range(1, $count)),
                'is_featured' => true,
                'in_hero' => true,
                'sort_order' => Project::count() + 1,
            ]);
        }

        // Sin fotos propias todavía: quedan ocultos hasta cargar las reales.
        $pending = [
            'Remodeling' => ['Rebecca', 'Scott', 'Criss', 'Sierra Way', 'DHS', '29 Palms', 'Travis', 'Allison', 'Matt – 29 Palms'],
            'Roofing' => ['Mexican Consulate'],
            'Showers & Tile' => ['Landers Richard', 'Edson Riverside'],
        ];

        foreach ($pending as $service => $titles) {
            foreach ($titles as $title) {
                Project::create([
                    'service_id' => $services[$service],
                    'title' => $title,
                    'is_active' => false,
                    'sort_order' => Project::count() + 1,
                ]);
            }
        }
    }

    /** Copia la foto al disco público con un nombre propio, para que cada registro sea dueño de su archivo. */
    private function image(string $name, string $directory): string
    {
        $path = "{$directory}/{$name}-".Str::lower(Str::random(8)).'.webp';
        Storage::disk('public')->put($path, file_get_contents(__DIR__."/images/{$name}.webp"));

        return $path;
    }
}
