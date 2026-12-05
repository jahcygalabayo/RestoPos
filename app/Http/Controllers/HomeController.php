<?php

namespace App\Http\Controllers;

use App\Models\User;
use DB;
use Hash;
use Illuminate\Http\Request;
use App\Models\Tenant;
use Spatie\Permission\Models\Role;
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }

    public function tenantList()
    {
        $tenants = Tenant::all();
        return view('tenantList',compact('tenants'));
    }
    public function tenantAdd()
    {

        return view('tenantAdd');
    }
    public function tenantMessageForm($id)
    {

        return view('tenantMessage',compact('id'));
    }
    public function tenantMessageStore(Request $request)
    {
        $tenant = Tenant::find($request->id);
        $tenant->update([
            'message' => $request->message,

        ]);
        return redirect('/dashboard');
    }
    public function tenantStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'nullable|date',
            'domains' => 'required|string|max:255|unique:domains,domain',
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|email|max:255',
            'password' => 'required|string|min:12',
        ]);

        $tenant = Tenant::create([
            'name' => $validated['name'],
        ]);

        if (!empty($validated['date'])) {
            $tenant->update([
                'created_at' => $validated['date'],
            ]);
        }

        $tenant->domains()->create([
            'domain' => $validated['domains'],
        ]);

        $tenant->run(function () use ($validated) {
            DB::transaction(function () use ($validated) {
                $now = now();

                // Create the restaurant's main location.
                $locationId = DB::table('locations')->insertGetId([
                    'name' => 'Main Branch',
                    'code' => 'MAIN',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                // Create separate accounts for each payment method.
                $paymentAccounts = [
                    'cashAccounts' => ['Cash', 'CASH'],
                    'cardAccounts' => ['Card', 'CARD'],
                    'onlineAccounts' => ['Online', 'ONLINE'],
                    'gpayAccounts' => ['GPay', 'GPAY'],
                    'phonepeAccounts' => ['PhonePe', 'PHONEPE'],
                    'amazonpayAccounts' => ['Amazon Pay', 'AMAZONPAY'],
                ];

                $accountMappings = [];

                foreach ($paymentAccounts as $field => $accountInfo) {
                    [$accountName, $accountCode] = $accountInfo;

                    $accountId = DB::table('accounts')->insertGetId([
                        'name' => $accountName,
                        'code' => $accountCode,
                        'balance' => 0,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);

                    $accountMappings[$field] = json_encode([
                        $locationId => $accountId,
                    ]);
                }

                // Create the default walk-in customer.
                $customerId = DB::table('customers')->insertGetId([
                    'name' => 'Walk-in Customer',
                    'points' => 0,
                    'no_points' => 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                // Create the tenant administrator.
                $user = User::create([
                    'name' => $validated['admin_name'],
                    'email' => $validated['admin_email'],
                    'password' => Hash::make($validated['password']),
                ]);

                // Give the administrator access to the main branch
                // and initialize all payment account mappings.
                DB::table('users')
                    ->where('id', $user->id)
                    ->update(array_merge([
                        'locations' => json_encode([$locationId]),
                        'updated_at' => $now,
                    ], $accountMappings));

                // Create and assign the Super Admin role.
                $role = Role::firstOrCreate([
                    'name' => 'Super Admin',
                    'guard_name' => 'api',
                ]);

                DB::table('model_has_roles')->updateOrInsert([
                    'role_id' => $role->id,
                    'model_type' => User::class,
                    'model_id' => $user->id,
                ], []);

                // Create the restaurant's initial settings.
                DB::table('settings')->insert([
                    'business_name' => $validated['name'],
                    'currency' => '₱',
                    'account_id' => $accountMappings['cashAccounts']
                        ? json_decode($accountMappings['cashAccounts'], true)[$locationId]
                        : null,
                    'location_id' => $locationId,
                    'customer_id' => $customerId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            });
        });

        return redirect('/dashboard');
    }

    function tenantDelete($id)
    {
        Tenant::find($id)->delete();
        return redirect('/dashboard');
    }
}
