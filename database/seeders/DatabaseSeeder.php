<?php

namespace Database\Seeders;

use App\Models\Review;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ufsystems.com'],
            [
                'name' => 'Universal Freight Admin',
                'password' => Hash::make('Admin@12345'),
                'is_admin' => true,
            ]
        );

        // Seed diverse sample shipments for immediate testing & demonstration
        $shipments = [
            [
                'tracking_number' => 'UFS-2026-849201',
                'item_name' => 'Industrial CNC Precision Laser Module',
                'package_category' => 'Industrial Machinery',
                'description' => 'Shock-mounted crate containing calibrated industrial laser assembly with moisture-barrier seal.',
                'freight_mode' => 'air',
                'status' => 'in_transit',
                'weight' => '68.4 kg',
                'dimensions' => '110 x 80 x 65 cm',
                'quantity' => 1,
                'sender_name' => 'Apex Precision Manufacturing',
                'sender_email' => 'dispatch@apexprecision.example',
                'sender_phone' => '+1 (312) 555-0192',
                'origin' => 'Chicago, IL, USA',
                'recipient_name' => 'Marcus Vance',
                'recipient_email' => 'm.vance@industrialtech.example',
                'recipient_phone' => '+1 (404) 555-0148',
                'destination' => 'Atlanta, GA, USA',
                'current_location' => 'Louisville Air Freight Hub, KY',
                'dispatch_date' => now()->subDays(2),
                'estimated_delivery_date' => now()->addDays(1),
                'delivery_label' => 'Priority Air Express',
                'refundable_fee_amount' => 350.00,
                'refundable_fee_status' => 'paid_refundable',
                'refundable_fee_note' => 'High-value cargo transit insurance deposit — 100% refundable immediately upon confirmed delivery sign-off.',
                'notes' => 'Signature required upon delivery. Handle with temperature-controlled equipment.',
                'updates' => [
                    [
                        'status' => 'pending',
                        'location' => 'Chicago, IL, USA',
                        'remark' => 'Shipment registered and verified under Universal Freight Systems USDOT & Broker Authority.',
                        'occurred_at' => now()->subDays(2)->setTime(9, 15),
                    ],
                    [
                        'status' => 'picked_up',
                        'location' => 'Chicago O\'Hare Cargo Terminal, IL',
                        'remark' => 'Package inspected, barcode sealed, and cleared for priority air loading.',
                        'occurred_at' => now()->subDay()->setTime(14, 40),
                    ],
                    [
                        'status' => 'in_transit',
                        'location' => 'Louisville Air Freight Hub, KY',
                        'remark' => 'Arrived at regional air sorting hub. Next leg scheduled for Atlanta distribution center.',
                        'occurred_at' => now()->subHours(5),
                    ],
                ],
            ],
            [
                'tracking_number' => 'UFS-2026-552910',
                'item_name' => 'Golden Retriever Puppy (Climate-Controlled Crate)',
                'package_category' => 'Live Animal / Pet Transport',
                'description' => 'USDA-compliant climate-controlled pet carrier with hydration system and dedicated handler supervision.',
                'freight_mode' => 'air',
                'status' => 'out_for_delivery',
                'weight' => '11.2 kg',
                'dimensions' => '71 x 52 x 55 cm',
                'quantity' => 1,
                'sender_name' => 'Meadowbrook Heritage Kennels',
                'sender_email' => 'care@meadowbrook.example',
                'sender_phone' => '+1 (937) 555-0183',
                'origin' => 'Dayton, OH, USA',
                'recipient_name' => 'Ronald Blois',
                'recipient_email' => 'ronald.blois@example.com',
                'recipient_phone' => '+1 (615) 555-0174',
                'destination' => 'Nashville, TN, USA',
                'current_location' => 'Nashville Regional Delivery Dispatch, TN',
                'dispatch_date' => now()->subDay(),
                'estimated_delivery_date' => now(),
                'delivery_label' => 'Scheduled Delivery Today',
                'refundable_fee_amount' => 450.00,
                'refundable_fee_status' => 'paid_refundable',
                'refundable_fee_note' => 'Refundable climate-controlled crate & transit clearance deposit. Full $450.00 refund processed upon handover.',
                'notes' => 'Scheduled delivery today. Handler will call 30 minutes prior to arrival.',
                'updates' => [
                    [
                        'status' => 'pending',
                        'location' => 'Dayton, OH, USA',
                        'remark' => 'Shipment confirmed and veterinarian health documentation verified.',
                        'occurred_at' => now()->subDay()->setTime(8, 30),
                    ],
                    [
                        'status' => 'in_transit',
                        'location' => 'Cincinnati Logistics Hub, OH',
                        'remark' => 'In transit inside temperature-monitored express cabin.',
                        'occurred_at' => now()->subHours(14),
                    ],
                    [
                        'status' => 'out_for_delivery',
                        'location' => 'Nashville Regional Delivery Dispatch, TN',
                        'remark' => 'Loaded onto dedicated final-mile van. Out for scheduled delivery today.',
                        'occurred_at' => now()->subHours(2),
                    ],
                ],
            ],
            [
                'tracking_number' => 'UFS-2026-309477',
                'item_name' => 'Commercial Medical Diagnostic Monitors (4 Units)',
                'package_category' => 'Medical & Lab Supplies',
                'description' => 'Palletized medical-grade imaging displays shipped via global sea-to-land intermodal freight.',
                'freight_mode' => 'sea',
                'status' => 'delivered',
                'weight' => '142.0 kg',
                'dimensions' => '120 x 100 x 95 cm',
                'quantity' => 4,
                'sender_name' => 'Nordic MedTech GmbH',
                'sender_email' => 'export@nordicmedtech.example',
                'sender_phone' => '+49 40 5550192',
                'origin' => 'Hamburg Port, Germany',
                'recipient_name' => 'Dr. Elena Rostova',
                'recipient_email' => 'e.rostova@birminghamclinic.example',
                'recipient_phone' => '+1 (205) 555-0136',
                'destination' => 'Birmingham, AL, USA',
                'current_location' => 'Birmingham, AL, USA — Signed & Delivered',
                'dispatch_date' => now()->subDays(12),
                'estimated_delivery_date' => now()->subDay(),
                'delivery_label' => 'Delivered & Verified',
                'refundable_fee_amount' => 600.00,
                'refundable_fee_status' => 'refunded',
                'refundable_fee_note' => 'Customs clearance bond deposit ($600.00) has been 100% refunded to client following delivery confirmation.',
                'notes' => 'Delivered intact to receiving dock B. Signed by Dr. Rostova.',
                'updates' => [
                    [
                        'status' => 'picked_up',
                        'location' => 'Hamburg Port, Germany',
                        'remark' => 'Containerized sea freight loaded and sealed.',
                        'occurred_at' => now()->subDays(12),
                    ],
                    [
                        'status' => 'customs_clearance',
                        'location' => 'Port of Savannah, GA, USA',
                        'remark' => 'Cleared US Customs and transferred to Universal Freight Systems land carrier.',
                        'occurred_at' => now()->subDays(3),
                    ],
                    [
                        'status' => 'delivered',
                        'location' => 'Birmingham, AL, USA',
                        'remark' => 'Delivered safely and signed by recipient. Refundable deposit released in full.',
                        'occurred_at' => now()->subDay(),
                    ],
                ],
            ],
        ];

        foreach ($shipments as $data) {
            $updates = $data['updates'];
            unset($data['updates']);

            $shipment = Shipment::updateOrCreate(
                ['tracking_number' => $data['tracking_number']],
                $data
            );

            if ($shipment->updates()->count() === 0) {
                foreach ($updates as $update) {
                    $shipment->updates()->create($update);
                }
            }
        }

        // Seed curated client reviews (sent by clients to admin and published by admin)
        if (Review::count() === 0) {
            $reviews = [
                [
                    'client_name' => 'Ronald Blois',
                    'client_location' => 'Nashville, TN',
                    'package_type' => 'Live Animal / Pet Transport',
                    'freight_mode' => 'Air Freight',
                    'rating' => 5,
                    'title' => 'Paid all required fees, received everything safely & got my full refund!',
                    'content' => 'I was nervous at first shipping such a precious delivery, especially with the refundable crate and clearance fee. Universal Freight Systems walked me through every step, kept the live tracking updated in real time, and delivered right on schedule. I paid all the fees requested, finally received my puppy healthy and happy, and got 100% of my refundable deposit back without a single hassle!',
                    'status' => 'approved',
                    'is_featured' => true,
                    'verified_delivery' => true,
                    'reviewed_at' => now()->subDays(4),
                ],
                [
                    'client_name' => 'Sandra K. Whitaker',
                    'client_location' => 'Columbus, OH',
                    'package_type' => 'Commercial Electronics & Equipment',
                    'freight_mode' => 'Land Freight',
                    'rating' => 5,
                    'title' => 'Over 30 years of experience really shows in their professionalism',
                    'content' => 'We shipped $18,000 worth of precision server racks across three states. Every single crate arrived untouched and ahead of the estimated delivery window. The refundable security insurance fee was clearly documented on our receipt and refunded immediately after we signed for the shipment.',
                    'status' => 'approved',
                    'is_featured' => true,
                    'verified_delivery' => true,
                    'reviewed_at' => now()->subDays(11),
                ],
                [
                    'client_name' => 'David & Priya Patel',
                    'client_location' => 'Austin, TX',
                    'package_type' => 'Household & Personal Goods',
                    'freight_mode' => 'Sea Freight',
                    'rating' => 5,
                    'title' => 'Worldwide sea freight handled with total transparency',
                    'content' => 'Moving our family heirlooms and furniture internationally felt overwhelming until we worked with Universal Freight Systems. We paid the required customs refundable bond fee, tracked every port milestone online, and finally got everything we wanted delivered safely to our doorstep—along with our complete refund!',
                    'status' => 'approved',
                    'is_featured' => true,
                    'verified_delivery' => true,
                    'reviewed_at' => now()->subDays(19),
                ],
                [
                    'client_name' => 'Michael Henderson',
                    'client_location' => 'Detroit, MI',
                    'package_type' => 'Automotive Parts',
                    'freight_mode' => 'Land Freight',
                    'rating' => 5,
                    'title' => 'Dependable expedited freight for our assembly line',
                    'content' => 'Universal Freight Systems has moved dozens of urgent automotive parts shipments for our plant. Knowing their original broker authority dates back to 2003 and USDOT registration to 2011 gives our procurement team complete confidence. Always on time, zero damage.',
                    'status' => 'approved',
                    'is_featured' => true,
                    'verified_delivery' => true,
                    'reviewed_at' => now()->subDays(27),
                ],
                [
                    'client_name' => 'Dr. Elena Rostova',
                    'client_location' => 'Birmingham, AL',
                    'package_type' => 'Medical & Lab Supplies',
                    'freight_mode' => 'Air Freight',
                    'rating' => 5,
                    'title' => 'Fragile diagnostic equipment arrived calibrated and intact',
                    'content' => 'Our clinic relied on Universal Freight Systems for an international air freight delivery of sensitive diagnostic monitors. The barcode verification tracking portal and official photo receipt were top-notch. Every fee was transparent and our refundable transit deposit was returned promptly upon delivery.',
                    'status' => 'approved',
                    'is_featured' => false,
                    'verified_delivery' => true,
                    'reviewed_at' => now()->subDays(34),
                ],
                [
                    'client_name' => 'Carlos Mendez',
                    'client_location' => 'Miami, FL',
                    'package_type' => 'Fine Art & Fragile Items',
                    'freight_mode' => 'Air Freight',
                    'rating' => 5,
                    'title' => 'Safe white-glove delivery from start to finish',
                    'content' => 'I needed a custom-framed sculpture shipped overseas. I paid all requested transit and refundable insurance fees, followed the live status updates from pending to delivered, and received my piece in museum-grade condition with every cent of the refundable deposit returned. Truly impressed!',
                    'status' => 'approved',
                    'is_featured' => false,
                    'verified_delivery' => true,
                    'reviewed_at' => now()->subDays(41),
                ],
                [
                    'client_name' => 'Hannah Okafor',
                    'client_location' => 'Seattle, WA',
                    'package_type' => 'Commercial Cargo',
                    'freight_mode' => 'Sea Freight',
                    'rating' => 5,
                    'title' => 'Smooth port clearance and great customer support',
                    'content' => 'Customer support on +1 (937) 965-5387 answered every single question we had. Our retail inventory arrived safely and right on schedule. Highly recommend Universal Freight Systems!',
                    'status' => 'pending',
                    'is_featured' => false,
                    'verified_delivery' => true,
                    'reviewed_at' => now()->subDays(2),
                ],
            ];

            foreach ($reviews as $review) {
                Review::create($review);
            }
        }
    }
}
