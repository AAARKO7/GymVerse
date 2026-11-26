<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class PackageSeeder extends Seeder
{
    // Seed default packages
    public function run(): void
    {
        // Disable foreign key constraints to clear tables
        Schema::disableForeignKeyConstraints();
        Service::truncate();
        Schema::enableForeignKeyConstraints();

        $packages = [
            [
                'title' => 'Yoga Plan',
                'image_url' => '/site/img/yoga.jpg',
                'description' => "Find your inner peace, build long-term flexibility, and strengthen your core. The Yoga Plan is designed for individuals seeking to reduce stress, improve core posture, and connect mind and body.\n\nKey Inclusions:\n• Unlimited access to weekly community yoga circles\n• Guided breathing and pranayama workshops\n• Full access to our online mindfulness meditation library\n• Shared locker room and premium shower facilities\n• 1 complimentary wellness assessment per quarter",
                'price' => 19.00,
                'isActive' => true,
            ],
            [
                'title' => 'Cardio Plan',
                'image_url' => '/site/img/cardio.jpg',
                'description' => "Engineered for high-energy conditioning and cardiovascular health. Whether your goal is to burn calories, boost stamina, or train for endurance, this plan offers a dynamic cardio environment.\n\nKey Inclusions:\n• Unrestricted access to specialized cardio zones (Treadmills, Ellipticals, Rowers)\n• Access to all scheduled Spin Studio & cycling sessions\n• 2 High-Intensity Interval Training (HIIT) bootcamps per week\n• Digital heart-rate zone and performance metrics tracking\n• Full locker room and shower access",
                'price' => 29.00,
                'isActive' => true,
            ],
            [
                'title' => 'Silver Plan',
                'image_url' => '/site/img/silver.jpg',
                'description' => "Our classic all-rounder membership. The Silver Plan gives you full access to the main gym floor, including our extensive range of premium strength machines, free weights, and cardio equipment.\n\nKey Inclusions:\n• Unrestricted access to the main gym floor and weight rooms\n• Up to 2 premium group fitness classes of your choice per week\n• Standard locker room and shower facilities\n• 1 starting physical evaluation with a certified trainer\n• Complimentary high-speed guest Wi-Fi on-site",
                'price' => 39.00,
                'isActive' => true,
            ],
            [
                'title' => 'Gold Plan',
                'image_url' => '/site/img/gold.jpg',
                'description' => "The ultimate balance of freedom and guidance. The Gold Plan unlocks unlimited access to all group classes and features a monthly 1-on-1 private coaching session to keep your form and motivation on track.\n\nKey Inclusions:\n• Unrestricted access to the main gym floor and weight rooms\n• Unlimited group fitness classes (Yoga, HIIT, Spin, Strength Conditioning)\n• 1 monthly private 1-on-1 coaching session with a certified personal trainer\n• Customized monthly dietary consultation and personalized meal guides\n• Access to premium lockers, showers, and towel service",
                'price' => 49.00,
                'isActive' => true,
            ],
            [
                'title' => 'Professional Plan',
                'image_url' => '/site/img/professional.jpg',
                'description' => "An elite-tier training experience tailored for maximum results. This plan is designed for athletes, competitors, or anyone committed to rapid, physical transformation under professional guidance.\n\nKey Inclusions:\n• Unrestricted access to the main gym floor and weight rooms\n• 2 private 1-on-1 coaching sessions with a senior trainer per week\n• Custom-tailored weekly strength, conditioning, and nutrition programs\n• Fortnightly advanced body composition analysis (InBody metrics)\n• Unlimited group fitness classes and priority booking\n• Exclusive access to our active recovery zone (sauna, steam room, and compression therapy)",
                'price' => 59.00,
                'isActive' => true,
            ],
        ];

        foreach ($packages as $package) {
            Service::create($package);
        }
    }
}
