<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServicesSeeder extends Seeder
{
    public function run(): void
    {
       $items = [

    [
        'title' => 'Hospitality Investment Services',
        'slug' => 'hospitality-investment-services',
        'image' => 'assets/images/service/hospitality-investment.jpg',
        'summary' => 'We deploy strategic capital into hotels and resorts, focusing on high-quality assets with strong long-term growth potential.',
        'description' => '<p>Hursley Hospitality LLP invests in carefully selected hospitality assets including hotels, resorts, and leisure developments across key global markets. Our investment approach is guided by disciplined capital allocation, rigorous asset evaluation, and long-term value creation.</p>
                        <p>We partner with developers and operators to identify opportunities where strong fundamentals and market positioning support sustainable growth. Each investment is structured to balance risk and return while maintaining operational flexibility.</p>
                        <p>Our focus is on building resilient hospitality portfolios that perform consistently across market cycles.</p>',
        'is_active' => true,
        'sort_order' => 1,
    ],

    [
        'title' => 'Project Financing Solutions',
        'slug' => 'project-financing-solutions',
        'image' => 'assets/images/service/project-financing.jpg',
        'summary' => 'We provide structured financing for hotel and resort developments, from new builds to asset repositioning projects.',
        'description' => '<p>We offer tailored financing solutions that support the development, expansion, and refurbishment of hospitality assets. Our funding structures are designed to align with project timelines, capital requirements, and operational goals.</p>
                        <p>Working closely with project stakeholders, we ensure that financing arrangements are efficient, transparent, and responsive to evolving project needs.</p>
                        <p>Our approach ensures projects are well-capitalized and positioned for successful delivery and long-term performance.</p>',
        'is_active' => true,
        'sort_order' => 2,
    ],

    [
        'title' => 'Asset & Portfolio Management',
        'slug' => 'asset-portfolio-management',
        'image' => 'assets/images/service/asset-management.jpg',
        'summary' => 'We manage hospitality assets to enhance operational performance and maximize long-term investment value.',
        'description' => '<p>Our asset management services focus on improving the financial and operational performance of hospitality investments. We monitor asset performance, support operational efficiency, and implement strategies that enhance long-term value.</p>
                        <p>Through disciplined portfolio management, we ensure assets remain competitive, profitable, and aligned with investor expectations.</p>
                        <p>This approach supports sustainable growth and strengthens the overall resilience of the investment portfolio.</p>',
        'is_active' => true,
        'sort_order' => 3,
    ],

    [
        'title' => 'Deal Structuring & Advisory',
        'slug' => 'deal-structuring-advisory',
        'image' => 'assets/images/service/deal-structuring.jpg',
        'summary' => 'We structure investment deals including joint ventures, acquisitions, and capital partnerships within the hospitality sector.',
        'description' => '<p>We provide expert advisory services in structuring hospitality investments, including joint ventures, acquisitions, and special purpose vehicles. Our focus is on creating efficient and scalable deal frameworks.</p>
                        <p>We work closely with investors and partners to ensure each structure aligns with financial objectives, regulatory requirements, and market conditions.</p>
                        <p>Our structured approach supports clarity, transparency, and long-term investment success.</p>',
        'is_active' => true,
        'sort_order' => 4,
    ],

    [
        'title' => 'Development Partnership Services',
        'slug' => 'development-partnership-services',
        'image' => 'assets/images/service/development-partnership.jpg',
        'summary' => 'We collaborate with developers and operators to deliver hospitality projects from concept to completion.',
        'description' => '<p>We partner with developers and hospitality operators to bring projects to life, providing both capital support and strategic guidance throughout the development lifecycle.</p>
                        <p>From feasibility analysis to execution, we ensure projects are aligned with market demand, operational requirements, and investment objectives.</p>
                        <p>Our partnership model ensures efficient delivery and long-term viability of hospitality developments.</p>',
        'is_active' => true,
        'sort_order' => 5,
    ],

    [
        'title' => 'Strategic Investment Advisory',
        'slug' => 'strategic-investment-advisory',
        'image' => 'assets/images/service/investment-advisory.jpg',
        'summary' => 'We advise investors on hospitality opportunities through market insights, risk evaluation, and strategic planning.',
        'description' => '<p>We provide strategic advisory services to investors seeking opportunities in the hospitality sector. Our expertise covers market analysis, opportunity evaluation, and risk assessment.</p>
                        <p>We help clients navigate complex investment environments by offering clear, data-driven insights and practical guidance.</p>
                        <p>This ensures informed decision-making and supports sustainable portfolio growth.</p>',
        'is_active' => true,
        'sort_order' => 6,
    ],

];

        foreach ($items as $data) {
            Service::updateOrCreate(
                ['slug' => $data['slug']], // unique key
                $data
            );
        }
    }
}
