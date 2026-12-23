<?php

namespace Tests\Feature;

use App\Mail\DeliveryConfirmedMail;
use App\Mail\ShipmentCreatedMail;
use App\Mail\ShipmentStatusUpdatedMail;
use App\Models\Review;
use App\Models\Shipment;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ShipmentTrackingAndAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_populates_admin_shipments_and_reviews(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', [
            'email' => 'admin@ufsystems.com',
            'is_admin' => true,
        ]);

        $this->assertGreaterThanOrEqual(3, Shipment::count());
        $this->assertGreaterThanOrEqual(6, Review::approved()->count());
    }

    public function test_home_page_displays_approved_reviews_and_company_credentials(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Universal Freight Systems');
        $response->assertSee('May 27, 2003');
        $response->assertSee('Nov 19, 2011');
        $response->assertSee('+1 (937) 965-5387');
        $response->assertSee('Ronald Blois');
        $response->assertDontSee('Hannah Okafor'); // Pending review must not appear publicly
    }

    public function test_tracking_page_and_lookup_api_return_verified_shipment(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/track-your-shipment')
            ->assertOk()
            ->assertSee('Track Your Shipment')
            ->assertSee('ufs-scanner-overlay');

        $response = $this->postJson('/track-your-shipment/lookup', [
            'tracking_number' => 'ufs-2026-849201',
        ]);

        $response->assertOk()
            ->assertJsonPath('found', true)
            ->assertJsonPath('shipment.tracking_number', 'UFS-2026-849201')
            ->assertJsonPath('shipment.status', 'in_transit')
            ->assertJsonPath('shipment.show_other_locations', true)
            ->assertJsonPath('shipment.vehicle.fleet_number', 'UFS-FL-004')
            ->assertJsonPath('shipment.driver.name', 'Robert Hayes')
            ->assertJsonPath('company.phone', '+1 (937) 965-5387')
            ->assertJsonPath('company.broker_authority_date', 'May 27, 2003')
            ->assertJsonPath('company.usdot_registration_date', 'November 19, 2011');

        $this->postJson('/track-your-shipment/lookup', [
            'tracking_number' => 'UFS-DOES-NOT-EXIST',
        ])->assertStatus(404)->assertJsonPath('found', false);
    }

    public function test_public_receipt_renders_for_valid_tracking_number(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/track-your-shipment/UFS-2026-849201/receipt')
            ->assertOk()
            ->assertSee('Official Shipment Receipt')
            ->assertSee('UFS-2026-849201')
            ->assertSee('May 27, 2003')
            ->assertSee('November 19, 2011');
    }

    public function test_admin_can_login_create_shipment_with_photo_update_status_and_print_receipt(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create([
            'email' => 'admin@ufsystems.com',
            'password' => bcrypt('Admin@12345'),
            'is_admin' => true,
        ]);

        // Guests cannot access admin dashboard
        $this->get('/admin')->assertRedirect(route('admin.login'));

        // Admin login
        $this->post('/admin/login', [
            'email' => 'admin@ufsystems.com',
            'password' => 'Admin@12345',
        ])->assertRedirect(route('admin.dashboard'));

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Logistics Operations Overview');

        // Create shipment with uploaded photo (valid 1x1 PNG without requiring GD)
        $pngBinary = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
        $photo = UploadedFile::fake()->createWithContent('cargo-crate.png', $pngBinary);

        $storeResponse = $this->actingAs($admin)->post('/admin/shipments', [
            'tracking_number' => 'UFS-2026-TEST99',
            'item_name' => 'Precision Optical Microscope',
            'package_category' => 'Medical & Lab Supplies',
            'description' => 'Foam-lined pelican case',
            'freight_mode' => 'air',
            'status' => 'pending',
            'image' => $photo,
            'weight' => '14 kg',
            'dimensions' => '50 x 40 x 30 cm',
            'quantity' => 1,
            'sender_name' => 'Zeiss Lab Supply',
            'origin' => 'Boston, MA',
            'recipient_name' => 'Dr. Samuel Grant',
            'recipient_email' => 's.grant@example.com',
            'destination' => 'Denver, CO',
            'delivery_label' => 'Priority Air Express',
            'refundable_fee_amount' => 250.00,
            'refundable_fee_status' => 'paid_refundable',
            'refundable_fee_note' => '100% refundable upon delivery',
        ]);

        $shipment = Shipment::where('tracking_number', 'UFS-2026-TEST99')->firstOrFail();
        $storeResponse->assertRedirect(route('admin.shipments.show', $shipment));
        $this->assertNotNull($shipment->image_path);
        Storage::disk('public')->assertExists($shipment->image_path);

        // Verify dynamic email body contains client & item details
        $this->actingAs($admin)
            ->get(route('admin.shipments.show', $shipment))
            ->assertOk()
            ->assertSee('Dear Dr. Samuel Grant,')
            ->assertSee('Precision Optical Microscope')
            ->assertSee('Universal Freight Systems');

        // Update status & add milestone
        $this->actingAs($admin)->post(route('admin.shipments.status', $shipment), [
            'status' => 'in_transit',
            'location' => 'Chicago Air Hub, IL',
            'remark' => 'Cleared regional hub scan.',
        ])->assertRedirect(route('admin.shipments.show', $shipment));

        $this->assertDatabaseHas('shipments', [
            'id' => $shipment->id,
            'status' => 'in_transit',
            'current_location' => 'Chicago Air Hub, IL',
        ]);

        // Printable receipt includes package image
        $this->actingAs($admin)
            ->get(route('admin.shipments.receipt', $shipment))
            ->assertOk()
            ->assertSee($shipment->image_url);
    }

    public function test_admin_can_create_approve_change_status_and_delete_reviews(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Create pending review
        $this->actingAs($admin)->post('/admin/reviews', [
            'client_name' => 'Claire Beaumont',
            'client_location' => 'Dallas, TX',
            'package_type' => 'Household Goods',
            'freight_mode' => 'Land Freight',
            'rating' => 5,
            'title' => 'Smooth delivery and full refund',
            'content' => 'I paid all requested fees, received my shipment safely, and got my refundable deposit back.',
            'status' => 'pending',
            'verified_delivery' => '1',
        ])->assertRedirect(route('admin.reviews.index'));

        $review = Review::where('client_name', 'Claire Beaumont')->firstOrFail();
        $this->assertSame('pending', $review->status);

        // Approve review
        $this->actingAs($admin)->patch(route('admin.reviews.status', $review), [
            'status' => 'approved',
        ])->assertRedirect();

        $this->assertSame('approved', $review->fresh()->status);

        // Now appears on home page
        $this->get('/')->assertSee('Claire Beaumont');

        // Delete review
        $this->actingAs($admin)->delete(route('admin.reviews.destroy', $review))
            ->assertRedirect(route('admin.reviews.index'));

        $this->assertDatabaseMissing('reviews', ['id' => $review->id]);
    }

    public function test_admin_can_toggle_other_locations_visibility_per_tracking_number(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@ufsystems.com')->firstOrFail();
        $shipment = Shipment::where('tracking_number', 'UFS-2026-849201')->firstOrFail();

        $this->assertTrue($shipment->show_other_locations);

        // Admin restricts to current location only for this tracking number
        $this->actingAs($admin)
            ->patch(route('admin.shipments.map-visibility', $shipment), [
                'show_other_locations' => '0',
            ])
            ->assertRedirect();

        $this->assertFalse($shipment->fresh()->show_other_locations);

        $this->postJson('/track-your-shipment/lookup', [
            'tracking_number' => 'UFS-2026-849201',
        ])->assertOk()->assertJsonPath('shipment.show_other_locations', false);

        // Admin re-enables other locations for this tracking number
        $this->actingAs($admin)
            ->patch(route('admin.shipments.map-visibility', $shipment), [
                'show_other_locations' => '1',
            ])
            ->assertRedirect();

        $this->assertTrue($shipment->fresh()->show_other_locations);

        $this->postJson('/track-your-shipment/lookup', [
            'tracking_number' => 'UFS-2026-849201',
        ])->assertOk()->assertJsonPath('shipment.show_other_locations', true);
    }

    public function test_vehicle_fleet_gallery_and_customer_document_privacy_and_confirmation(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@ufsystems.com')->firstOrFail();
        $puppy = Shipment::where('tracking_number', 'UFS-2026-552910')->firstOrFail();
        $other = Shipment::where('tracking_number', 'UFS-2026-309477')->firstOrFail();

        // Public tracking page shows Fleet Gallery
        $this->get('/track-your-shipment')
            ->assertOk()
            ->assertSee('Our Transportation Fleet')
            ->assertSee('Transport Unit 01')
            ->assertSee('UFS-FL-001');

        // Admin uploads a veterinary certificate to the puppy shipment
        $pdf = UploadedFile::fake()->create('vet-cert.pdf', 120, 'application/pdf');
        $this->actingAs($admin)
            ->post(route('admin.shipments.documents.store', $puppy), [
                'title' => 'Veterinary Health Certificate',
                'category' => 'veterinary',
                'document' => $pdf,
                'issued_at' => now()->toDateString(),
            ])
            ->assertRedirect();

        $doc = $puppy->documents()->firstOrFail();

        // Correct tracking number can download its own document
        $this->get(route('track.document.download', [$puppy->tracking_number, $doc->id]))
            ->assertOk();

        // Privacy check: another customer's tracking number CANNOT access this document
        $this->get(route('track.document.download', [$other->tracking_number, $doc->id]))
            ->assertNotFound();

        // Customer confirms final delivery
        $this->postJson(route('track.confirm-delivery', $puppy->tracking_number), [
            'confirmed_by_name' => 'Ronald Blois',
            'confirmed_by_note' => 'Puppy arrived happy and healthy!',
        ])
            ->assertOk()
            ->assertJsonPath('confirmed', true)
            ->assertJsonPath('confirmed_by_name', 'Ronald Blois');

        $this->assertNotNull($puppy->fresh()->confirmed_by_customer_at);
        $this->assertSame('delivered', $puppy->fresh()->status);
    }

    public function test_customer_email_notifications_are_sent_on_create_update_and_confirmation(): void
    {
        Mail::fake();
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@ufsystems.com')->firstOrFail();

        // 1. Create shipment -> sends ShipmentCreatedMail
        $this->actingAs($admin)->post('/admin/shipments', [
            'tracking_number' => 'UFS-2026-MAIL01',
            'item_name' => 'Golden Retriever Puppy',
            'package_category' => 'Live Animal / Pet Transport',
            'freight_mode' => 'land',
            'status' => 'pending',
            'quantity' => 1,
            'sender_name' => 'Meadowbrook Kennels',
            'origin' => 'Dayton, OH',
            'recipient_name' => 'Alice Morgan',
            'recipient_email' => 'alice.morgan@example.com',
            'destination' => 'Nashville, TN',
            'refundable_fee_status' => 'none',
        ])->assertRedirect();

        $shipment = Shipment::where('tracking_number', 'UFS-2026-MAIL01')->firstOrFail();

        Mail::assertSent(ShipmentCreatedMail::class, function ($mail) use ($shipment) {
            return $mail->hasTo('alice.morgan@example.com')
                && $mail->shipment->id === $shipment->id;
        });

        // 2. Add checkpoint / status change -> sends ShipmentStatusUpdatedMail
        $this->actingAs($admin)->post(route('admin.shipments.status', $shipment), [
            'status' => 'in_transit',
            'location' => 'Louisville, KY',
            'remark' => 'Welfare stop completed.',
        ])->assertRedirect();

        Mail::assertSent(ShipmentStatusUpdatedMail::class, function ($mail) use ($shipment) {
            return $mail->hasTo('alice.morgan@example.com')
                && $mail->shipment->id === $shipment->id;
        });

        // 3. Customer confirms final delivery -> sends DeliveryConfirmedMail
        $this->postJson(route('track.confirm-delivery', $shipment->tracking_number), [
            'confirmed_by_name' => 'Alice Morgan',
            'confirmed_by_note' => 'Arrived safely!',
        ])->assertOk()->assertJsonPath('email_sent', true);

        Mail::assertSent(DeliveryConfirmedMail::class, function ($mail) use ($shipment) {
            return $mail->hasTo('alice.morgan@example.com')
                && $mail->shipment->id === $shipment->id;
        });
    }
}
