<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Modules\Communities\Enums\MemberRole;
use Modules\Communities\Models\Community;
use Modules\Events\Database\Seeders\CategoriesSeeder;
use Modules\Events\Enums\EventStatus;
use Modules\Events\Enums\EventType;
use Modules\Events\Models\Category;
use Modules\Events\Models\Event;
use Modules\Registrations\Services\RegistrationService;

/**
 * Demo data. Accounts (password: "password"):
 *   organizer@lamma.test  organizer of "مجتمع مبرمجي دمشق" and "نادي القراءة"
 *   member@lamma.test     member of "مجتمع مبرمجي دمشق"
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CategoriesSeeder::class);

        $organizer = User::factory()->create(['name' => 'رنا المنظمة', 'email' => 'organizer@lamma.test']);
        $member = User::factory()->create(['name' => 'سامر العضو', 'email' => 'member@lamma.test']);
        $others = User::factory(12)->create();

        $devs = $this->community('مجتمع مبرمجي دمشق', 'دمشق', 'لقاءات شهرية وورشات عمل للمبرمجين في دمشق.');
        $readers = $this->community('نادي القراءة', 'حلب', 'نقرأ كتاباً كل شهر ونلتقي لمناقشته.');
        $volunteers = $this->community('فريق سواعد التطوعي', 'حمص', 'حملات تطوعية لخدمة الأحياء.');

        $devs->members()->attach($organizer->id, ['role' => MemberRole::Organizer->value, 'joined_at' => now()]);
        $devs->members()->attach($member->id, ['role' => MemberRole::Member->value, 'joined_at' => now()]);
        $readers->members()->attach($organizer->id, ['role' => MemberRole::Organizer->value, 'joined_at' => now()]);
        $volunteers->members()->attach($others->first()->id, ['role' => MemberRole::Organizer->value, 'joined_at' => now()]);

        foreach ($others as $user) {
            $devs->members()->syncWithoutDetaching([$user->id => ['role' => MemberRole::Member->value, 'joined_at' => now()]]);
        }

        $workshop = Category::where('slug', 'workshop')->first();
        $meetup = Category::where('slug', 'meetup')->first();
        $discussion = Category::where('slug', 'discussion')->first();
        $volunteering = Category::where('slug', 'volunteering')->first();

        $laravel = $this->event($devs, $workshop, 'ورشة Laravel Modules من الصفر', EventType::InPerson, 'دمشق', 'المركز الثقافي - أبو رمانة', 3, 25);
        $this->event($devs, $meetup, 'لقاء المبرمجين الشهري', EventType::InPerson, 'دمشق', 'مقهى الروضة', 6, 40);
        $small = $this->event($devs, $workshop, 'جلسة مراجعة كود (مقاعد محدودة)', EventType::Online, null, null, 2, 3);
        $this->event($readers, $discussion, 'نقاش رواية "مدن الملح"', EventType::InPerson, 'حلب', 'مكتبة الأسدي', 9, 20, membersOnly: true);
        $this->event($readers, $discussion, 'جلسة قراءة أونلاين', EventType::Online, null, null, 12, 50);
        $this->event($volunteers, $volunteering, 'حملة تشجير حي الوعر', EventType::InPerson, 'حمص', 'حديقة الوعر', 5, 60);
        $this->event($devs, $meetup, 'مسودة: هاكاثون الربيع', EventType::InPerson, 'دمشق', 'جامعة دمشق', 40, 100, status: EventStatus::Draft);

        // Real registrations through the service (seats, waitlist and audit logs stay consistent).
        $service = app(RegistrationService::class);
        $service->register($member, $laravel->id);
        foreach ($others->take(5) as $user) {
            $service->register($user, $small->id); // 3 confirmed + 2 waitlisted
        }
    }

    private function community(string $name, string $city, string $description): Community
    {
        return Community::factory()->create([
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(4)),
            'city' => $city,
            'description' => $description,
        ]);
    }

    private function event(
        Community $community,
        Category $category,
        string $title,
        EventType $type,
        ?string $city,
        ?string $venue,
        int $inDays,
        int $capacity,
        bool $membersOnly = false,
        EventStatus $status = EventStatus::Published,
    ): Event {
        $startsAt = now()->addDays($inDays)->setTime(15, 0); // 18:00 Damascus

        return Event::factory()->create([
            'community_id' => $community->id,
            'category_id' => $category->id,
            'title' => $title,
            'slug' => null,
            'description' => "{$title}.\nتفاصيل الفعالية والبرنامج سيتم مشاركتها مع المسجلين.",
            'type' => $type,
            'city' => $city,
            'venue' => $venue,
            'online_url' => $type === EventType::Online ? 'https://meet.example.com/lamma' : null,
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->copy()->addHours(2),
            'capacity' => $capacity,
            'members_only' => $membersOnly,
            'status' => $status,
        ]);
    }
}
