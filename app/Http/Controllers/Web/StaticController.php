<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class StaticController extends Controller
{
    public function services()          { return view('web.services'); }
    public function auditServices()     { return view('web.service-pages.audit-services'); }
    public function accountingServices(){ return view('web.service-pages.accounting-services'); }
    public function corporateLaw()      { return view('web.service-pages.corporate-law'); }
    public function startupServices()   { return view('web.service-pages.startup-implementation-services'); }
    public function merchantBanking()   { return view('web.service-pages.merchant-banking'); }
    public function insuranceAdvisory() { return view('web.service-pages.insurance-advisory'); }
    public function businessProcess()   { return view('web.service-pages.business-process-internal-control'); }
    public function itDigitalization()  { return view('web.service-pages.it-digitalization'); }
    public function esgAdvisory()       { return view('web.service-pages.esg-advisory'); }
    public function internalAudit()     { return view('web.service-pages.internal-audit'); }
    public function riskManagement()    { return view('web.service-pages.risk-management'); }
    public function corporateGovernance(){ return view('web.service-pages.corporate-governance'); }
    public function otherCompliance()   { return view('web.service-pages.other-compliance-services'); }
    public function businessValuation() { return view('web.service-pages.business-valuation'); }
    public function gstServices()       { return view('web.service-pages.gst-services'); }
    public function incomeTax()         { return view('web.service-pages.income-tax-services'); }
    public function personalTax()       { return view('web.service-pages.personal-income-tax-services'); }
    public function corporateTax()      { return view('web.service-pages.corporate-income-tax-services'); }
    public function rbiExchange()       { return view('web.service-pages.rbi-exchange-control-services'); }
    public function maStructuring()     { return view('web.service-pages.ma-corporate-structuring'); }
    public function blogDetail()        { return view('web.blog-detail'); }
}
