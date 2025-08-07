<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AdminController extends Controller
{
    /**
     * Check admin authentication for all methods
     */
    private function checkAuth()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        return null;
    }

    /**
     * Admin Dashboard
     */
    public function dashboard(): View|RedirectResponse
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $data = [
            'stats' => [
                'total_users' => ['value' => 12547, 'change' => '+12.5%', 'trend' => 'up'],
                'active_projects' => ['value' => 89, 'change' => '+8.2%', 'trend' => 'up'],
                'revenue' => ['value' => '$2.4M', 'change' => '+15.3%', 'trend' => 'up'],
                'team_members' => ['value' => 52, 'change' => '+3.1%', 'trend' => 'up']
            ],
            'recent_activities' => [
                ['action' => 'New project "Mobile App Redesign" created', 'user' => 'Sarah Johnson', 'time' => '2 hours ago'],
                ['action' => 'User registration spike detected', 'user' => 'System Alert', 'time' => '4 hours ago'],
                ['action' => 'Server maintenance completed', 'user' => 'DevOps Team', 'time' => '6 hours ago'],
                ['action' => 'New team member onboarded', 'user' => 'HR Department', 'time' => '1 day ago'],
                ['action' => 'Security audit passed', 'user' => 'Security Team', 'time' => '2 days ago']
            ],
            'chart_data' => [
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                'revenue' => [180000, 220000, 190000, 280000, 310000, 240000],
                'users' => [8500, 9200, 8800, 10500, 11200, 12547]
            ]
        ];

        return view('admin.dashboard', compact('data'));
    }

    /**
     * Users Management
     */
    public function users(): View|RedirectResponse
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $data = [
            'stats' => [
                'total_users' => 12547,
                'active_users' => 8934,
                'new_today' => 47,
                'premium_users' => 3421
            ],
            'users' => [
                ['id' => 1, 'name' => 'John Smith', 'email' => 'john@example.com', 'role' => 'Premium', 'status' => 'Active', 'joined' => '2024-01-15'],
                ['id' => 2, 'name' => 'Emma Wilson', 'email' => 'emma@example.com', 'role' => 'Free', 'status' => 'Active', 'joined' => '2024-01-12'],
                ['id' => 3, 'name' => 'Michael Brown', 'email' => 'michael@example.com', 'role' => 'Premium', 'status' => 'Inactive', 'joined' => '2024-01-10'],
                ['id' => 4, 'name' => 'Sarah Davis', 'email' => 'sarah@example.com', 'role' => 'Enterprise', 'status' => 'Active', 'joined' => '2024-01-08'],
                ['id' => 5, 'name' => 'David Johnson', 'email' => 'david@example.com', 'role' => 'Free', 'status' => 'Active', 'joined' => '2024-01-05']
            ]
        ];

        return view('admin.users', compact('data'));
    }

    /**
     * Projects Management
     */
    public function projects(): View|RedirectResponse
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $data = [
            'stats' => [
                'total_projects' => 89,
                'active_projects' => 34,
                'completed_projects' => 45,
                'on_hold' => 10
            ],
            'projects' => [
                ['id' => 1, 'name' => 'E-commerce Platform', 'client' => 'RetailMax Corp', 'status' => 'In Progress', 'progress' => 75, 'deadline' => '2024-02-15'],
                ['id' => 2, 'name' => 'Mobile Banking App', 'client' => 'FinanceFlow Inc', 'status' => 'In Progress', 'progress' => 60, 'deadline' => '2024-03-01'],
                ['id' => 3, 'name' => 'AI Analytics Dashboard', 'client' => 'DataTech Solutions', 'status' => 'Completed', 'progress' => 100, 'deadline' => '2024-01-20'],
                ['id' => 4, 'name' => 'Healthcare Portal', 'client' => 'MediCare Systems', 'status' => 'Planning', 'progress' => 15, 'deadline' => '2024-04-10'],
                ['id' => 5, 'name' => 'Inventory Management', 'client' => 'LogiFlow Ltd', 'status' => 'On Hold', 'progress' => 30, 'deadline' => '2024-03-15']
            ]
        ];

        return view('admin.projects', compact('data'));
    }

    /**
     * Analytics Dashboard
     */
    public function analytics(): View|RedirectResponse
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $data = [
            'metrics' => [
                'page_views' => ['value' => '2.4M', 'change' => '+18.2%'],
                'bounce_rate' => ['value' => '24.5%', 'change' => '-5.1%'],
                'avg_session' => ['value' => '4:32', 'change' => '+12.8%'],
                'conversion_rate' => ['value' => '3.8%', 'change' => '+2.1%']
            ],
            'traffic_sources' => [
                ['source' => 'Organic Search', 'visitors' => 45600, 'percentage' => 38.2],
                ['source' => 'Direct', 'visitors' => 32400, 'percentage' => 27.1],
                ['source' => 'Social Media', 'visitors' => 24800, 'percentage' => 20.8],
                ['source' => 'Referrals', 'visitors' => 16800, 'percentage' => 14.1]
            ],
            'chart_data' => [
                'labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                'visitors' => [4200, 5100, 4800, 6200, 7100, 3900, 3200]
            ]
        ];

        return view('admin.analytics', compact('data'));
    }

    /**
     * Team Management
     */
    public function team(): View|RedirectResponse
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $data = [
            'stats' => [
                'total_members' => 52,
                'departments' => 8,
                'remote_workers' => 23,
                'new_hires' => 5
            ],
            'team_members' => [
                ['id' => 1, 'name' => 'Alex Thompson', 'role' => 'Lead Developer', 'department' => 'Engineering', 'status' => 'Active', 'location' => 'Remote'],
                ['id' => 2, 'name' => 'Maria Garcia', 'role' => 'UX Designer', 'department' => 'Design', 'status' => 'Active', 'location' => 'Office'],
                ['id' => 3, 'name' => 'James Wilson', 'role' => 'Project Manager', 'department' => 'Management', 'status' => 'Active', 'location' => 'Office'],
                ['id' => 4, 'name' => 'Lisa Chen', 'role' => 'Data Scientist', 'department' => 'Analytics', 'status' => 'Active', 'location' => 'Remote'],
                ['id' => 5, 'name' => 'Robert Kim', 'role' => 'DevOps Engineer', 'department' => 'Operations', 'status' => 'On Leave', 'location' => 'Remote']
            ],
            'departments' => [
                ['name' => 'Engineering', 'count' => 18, 'lead' => 'Alex Thompson'],
                ['name' => 'Design', 'count' => 8, 'lead' => 'Maria Garcia'],
                ['name' => 'Marketing', 'count' => 6, 'lead' => 'Jennifer Lopez'],
                ['name' => 'Sales', 'count' => 9, 'lead' => 'Michael Johnson'],
                ['name' => 'Operations', 'count' => 7, 'lead' => 'Sarah Davis'],
                ['name' => 'HR', 'count' => 4, 'lead' => 'Emily Wilson']
            ]
        ];

        return view('admin.team', compact('data'));
    }

    /**
     * Settings Panel
     */
    public function settings(): View|RedirectResponse
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $data = [
            'system_settings' => [
                'site_name' => 'TechCorp Solutions',
                'site_description' => 'Leading technology company specializing in software solutions',
                'contact_email' => 'contact@techcorp.com',
                'support_email' => 'support@techcorp.com',
                'phone' => '+1 (555) 123-4567',
                'address' => '123 Tech Street, Silicon Valley, CA 94000'
            ],
            'security_settings' => [
                'two_factor_auth' => true,
                'session_timeout' => 30,
                'password_expiry' => 90,
                'login_attempts' => 5
            ],
            'notification_settings' => [
                'email_notifications' => true,
                'sms_notifications' => false,
                'push_notifications' => true,
                'weekly_reports' => true
            ]
        ];

        return view('admin.settings', compact('data'));
    }

    /**
     * Reports Dashboard
     */
    public function reports(): View|RedirectResponse
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $data = [
            'report_types' => [
                ['name' => 'User Activity Report', 'description' => 'Detailed user engagement and activity metrics', 'last_generated' => '2024-01-15'],
                ['name' => 'Financial Report', 'description' => 'Revenue, expenses, and profit analysis', 'last_generated' => '2024-01-14'],
                ['name' => 'Project Progress Report', 'description' => 'Current status of all active projects', 'last_generated' => '2024-01-13'],
                ['name' => 'Security Audit Report', 'description' => 'System security assessment and recommendations', 'last_generated' => '2024-01-10']
            ],
            'recent_reports' => [
                ['title' => 'Q4 2023 Performance Review', 'type' => 'Performance', 'generated' => '2024-01-01', 'size' => '2.4 MB'],
                ['title' => 'December User Analytics', 'type' => 'Analytics', 'generated' => '2023-12-31', 'size' => '1.8 MB'],
                ['title' => 'Year-End Financial Summary', 'type' => 'Financial', 'generated' => '2023-12-30', 'size' => '3.2 MB'],
                ['title' => 'Security Assessment Q4', 'type' => 'Security', 'generated' => '2023-12-28', 'size' => '1.5 MB']
            ]
        ];

        return view('admin.reports', compact('data'));
    }
}