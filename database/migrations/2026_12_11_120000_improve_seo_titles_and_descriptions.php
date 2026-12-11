<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Gives the pages with generic search titles the same shape as the service
 * pages that bring in enquiries: what it is, "in Navi Mumbai", the brand.
 * Admin-edited copy is preserved: a value is only replaced while it still
 * holds the previous copy (null matches an empty value).
 */
return new class extends Migration
{
    /**
     * table => slug => column => [previous value, new value]
     *
     * @var array<string, array<string, array<string, array{0: string|null, 1: string}>>>
     */
    private const CHANGES = [
        'services' => [
            'crm-development' => [
                'seo_title' => ['Custom CRM Development Company | Tectignis IT Solutions', 'CRM Development Company in Navi Mumbai | Tectignis'],
                'seo_description' => ['Build a custom CRM with Tectignis to manage leads, automate sales, improve customer relationships, and boost business growth with scalable CRM solutions.', 'CRM development in Navi Mumbai for sales and service teams. Custom CRM to manage leads, follow-ups, quotations, WhatsApp, reports and integrations.'],
            ],
            'erp-development' => [
                'seo_title' => ['Custom ERP Development Company | Tectignis IT Solutions', 'ERP Software Development Company in Navi Mumbai | Tectignis'],
                'seo_description' => ['Tectignis develops custom ERP software to streamline finance, HR, inventory, sales, and operations with secure, scalable, and integrated ERP solutions.', 'ERP software development in Navi Mumbai for finance, HR, inventory, sales and production. Custom, secure ERP built around how your business works.'],
            ],
            'saas-product-development' => [
                'seo_title' => ['SaaS Product Development Company | Tectignis IT Solutions', 'SaaS Development Company in Navi Mumbai | Tectignis'],
                'seo_description' => ['Build secure, scalable SaaS products with Tectignis. We develop cloud-native, multi-tenant SaaS applications with subscription billing, APIs, and enterprise security.', 'SaaS product development in Navi Mumbai: multi-tenant platforms with subscription billing, APIs, cloud hosting and security, from MVP to scale.'],
            ],
            'mobile-app-development' => [
                'seo_title' => ['App Development Services | Android & iOS Apps | Tectignis', 'Mobile App Development Company in Navi Mumbai | Tectignis'],
                'seo_description' => ['Tectignis offers custom mobile app development services in Navi Mumbai. We build secure Android, iOS, Flutter, and React Native apps for startups and enterprises.', 'Mobile app development company in Navi Mumbai building secure Android, iOS, Flutter and React Native apps for startups and enterprises.'],
            ],
            'web-application-development' => [
                'seo_title' => ['Custom Web Application Development Company in Navi Mumbai | Tectignis', 'Web Application Development in Navi Mumbai | Tectignis'],
                'seo_description' => ['Tectignis offers custom web application development services in Navi Mumbai. We build secure, scalable, and high-performance business applications, SaaS platforms, CRM, ERP, and enterprise software.', 'Web application development in Navi Mumbai for portals, dashboards, SaaS platforms and business systems. Secure, scalable and built for your workflow.'],
            ],
            'ecommerce-development' => [
                'seo_description' => ['Build a secure, scalable, and SEO-friendly online store with Tectignis. We provide custom eCommerce development, payment gateway integration, inventory management, and mobile-responsive shopping experiences.', 'E-commerce development in Navi Mumbai. WooCommerce and custom online stores with payment gateways, inventory, shipping and SEO-ready pages.'],
            ],
        ],
        'capabilities' => [
            'infrastructure-surveillance' => [
                'seo_title' => ['IT Infrastructure & CCTV Surveillance Solutions Company | Tectignis', 'IT Infrastructure & CCTV Company in Navi Mumbai | Tectignis'],
                'seo_description' => ['Comprehensive IT infrastructure, networking, CCTV surveillance, access control, server management, storage, and AMC services for businesses.', 'IT infrastructure company in Navi Mumbai for networking, CCTV, access control, servers, storage, structured cabling and AMC support.'],
            ],
            'cloud-security' => [
                'seo_title' => ['Cloud Consulting & Cyber Security Services Company | Tectignis', 'Cloud & Cyber Security Company in Navi Mumbai | Tectignis'],
                'seo_description' => ['Protect and scale your business with cloud migration, cybersecurity consulting, VAPT services, managed security, and cloud infrastructure solutions.', 'Cloud and cyber security company in Navi Mumbai for AWS, Azure and Google Cloud, migration, VAPT, firewalls and SOC support.'],
            ],
            'ai-automation' => [
                'seo_title' => ['AI Development & Business Automation Solutions Company | Tectignis', 'AI & Automation Company in Navi Mumbai | Tectignis'],
                'seo_description' => ['Transform your business with AI-powered chatbots, workflow automation, machine learning solutions, WhatsApp automation, and intelligent business processes.', 'AI and automation company in Navi Mumbai for chatbots, WhatsApp automation, voice bots, machine learning, OCR and workflow automation.'],
            ],
            'smart-security-solutions' => [
                'seo_title' => [null, 'Smart Security Systems in Navi Mumbai | Tectignis'],
                'seo_description' => [null, 'Smart security systems in Navi Mumbai: CCTV, access control, visitor management and biometric attendance, with installation and AMC support.'],
            ],
        ],
        'solutions' => [
            'erp-solutions' => ['seo_title' => ['ERP Solutions | Tectignis', 'ERP Solutions for Businesses in Navi Mumbai | Tectignis']],
            'crm-solutions' => ['seo_title' => ['CRM Solutions | Tectignis', 'CRM Solutions for Sales Teams in Navi Mumbai | Tectignis']],
            'hrms-solutions' => ['seo_title' => ['HRMS Solutions | Tectignis', 'HRMS & Payroll Solutions in Navi Mumbai | Tectignis']],
            'ai-solutions' => ['seo_title' => ['AI Solutions | Tectignis', 'AI Solutions for Businesses in Navi Mumbai | Tectignis']],
            'cloud-solutions' => ['seo_title' => ['Cloud Solutions | Tectignis', 'Cloud Solutions Provider in Navi Mumbai | Tectignis']],
            'cybersecurity-solutions' => ['seo_title' => ['Cybersecurity Solutions | Tectignis', 'Cybersecurity Solutions in Navi Mumbai | Tectignis']],
            'automation-solutions' => ['seo_title' => ['Business Automation Solutions | Tectignis', 'Business Automation Solutions in Navi Mumbai | Tectignis']],
            'smart-security-solutions' => ['seo_title' => ['Smart Security Solutions | Tectignis', 'CCTV & Smart Security Solutions in Navi Mumbai | Tectignis']],
        ],
        'industries' => [
            'warehousing-logistics-smart-facilities' => [
                'seo_title' => ['Warehousing, Logistics & Smart Facilities Technology Solutions | Tectignis', 'Warehouse & Smart Facility IT Solutions | Tectignis'],
                'seo_description' => ['Booking engines, travel portals, and itinerary platforms for the travel trade.', 'Warehouse networking, CCTV, access control, inventory and logistics software that keep warehouses and smart facilities connected and secure.'],
                'short_description' => ['Booking engines, travel portals, and itinerary platforms for the travel trade.', 'Networking, surveillance, inventory and logistics systems that keep warehouses and smart facilities connected and secure.'],
            ],
            'startups-smes-growing-businesses' => [
                'seo_title' => ['Startups, SMEs & Growing Businesses Technology Solutions | Tectignis', 'IT Solutions for Startups & SMEs | Tectignis'],
                'seo_description' => ['MVP development and scalable products that take ideas to market fast.', 'IT solutions for startups and SMEs: MVP development, websites, business software, cloud and IT support that scale as you grow.'],
            ],
            'banking-finance-services' => [
                'seo_description' => ['Secure fintech, lending, and digital banking platforms with compliance built in.', 'Technology for banks, NBFCs and financial services: secure fintech, lending and digital banking platforms, cyber security and IT infrastructure.'],
            ],
        ],
    ];

    public function up(): void
    {
        foreach (self::CHANGES as $table => $pages) {
            foreach ($pages as $slug => $columns) {
                foreach ($columns as $column => [$from, $to]) {
                    $this->replace($table, $slug, $column, $from, $to);
                }
            }
        }

        Setting::flushSiteCache();
    }

    public function down(): void
    {
        foreach (self::CHANGES as $table => $pages) {
            foreach ($pages as $slug => $columns) {
                foreach ($columns as $column => [$from, $to]) {
                    $this->replace($table, $slug, $column, $to, $from);
                }
            }
        }

        Setting::flushSiteCache();
    }

    private function replace(string $table, string $slug, string $column, ?string $from, ?string $to): void
    {
        $row = DB::table($table)->where('slug', $slug)->first();

        if ($row && (string) $row->{$column} === (string) $from) {
            DB::table($table)->where('id', $row->id)->update([$column => $to, 'updated_at' => now()]);
        }
    }
};
