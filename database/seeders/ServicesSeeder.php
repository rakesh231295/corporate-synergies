<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServicesSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['title' => 'Corporate Law & ROC Compliance',       'short_description' => 'Compliance and advisory support for company law, ROC filings, governance, and regulatory obligations.',         'image' => 'img/corporate-law-and-roc-due-diligence_.png', 'sort_order' => 1],
            ['title' => 'Startup Implementation Services',      'short_description' => 'Structured support for startup setup, compliance readiness, financial systems, and growth planning.',          'image' => 'img/start-up-cfo-services.png',               'sort_order' => 2],
            ['title' => 'Merchant Banking',                     'short_description' => 'Advisory support for financial transactions, capital planning, documentation, and strategic execution.',       'image' => 'img/MerchantBanking.jpeg',                    'sort_order' => 3],
            ['title' => 'Accounting Services',                  'short_description' => 'Reliable accounting, reporting, and bookkeeping support for better financial clarity and control.',            'image' => 'img/accounting_.png',                         'sort_order' => 4],
            ['title' => 'Insurance Advisory',                   'short_description' => 'Practical advisory support to assess insurance needs and align coverage with business risk.',                  'image' => 'img/insurance_.png',                          'sort_order' => 5],
            ['title' => 'Audit Services',                       'short_description' => 'Audit support focused on accuracy, transparency, controls, and statutory compliance requirements.',           'image' => 'img/audit.png',                               'sort_order' => 6],
            ['title' => 'Business Process & Internal Control',  'short_description' => 'Process reviews and internal control frameworks to improve efficiency, reliability, and accountability.',     'image' => 'img/Accounting-2048x1024.png',                'sort_order' => 7],
            ['title' => 'IT & Digitalization',                  'short_description' => 'Digital transformation support for business processes, systems, reporting, and operational workflows.',       'image' => 'img/accounting_.png',                         'sort_order' => 8],
            ['title' => 'ESG Advisory',                         'short_description' => 'Guidance on environmental, social, and governance practices for responsible business growth.',                'image' => 'img/ESG-Advisory.jpeg',                       'sort_order' => 9],
            ['title' => 'Internal Audit',                       'short_description' => 'Independent review of internal systems, controls, and risk areas to strengthen business operations.',         'image' => 'img/audit.png',                               'sort_order' => 10],
            ['title' => 'Risk Management',                      'short_description' => 'Risk identification, assessment, and mitigation support to protect business value and continuity.',           'image' => 'img/about-approach.png',                      'sort_order' => 11],
            ['title' => 'Corporate Governance',                 'short_description' => 'Governance advisory to strengthen board practices, compliance culture, and responsible decision-making.',     'image' => 'img/corporate-law-and-roc-due-diligence_.png','sort_order' => 12],
            ['title' => 'Other Compliance Services',            'short_description' => 'Ongoing compliance support across business, tax, regulatory, and operational requirements.',                  'image' => 'img/income-tax-services_.png',                'sort_order' => 13],
            ['title' => 'Business Valuation',                   'short_description' => 'Valuation support for investments, transactions, restructuring, reporting, and strategic decisions.',         'image' => 'img/business-valuation_.png',                 'sort_order' => 14],
            ['title' => 'GST Services',                         'short_description' => 'GST registration, filing, advisory, reconciliation, and compliance support for businesses.',                  'image' => 'img/GST-services_.png',                       'sort_order' => 15],
            ['title' => 'Income Tax Services',                  'short_description' => 'Income tax advisory, filing, planning, representation, and compliance management services.',                  'image' => 'img/income-tax-services_.png',                'sort_order' => 16],
            ['title' => 'Personal Income Tax Services',         'short_description' => 'Tax filing and planning support for individuals, professionals, and personal financial matters.',             'image' => 'img/income-tax-services_.png',                'sort_order' => 17],
            ['title' => 'Corporate Income Tax Services',        'short_description' => 'Corporate tax compliance, planning, documentation, assessments, and advisory support.',                      'image' => 'img/income-tax-services_.png',                'sort_order' => 18],
            ['title' => 'RBI / FEMA / Exchange Control Services','short_description' => 'Advisory and compliance support for foreign exchange, FEMA, RBI, and cross-border regulations.',           'image' => 'img/ExchangeControlServices.jpeg',            'sort_order' => 19],
            ['title' => 'M&A / Corporate Structuring',          'short_description' => 'Transaction, merger, acquisition, and corporate structuring support for strategic growth.',                  'image' => 'img/CorporateStructuring.jpeg',               'sort_order' => 20],
        ];

        foreach ($services as $data) {
            Service::updateOrCreate(['title' => $data['title']], array_merge($data, [
                'is_active'    => true,
                'show_on_home' => true,
            ]));
        }
    }
}
