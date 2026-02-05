<?php

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $role = $user['role'];

        if ($role === 'admin') {
            redirect('/dashboard/admin');
        }

        if ($role === 'officer') {
            redirect('/dashboard/officer');
        }

        redirect('/dashboard/vendor');
    }

    public function admin()
    {
        Gate::authorize('viewAdminDashboard', self::fakeResource('Dashboard'));

        view('dashboard/admin');
    }

    public function officer()
    {
        Gate::authorize('viewOfficerDashboard', self::fakeResource('Dashboard'));

        view('dashboard/officer');
    }

    public function vendor()
    {
        Gate::authorize('viewVendorDashboard', self::fakeResource('Dashboard'));

        view('dashboard/vendor');
    }

    protected static function fakeResource(string $model): array
    {
        return ['_model' => $model];
    }
}
