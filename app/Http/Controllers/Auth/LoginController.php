<?php



namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Cache;
use DB;
use Illuminate\Support\Facades\Log;


class LoginController extends Controller

{



    use AuthenticatesUsers;



    protected $redirectTo = null;

    /**

     * Create a new controller instance.

     *

     * @return void

     */

    public function __construct()

    {

        $this->middleware('guest')->except('logout');

    }

    public function showLoginForm()
    {
        //getting theme
        if(isset($_COOKIE['theme']))
            $theme = $_COOKIE['theme'];
        else
            $theme = 'light';
        
        // Determine tenant-specific cache key (prevents cross-tenant leakage)
        $tenant = function_exists('tenancy') ? tenancy()->tenant : null;
        $cacheKey = $tenant ? 'general_setting:tenant:' . $tenant->id : 'general_setting:central';

        //get general setting value with error handling
        try {
            $general_setting = Cache::remember($cacheKey, 60*60*24*365, function () {
                return DB::table('general_settings')->latest()->first();
            });
        } catch (\Exception $e) {
            $general_setting = null;
        }

        $fallbackTitle = $tenant
            ? ($tenant->company_name ? ($tenant->company_name . ' - SalePro POS') : 'SalePro POS Tenant')
            : (config('app.name') ?: 'SalePro POS');

        $defaults = [
            'site_title' => $fallbackTitle,
            'site_logo' => '20250102042651.png',
            'developed_by' => 'Lioncoders',
            'company_name' => $tenant->company_name ?? null,
            'package_id' => null,
        ];

        if ($general_setting) {
            $general_setting = (object) array_merge($defaults, (array) $general_setting);
        } else {
            $general_setting = (object) $defaults;
        }

        // Get number of users with error handling
        $numberOfUserAccount = 0;
        try {
            $numberOfUserAccount = \App\Models\User::where('is_active', true)->count();
        } catch (\Exception $e) {
            // Silently handle database errors
        }
        
        return view('backend.auth.login', compact('theme', 'general_setting', 'numberOfUserAccount'));
    }

    public function login(Request $request)
    {
        ///////////////////////
        if (!env('USER_VERIFIED') && $request->has('demo_db_name')) {
            session(['database' => $request->query('demo_db_name')]);
        }
        ///////////////////////

        $input = $request->all();

        $this->validate($request, [
            'name' => 'required',
            'password' => 'required',
        ]);

        $fieldType = filter_var($request->name, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

        $tenantConnection = config('database.connections.tenant');
        $tenantDatabase = is_array($tenantConnection) ? ($tenantConnection['database'] ?? null) : null;

        Log::info('Tenant login attempt', [
            'host' => $request->getHost(),
            'url' => $request->fullUrl(),
            'database_default' => config('database.default'),
            'tenant_database' => $tenantDatabase,
            'credential_field' => $fieldType,
            'user_identifier' => $input['name'],
        ]);

        if(auth()->attempt(array($fieldType => $input['name'], 'password' => $input['password'])))
        {
            setcookie('login_now', 1, time() + (86400 * 1), "/");
            //return redirect('/dashboard');
            Log::info('Tenant login successful', [
                'user_id' => auth()->id(),
                'tenant_database' => $tenantDatabase,
            ]);
            return redirect()->intended('/dashboard');
        }
        else {
            Log::warning('Tenant login failed', [
                'user_identifier' => $input['name'],
                'tenant_database' => $tenantDatabase,
            ]);
            return redirect()->route('login')->with('error', __('db.Username And Password Are Wrong.'));
        }
    }

    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login'); // Replace with your desired URL
    }
}
