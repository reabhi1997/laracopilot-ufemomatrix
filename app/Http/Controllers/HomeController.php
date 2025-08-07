<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the main website
     */
    public function index(): View
    {
        $data = [
            'company' => [
                'name' => 'TechCorp Solutions',
                'tagline' => 'Innovating Tomorrow\'s Technology Today',
                'description' => 'Leading technology company specializing in cutting-edge software solutions, AI development, and digital transformation services.',
            ],
            'services' => [
                [
                    'icon' => 'code',
                    'title' => 'Custom Software Development',
                    'description' => 'Build scalable, robust applications tailored to your business needs with modern technologies and best practices.',
                    'features' => ['Web Applications', 'Mobile Apps', 'API Development', 'Cloud Solutions']
                ],
                [
                    'icon' => 'brain',
                    'title' => 'AI & Machine Learning',
                    'description' => 'Harness the power of artificial intelligence to automate processes and gain valuable insights from your data.',
                    'features' => ['Predictive Analytics', 'Natural Language Processing', 'Computer Vision', 'Automation']
                ],
                [
                    'icon' => 'shield',
                    'title' => 'Cybersecurity Solutions',
                    'description' => 'Protect your digital assets with comprehensive security measures and proactive threat management.',
                    'features' => ['Security Audits', 'Penetration Testing', 'Compliance', 'Monitoring']
                ],
                [
                    'icon' => 'cloud',
                    'title' => 'Cloud Infrastructure',
                    'description' => 'Migrate and optimize your infrastructure with scalable cloud solutions for better performance and cost efficiency.',
                    'features' => ['Cloud Migration', 'DevOps', 'Monitoring', 'Optimization']
                ]
            ],
            'stats' => [
                ['number' => '500+', 'label' => 'Projects Completed'],
                ['number' => '150+', 'label' => 'Happy Clients'],
                ['number' => '50+', 'label' => 'Team Members'],
                ['number' => '5+', 'label' => 'Years Experience']
            ],
            'testimonials' => [
                [
                    'name' => 'Sarah Johnson',
                    'company' => 'FinanceFlow Inc.',
                    'role' => 'CTO',
                    'content' => 'TechCorp transformed our entire digital infrastructure. Their expertise in cloud solutions helped us scale efficiently while reducing costs by 40%.',
                    'rating' => 5
                ],
                [
                    'name' => 'Michael Chen',
                    'company' => 'RetailMax',
                    'role' => 'CEO',
                    'content' => 'The AI-powered analytics platform they built for us has revolutionized how we understand our customers. Exceptional work and ongoing support.',
                    'rating' => 5
                ],
                [
                    'name' => 'Emily Rodriguez',
                    'company' => 'HealthTech Solutions',
                    'role' => 'Product Manager',
                    'content' => 'Professional, innovative, and reliable. TechCorp delivered our mobile app ahead of schedule with features that exceeded our expectations.',
                    'rating' => 5
                ]
            ]
        ];

        return view('welcome', compact('data'));
    }
}