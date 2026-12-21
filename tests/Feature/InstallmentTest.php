<?php

namespace Tests\Feature;

use App\Models\Installment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InstallmentTest extends TestCase
{
    use RefreshDatabase;

    private function plan(User $user, array $attrs = []): Installment
    {
        return $user->installments()->create($attrs + [
            'name' => 'Motor', 'monthly_amount' => 500000, 'tenor_months' => 12, 'start_date' => '2026-01-10',
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_register_then_dashboard(): void
    {
        $this->post('/register', ['name' => 'A', 'email' => 'a@x.test', 'password' => 'secret123', 'password_confirmation' => 'secret123'])
            ->assertRedirect('/');
        $this->get('/')->assertOk()->assertSee('Belum ada cicilan');
    }

    public function test_create_installment_and_totals(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/installments', [
            'name' => 'HP', 'monthly_amount' => 300000, 'tenor_months' => 6, 'start_date' => '2026-01-05',
        ])->assertRedirect();

        $plan = $user->installments()->first();
        $this->assertSame(1800000, $plan->total());
        $this->assertSame(1800000, $plan->remaining());
        $this->assertSame('2026-01-05', $plan->nextDue()->toDateString());
    }

    public function test_payment_with_proof_updates_progress_and_is_private(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $plan = $this->plan($user);

        $this->actingAs($user)->post("/installments/{$plan->id}/payments", [
            'paid_at' => '2026-01-10', 'amount' => 1000000, 'proof' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertRedirect();

        $plan->refresh();
        $payment = $plan->payments->first();
        Storage::disk('local')->assertExists($payment->proof_path);
        $this->assertSame(2, $plan->monthsPaid());
        $this->assertSame(5000000, $plan->remaining());
        $this->assertSame('2026-03-10', $plan->nextDue()->toDateString());

        $this->get("/installments/{$plan->id}/payments/{$payment->id}/proof")->assertOk();

        $this->actingAs(User::factory()->create());
        $this->get("/installments/{$plan->id}")->assertNotFound();
        $this->get("/installments/{$plan->id}/payments/{$payment->id}/proof")->assertNotFound();
        $this->get("/installments/{$plan->id}/export/pdf")->assertNotFound();
        $this->delete("/installments/{$plan->id}")->assertNotFound();
    }

    public function test_rejects_non_image_proof(): void
    {
        $user = User::factory()->create();
        $plan = $this->plan($user);

        $this->actingAs($user)->post("/installments/{$plan->id}/payments", [
            'paid_at' => '2026-01-10', 'amount' => 500000, 'proof' => UploadedFile::fake()->create('x.pdf', 10, 'application/pdf'),
        ])->assertSessionHasErrors('proof');
        $this->assertSame(0, $plan->payments()->count());
    }

    public function test_paid_off_and_delete_removes_proof(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $plan = $this->plan($user, ['tenor_months' => 2]);
        $this->actingAs($user)->post("/installments/{$plan->id}/payments", [
            'paid_at' => '2026-01-10', 'amount' => 1000000, 'proof' => UploadedFile::fake()->image('b.png'),
        ]);
        $plan->refresh();
        $this->assertTrue($plan->isPaidOff());
        $this->assertNull($plan->nextDue());

        $path = $plan->payments->first()->proof_path;
        $this->delete("/installments/{$plan->id}")->assertRedirect('/');
        Storage::disk('local')->assertMissing($path);
    }

    public function test_exports_include_proof(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $plan = $this->plan($user);
        $this->actingAs($user)->post("/installments/{$plan->id}/payments", [
            'paid_at' => '2026-01-10', 'amount' => 500000, 'proof' => UploadedFile::fake()->image('b.png', 200, 300),
        ]);

        $xlsx = $this->get("/installments/{$plan->id}/export/excel");
        $xlsx->assertOk()->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $file = tempnam(sys_get_temp_dir(), 'x');
        file_put_contents($file, $xlsx->streamedContent());
        $zip = new \ZipArchive;
        $zip->open($file);
        $media = array_filter(range(0, $zip->numFiles - 1), fn ($i) => str_starts_with($zip->getNameIndex($i), 'xl/media/'));
        $this->assertCount(1, $media, 'proof image embedded in xlsx');
        unlink($file);

        $pdf = $this->get("/installments/{$plan->id}/export/pdf");
        $pdf->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString('/Subtype /Image', $pdf->getContent());
    }
}
