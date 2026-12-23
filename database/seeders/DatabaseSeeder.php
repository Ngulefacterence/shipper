<?php

namespace Database\Seeders;

use App\Models\Driver;
use App\Models\Review;
use App\Models\Shipment;
use App\Models\User;
use App\Models\Vehicle;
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

        // 1. Seed Transportation Fleet Vehicles
        $vehiclesData = [
            [
                'name' => 'Transport Unit 01',
                'fleet_number' => 'UFS-FL-001',
                'vehicle_type' => 'Pet Transportation Van',
                'make' => 'Mercedes-Benz',
                'model' => 'Sprinter 2500 Climate-Pro',
                'year' => 2025,
                'registration_number' => 'AL-UFS-8410',
                'photo_path' => '/assets/images/fleet/transport-unit-01.jpg',
                'weight_capacity' => '2,250 kg',
                'load_volume' => '14.2 m³',
                'space_utilization' => 71,
                'temperature_control' => 'Dual-Zone Climate (18°C – 23°C)',
                'gps_tracker_id' => 'GPS-UFS-901A',
                'rating' => 4.9,
                'status' => 'in_transit',
                'specifications' => 'USDA-compliant ventilated travel compartments, air-ride suspension, continuous cabin temperature monitoring, 24/7 GPS telemetry, and backup power supply.',
                'is_featured' => true,
            ],
            [
                'name' => 'Transport Unit 02',
                'fleet_number' => 'UFS-FL-002',
                'vehicle_type' => 'Climate-Controlled Cargo Van',
                'make' => 'Ford',
                'model' => 'Transit 350 HD Extended',
                'year' => 2024,
                'registration_number' => 'OH-UFS-5529',
                'photo_path' => '/assets/images/fleet/transport-unit-02.jpg',
                'weight_capacity' => '2,800 kg',
                'load_volume' => '15.8 m³',
                'space_utilization' => 64,
                'temperature_control' => 'Active HVAC (19°C – 22°C)',
                'gps_tracker_id' => 'GPS-UFS-902B',
                'rating' => 4.9,
                'status' => 'in_transit',
                'specifications' => 'Long-wheelbase tarmac transfer & highway pet carrier fitted with stainless steel travel kennels, interior camera monitoring, and HEPA air filtration.',
                'is_featured' => true,
            ],
            [
                'name' => 'Transport Unit 03',
                'fleet_number' => 'UFS-FL-003',
                'vehicle_type' => 'Pet Transport Interior Unit',
                'make' => 'Mercedes-Benz',
                'model' => 'Sprinter Vet-Grade Suite',
                'year' => 2025,
                'registration_number' => 'TN-UFS-3104',
                'photo_path' => '/assets/images/fleet/transport-unit-03.jpg',
                'weight_capacity' => '1,950 kg',
                'load_volume' => '12.6 m³',
                'space_utilization' => 58,
                'temperature_control' => 'Precision Digital HVAC (20°C – 22°C)',
                'gps_tracker_id' => 'GPS-UFS-903C',
                'rating' => 5.0,
                'status' => 'available',
                'specifications' => 'Ultra-clean veterinary-grade interior featuring sound-insulated aluminum crates, fresh hydration mounts, soft orthopedic bedding, and LED night lighting.',
                'is_featured' => true,
            ],
            [
                'name' => 'Transport Unit 04',
                'fleet_number' => 'UFS-FL-004',
                'vehicle_type' => 'Heavy Freight Box Truck',
                'make' => 'Hyundai',
                'model' => 'Cargo Truck HD320',
                'year' => 2024,
                'registration_number' => 'IL-UFS-7742',
                'photo_path' => '/assets/images/fleet/transport-unit-04.jpg',
                'weight_capacity' => '7,260 kg',
                'load_volume' => '37.2 m³',
                'space_utilization' => 78,
                'temperature_control' => 'Thermal Insulated Cargo Bay',
                'gps_tracker_id' => 'GPS-UFS-904D',
                'rating' => 4.8,
                'status' => 'in_transit',
                'specifications' => 'Air-cargo transfer & commercial freight box truck equipped with hydraulic liftgate, shock-absorbing pallet locks, and real-time ELD GPS tracking.',
                'is_featured' => true,
            ],
        ];

        $vehicles = [];
        foreach ($vehiclesData as $vData) {
            $vehicles[$vData['fleet_number']] = Vehicle::updateOrCreate(
                ['fleet_number' => $vData['fleet_number']],
                $vData
            );
        }

        // 2. Seed Certified Drivers & Handlers
        $driversData = [
            [
                'name' => 'Daniel Carter',
                'phone' => '+1 (937) 965-5387',
                'email' => 'd.carter@ufsystems.com',
                'license_number' => 'CDL-A-OH-482910',
                'certification' => 'USDA Class T Live Animal & Express Specialist',
                'years_experience' => 11,
                'rating' => 5.0,
                'status' => 'on_duty',
                'bio' => 'Lead companion-animal & priority transport specialist with over 11 years of incident-free nationwide delivery experience.',
            ],
            [
                'name' => 'Robert Hayes',
                'phone' => '+1 (937) 555-0142',
                'email' => 'r.hayes@ufsystems.com',
                'license_number' => 'CDL-A-IL-938174',
                'certification' => 'Air-Cargo & High-Value Freight Certified',
                'years_experience' => 14,
                'rating' => 4.9,
                'status' => 'on_duty',
                'bio' => 'Veteran interstate freight operator specializing in precision industrial equipment, medical devices, and urgent air-to-ground transfers.',
            ],
            [
                'name' => 'Elena Morales',
                'phone' => '+1 (205) 555-0196',
                'email' => 'e.morales@ufsystems.com',
                'license_number' => 'CDL-B-AL-774205',
                'certification' => 'Intermodal Sea-to-Land & Cold Chain Certified',
                'years_experience' => 9,
                'rating' => 4.9,
                'status' => 'available',
                'bio' => 'Port-clearance and temperature-controlled delivery specialist covering Gulf Coast and Southeast distribution corridors.',
            ],
            [
                'name' => 'James Whitaker',
                'phone' => '+1 (615) 555-0163',
                'email' => 'j.whitaker@ufsystems.com',
                'license_number' => 'CDL-A-TN-661982',
                'certification' => 'Pet Welfare & First-Aid Certified Courier',
                'years_experience' => 8,
                'rating' => 4.8,
                'status' => 'available',
                'bio' => 'Trained in veterinary comfort protocols, scheduled rest-stop hydration checks, and direct doorstep handovers.',
            ],
        ];

        $drivers = [];
        foreach ($driversData as $dData) {
            $drivers[$dData['email']] = Driver::updateOrCreate(
                ['email' => $dData['email']],
                $dData
            );
        }

        // 3. Seed Diverse Sample Shipments with Full Route Coordinates, Vehicle & Driver Assignments
        $shipments = [
            [
                'tracking_number' => 'UFS-2026-849201',
                'item_name' => 'Industrial CNC Precision Laser Module',
                'package_category' => 'Industrial Machinery',
                'pet_breed' => 'Calibrated Optical Assembly',
                'description' => 'Shock-mounted crate containing calibrated industrial laser assembly with moisture-barrier seal.',
                'freight_mode' => 'air',
                'status' => 'in_transit',
                'vehicle_id' => $vehicles['UFS-FL-004']->id,
                'driver_id' => $drivers['r.hayes@ufsystems.com']->id,
                'weight' => '68.4 kg',
                'dimensions' => '110 x 80 x 65 cm',
                'quantity' => 1,
                'sender_name' => 'Apex Precision Manufacturing',
                'sender_email' => 'dispatch@apexprecision.example',
                'sender_phone' => '+1 (312) 555-0192',
                'origin' => 'Chicago, IL, USA',
                'origin_lat' => 41.8781,
                'origin_lng' => -87.6298,
                'recipient_name' => 'Marcus Vance',
                'recipient_email' => 'm.vance@industrialtech.example',
                'recipient_phone' => '+1 (404) 555-0148',
                'destination' => 'Atlanta, GA, USA',
                'destination_lat' => 33.7490,
                'destination_lng' => -84.3880,
                'current_location' => 'Louisville Air Freight Hub, KY',
                'current_lat' => 38.2527,
                'current_lng' => -85.7585,
                'current_speed' => '62 mph',
                'distance_remaining' => '514 km',
                'show_other_locations' => true,
                'dispatch_date' => now()->subDays(2),
                'estimated_delivery_date' => now()->addDays(1),
                'estimated_arrival_time' => '02:30 PM EST',
                'delivery_label' => 'Priority Air Express',
                'refundable_fee_amount' => 350.00,
                'refundable_fee_status' => 'paid_refundable',
                'refundable_fee_note' => 'High-value cargo transit insurance deposit — 100% refundable immediately upon confirmed delivery sign-off.',
                'temperature_range' => 'Ambient Controlled (16°C – 24°C)',
                'last_welfare_check_at' => now()->subHours(2),
                'welfare_notes' => 'Shock-sensor seal verified intact at Louisville sorting hub. Pallet straps double-checked before air-to-ground transfer.',
                'notes' => 'Signature required upon delivery. Handle with shock-absorbing liftgate equipment.',
                'updates' => [
                    [
                        'status' => 'pending',
                        'location' => 'Chicago, IL, USA',
                        'remark' => 'Shipment reservation confirmed and verified under Universal Freight Systems USDOT & Broker Authority.',
                        'latitude' => 41.8781,
                        'longitude' => -87.6298,
                        'occurred_at' => now()->subDays(2)->setTime(9, 15),
                    ],
                    [
                        'status' => 'picked_up',
                        'location' => 'Chicago O\'Hare Cargo Terminal, IL',
                        'remark' => 'Package inspected, barcode sealed, and loaded aboard Transport Unit 04.',
                        'latitude' => 41.9742,
                        'longitude' => -87.9073,
                        'occurred_at' => now()->subDay()->setTime(14, 40),
                    ],
                    [
                        'status' => 'in_transit',
                        'location' => 'Louisville Air Freight Hub, KY',
                        'remark' => 'Arrived at regional air sorting hub. Next leg scheduled for Atlanta distribution center.',
                        'latitude' => 38.2527,
                        'longitude' => -85.7585,
                        'occurred_at' => now()->subHours(5),
                    ],
                ],
            ],
            [
                'tracking_number' => 'UFS-2026-552910',
                'item_name' => 'Golden Retriever Puppy (Name Pending)',
                'package_category' => 'Live Animal / Pet Transport',
                'pet_breed' => 'Purebred Golden Retriever • 10 Weeks Old',
                'description' => 'USDA-compliant climate-controlled pet suite with continuous hydration, orthopedic bedding, and dedicated handler supervision.',
                'freight_mode' => 'land',
                'status' => 'out_for_delivery',
                'vehicle_id' => $vehicles['UFS-FL-001']->id,
                'driver_id' => $drivers['d.carter@ufsystems.com']->id,
                'weight' => '11.2 kg',
                'dimensions' => '71 x 52 x 55 cm',
                'quantity' => 1,
                'sender_name' => 'Meadowbrook Heritage Kennels',
                'sender_email' => 'care@meadowbrook.example',
                'sender_phone' => '+1 (937) 555-0183',
                'origin' => 'Dayton, OH, USA',
                'origin_lat' => 39.7589,
                'origin_lng' => -84.1916,
                'recipient_name' => 'Ronald Blois',
                'recipient_email' => 'ronald.blois@example.com',
                'recipient_phone' => '+1 (615) 555-0174',
                'destination' => 'Nashville, TN, USA',
                'destination_lat' => 36.1627,
                'destination_lng' => -86.7816,
                'current_location' => 'Bowling Green Checkpoint, KY',
                'current_lat' => 36.9685,
                'current_lng' => -86.4808,
                'current_speed' => '58 mph',
                'distance_remaining' => '106 km',
                'show_other_locations' => true,
                'dispatch_date' => now()->subDay(),
                'estimated_delivery_date' => now(),
                'estimated_arrival_time' => '04:15 PM CST',
                'delivery_label' => 'Scheduled Delivery Today',
                'refundable_fee_amount' => 450.00,
                'refundable_fee_status' => 'paid_refundable',
                'refundable_fee_note' => 'Refundable climate-controlled crate & transit clearance deposit. Full $450.00 refund processed immediately upon handover.',
                'temperature_range' => '20°C – 22°C Climate Controlled',
                'last_welfare_check_at' => now()->subMinutes(45),
                'welfare_notes' => 'Comfort break completed at Bowling Green rest station. Fresh water provided, appetite healthy, calm and rested inside ventilated crate. Cabin temperature steady at 21°C.',
                'notes' => 'Scheduled delivery today. Dedicated handler Daniel Carter will call 30 minutes prior to arrival.',
                'updates' => [
                    [
                        'status' => 'pending',
                        'location' => 'Dayton, OH, USA',
                        'remark' => 'Reservation confirmed and veterinary health certificate verified. Transport Unit 01 & handler Daniel Carter assigned.',
                        'latitude' => 39.7589,
                        'longitude' => -84.1916,
                        'occurred_at' => now()->subDay()->setTime(8, 30),
                    ],
                    [
                        'status' => 'picked_up',
                        'location' => 'Cincinnati Logistics Hub, OH',
                        'remark' => 'Actual departure completed. Climate suite pre-chilled to 21°C; puppy settled comfortably with soft bedding.',
                        'latitude' => 39.1031,
                        'longitude' => -84.5120,
                        'occurred_at' => now()->subHours(14),
                    ],
                    [
                        'status' => 'in_transit',
                        'location' => 'Louisville Rest & Welfare Stop, KY',
                        'remark' => 'Scheduled welfare check complete. Fresh water, quick stretch on clean pad, and handler inspection logged.',
                        'latitude' => 38.2527,
                        'longitude' => -85.7585,
                        'occurred_at' => now()->subHours(7),
                    ],
                    [
                        'status' => 'out_for_delivery',
                        'location' => 'Bowling Green Checkpoint, KY',
                        'remark' => 'Approaching final destination. Driver en route to Nashville for scheduled handover today.',
                        'latitude' => 36.9685,
                        'longitude' => -86.4808,
                        'occurred_at' => now()->subHours(1),
                    ],
                ],
            ],
            [
                'tracking_number' => 'UFS-2026-309477',
                'item_name' => 'Commercial Medical Diagnostic Monitors (4 Units)',
                'package_category' => 'Medical & Lab Supplies',
                'pet_breed' => 'Imaging Hardware Class II',
                'description' => 'Palletized medical-grade imaging displays shipped via global sea-to-land intermodal freight.',
                'freight_mode' => 'sea',
                'status' => 'delivered',
                'vehicle_id' => $vehicles['UFS-FL-002']->id,
                'driver_id' => $drivers['e.morales@ufsystems.com']->id,
                'weight' => '142.0 kg',
                'dimensions' => '120 x 100 x 95 cm',
                'quantity' => 4,
                'sender_name' => 'Nordic MedTech GmbH',
                'sender_email' => 'export@nordicmedtech.example',
                'sender_phone' => '+49 40 5550192',
                'origin' => 'Hamburg Port, Germany',
                'origin_lat' => 53.5413,
                'origin_lng' => 9.9841,
                'recipient_name' => 'Dr. Elena Rostova',
                'recipient_email' => 'e.rostova@birminghamclinic.example',
                'recipient_phone' => '+1 (205) 555-0136',
                'destination' => 'Birmingham, AL, USA',
                'destination_lat' => 33.5186,
                'destination_lng' => -86.8104,
                'current_location' => 'Birmingham, AL, USA — Signed & Delivered',
                'current_lat' => 33.5186,
                'current_lng' => -86.8104,
                'current_speed' => '0 mph',
                'distance_remaining' => '0 km',
                'show_other_locations' => false,
                'dispatch_date' => now()->subDays(12),
                'estimated_delivery_date' => now()->subDay(),
                'estimated_arrival_time' => 'Delivered on schedule',
                'delivery_label' => 'Delivered & Verified',
                'refundable_fee_amount' => 600.00,
                'refundable_fee_status' => 'refunded',
                'refundable_fee_note' => 'Customs clearance bond deposit ($600.00) has been 100% refunded to client following delivery confirmation.',
                'temperature_range' => 'Humidity Controlled (40% – 55% RH)',
                'last_welfare_check_at' => now()->subDay(),
                'welfare_notes' => 'All four diagnostic units inspected at receiving dock B with zero exterior damage.',
                'confirmed_by_customer_at' => now()->subDay(),
                'confirmed_by_name' => 'Dr. Elena Rostova',
                'confirmed_by_note' => 'Received all 4 sealed crates intact and verified refundable bond released.',
                'notes' => 'Delivered intact to receiving dock B. Signed by Dr. Rostova.',
                'updates' => [
                    [
                        'status' => 'picked_up',
                        'location' => 'Hamburg Port, Germany',
                        'remark' => 'Containerized sea freight loaded and sealed.',
                        'latitude' => 53.5413,
                        'longitude' => 9.9841,
                        'occurred_at' => now()->subDays(12),
                    ],
                    [
                        'status' => 'customs_clearance',
                        'location' => 'Port of Savannah, GA, USA',
                        'remark' => 'Cleared US Customs and transferred to Universal Freight Systems land carrier.',
                        'latitude' => 32.0809,
                        'longitude' => -81.0912,
                        'occurred_at' => now()->subDays(3),
                    ],
                    [
                        'status' => 'delivered',
                        'location' => 'Birmingham, AL, USA',
                        'remark' => 'Delivered safely and signed by recipient. Refundable deposit released in full.',
                        'latitude' => 33.5186,
                        'longitude' => -86.8104,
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
            } else {
                // Ensure existing seeded records gain coordinates & fleet links cleanly
                foreach ($updates as $update) {
                    $existing = $shipment->updates()->where('location', $update['location'])->first();
                    if ($existing && ($existing->latitude === null || $existing->longitude === null)) {
                        $existing->update([
                            'latitude' => $update['latitude'],
                            'longitude' => $update['longitude'],
                        ]);
                    }
                }
            }
        }

        // 4. Seed Curated Client Reviews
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
