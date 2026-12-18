<?php

namespace Modules\Events\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Modules\Communities\Models\Community;
use Modules\Events\Enums\EventStatus;
use Modules\Events\Enums\EventType;
use Modules\Events\Models\Category;
use Modules\Events\Models\Event;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        $startsAt = now()->addDays(fake()->numberBetween(2, 30))->setTime(18, 0);

        return [
            'community_id' => Community::factory(),
            'category_id' => Category::factory(),
            'title' => fake()->sentence(4),
            'slug' => Str::lower(Str::random(12)),
            'description' => fake()->paragraph(),
            'type' => EventType::InPerson,
            'city' => 'دمشق',
            'venue' => 'المركز الثقافي',
            'online_url' => null,
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->copy()->addHours(2),
            'capacity' => 20,
            'seats_taken' => 0,
            'members_only' => false,
            'status' => EventStatus::Published,
        ];
    }

    public function draft(): static
    {
        return $this->state(['status' => EventStatus::Draft]);
    }

    public function full(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => EventStatus::Full,
            'seats_taken' => $attributes['capacity'],
        ]);
    }

    public function online(): static
    {
        return $this->state([
            'type' => EventType::Online,
            'city' => null,
            'venue' => null,
            'online_url' => 'https://meet.example.com/lamma',
        ]);
    }

    public function membersOnly(): static
    {
        return $this->state(['members_only' => true]);
    }

    public function capacity(int $capacity, int $taken = 0): static
    {
        return $this->state(['capacity' => $capacity, 'seats_taken' => $taken]);
    }

    public function startingIn(int $hours): static
    {
        return $this->state(function () use ($hours) {
            $start = now()->addHours($hours);

            return ['starts_at' => $start, 'ends_at' => $start->copy()->addHours(2)];
        });
    }

    public function past(): static
    {
        return $this->state([
            'starts_at' => now()->subHours(5),
            'ends_at' => now()->subHours(3),
        ]);
    }
}
