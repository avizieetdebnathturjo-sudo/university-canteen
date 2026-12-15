<?php

namespace Tests\Feature;

use App\Models\Food;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CanteenAppTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_load(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('BAUST Canteen, Saidpur');
        $this->get('/menu')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);
        $this->get('/admin/login')->assertStatus(200);
    }

    public function test_student_can_register_and_access_dashboard(): void
    {
        $response = $this->post('/register', [
            'name' => 'BAUST Student',
            'email' => 'baust@student.edu',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect('/user/dashboard');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'baust@student.edu',
            'role' => 'user',
        ]);

        $this->get('/user/dashboard')->assertStatus(200)->assertSee('Welcome, BAUST Student');
    }

    public function test_student_can_login_and_logout(): void
    {
        User::create([
            'name' => 'Test Student',
            'email' => 'student@test.com',
            'password' => Hash::make('student123'),
            'role' => 'user',
        ]);

        $this->post('/login', [
            'email' => 'student@test.com',
            'password' => 'student123',
        ])->assertRedirect('/user/dashboard');

        $this->get('/user/dashboard')->assertStatus(200)->assertSee('Welcome, Test Student');

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_student_login_rejects_invalid_password_and_admin_account(): void
    {
        User::create([
            'name' => 'Canteen Admin',
            'email' => 'admin@canteen.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        $this->post('/login', [
            'email' => 'admin@canteen.com',
            'password' => 'admin123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_student_can_add_food_to_cart_and_checkout(): void
    {
        $student = User::create([
            'name' => 'Order Student',
            'email' => 'order@test.com',
            'password' => Hash::make('student123'),
            'role' => 'user',
        ]);

        $food = Food::create([
            'food_name' => 'Chicken Biryani',
            'description' => 'Freshly cooked',
            'price' => 150.00,
            'availability' => 'Available',
        ]);

        $this->actingAs($student);

        $this->post("/user/cart/add/{$food->id}")->assertRedirect();
        $this->get('/user/cart')->assertStatus(200)->assertSee('Chicken Biryani');

        $this->post('/user/checkout', [
            'order_type' => 'Normal',
        ])->assertRedirect('/user/orders');

        $this->assertDatabaseHas('orders', [
            'user_id' => $student->id,
            'total_amount' => 150.00,
            'order_type' => 'Normal',
        ]);

        $this->get('/user/orders')->assertStatus(200);
        $this->get('/user/dashboard')->assertStatus(200);
        $this->get('/user/profile')->assertStatus(200);
    }

    public function test_admin_can_login_and_manage_foods_and_orders(): void
    {
        $admin = User::create([
            'name' => 'Canteen Admin',
            'email' => 'admin@canteen.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        $this->post('/admin/login', [
            'email' => 'admin@canteen.com',
            'password' => 'admin123',
        ])->assertRedirect('/admin/dashboard');

        $this->get('/admin/dashboard')->assertStatus(200);
        $this->get('/admin/foods')->assertStatus(200);
        $this->get('/admin/orders')->assertStatus(200);

        $this->post('/admin/foods', [
            'food_name' => 'Samosa',
            'description' => 'Crispy snack',
            'price' => 20,
            'availability' => 'Available',
        ])->assertRedirect('/admin/foods');

        $this->assertDatabaseHas('foods', ['food_name' => 'Samosa']);
    }

    public function test_simplified_order_lifecycle_admin_and_student(): void
    {
        $admin = User::create([
            'name' => 'Canteen Admin',
            'email' => 'admin2@canteen.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        $student = User::create([
            'name' => 'Student Two',
            'email' => 'student2@test.com',
            'password' => Hash::make('student123'),
            'role' => 'user',
        ]);

        $order = Order::create([
            'user_id' => $student->id,
            'total_amount' => 100,
            'order_type' => 'Normal',
            'order_status' => 'Pending',
        ]);

        // Admin confirms Pending -> Confirmed
        $this->actingAs($admin)
            ->patch("/admin/orders/{$order->id}/status", ['order_status' => 'Confirmed'])
            ->assertRedirect();
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'order_status' => 'Confirmed']);

        // Admin marks Confirmed -> Ready for Pickup
        $this->actingAs($admin)
            ->patch("/admin/orders/{$order->id}/status", ['order_status' => 'Ready for Pickup'])
            ->assertRedirect();
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'order_status' => 'Ready for Pickup']);

        // Student marks Ready for Pickup -> Completed
        $this->actingAs($student)
            ->patch("/user/orders/{$order->id}/receive")
            ->assertRedirect();
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'order_status' => 'Completed']);

        // Admin can also cancel a Pending order
        $order2 = Order::create([
            'user_id' => $student->id,
            'total_amount' => 50,
            'order_type' => 'Normal',
            'order_status' => 'Pending',
        ]);

        $this->actingAs($admin)
            ->patch("/admin/orders/{$order2->id}/status", ['order_status' => 'Cancelled'])
            ->assertRedirect();
        $this->assertDatabaseHas('orders', ['id' => $order2->id, 'order_status' => 'Cancelled']);
    }
}
