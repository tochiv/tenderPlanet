<?php

namespace App\Http\Controllers\Tender;

use App\Http\Controllers\Controller;
use App\Models\CompanyProduct;
use App\Models\Dealer;
use App\Models\Setting;
use App\Models\Source;
use App\Models\Tender;
use App\Models\TenderProduct;
use App\Services\Tender\TenderFilterService;
use App\Services\Tender\TenderShowService;
use App\Services\Tender\TenderUpdateSelectionsService;
use Illuminate\Http\Request;

class TenderController extends Controller
{
    protected TenderUpdateSelectionsService $selectionsService;

    protected TenderFilterService $filterService;

    protected TenderShowService $showService;

    public function __construct
    (
        TenderUpdateSelectionsService $selectionsService,
        TenderFilterService           $filterService,
        TenderShowService             $showService
    )
    {
        $this->selectionsService = $selectionsService;
        $this->filterService = $filterService;
        $this->showService = $showService;
    }

    public function index()
    {
        return view('tenders.main', [
            'tenders' => Tender::with('status', 'source')
                ->with('clients', function ($query) {
                    $query->orderBy('main_client', 'DESC');
                })
                ->orderBy('id', 'desc')
                ->paginate()
        ]);
    }

    public function create()
    {
        $dealers = Dealer::get();

        $sources = Source::get();

        return view('tenders.create', [
            'dealers' => $dealers,
            'sources' => $sources
        ]);
    }

    public function show(string $number)
    {
        $tenderId = Tender::where('number', '=', $number)
            ->first();
        
        $tenders = Tender::with('status', 'state', 'closedProducts')
            ->limit(20)
            ->get();

        return view('tenders.show', [
            'tender' => $this->showService->getTender($number, $tenderId->id),
            'tenders' => $tenders
        ]);
    }

    public function store(Request $request)
    {
        if ($request->has('tenders')) {
            $tenders = trim($request->input('tenders'));
            $tenderList = preg_split('/\r\n|\r|\n/', $tenders);

            foreach ($tenderList as $tender) {
                $checkTender = Tender::where('number', $tender)->first();

                if (!is_null($checkTender)) {
                    continue;
                }

                $dealerFlag = $request->checkedDealer ? 1 : 0;

                Tender::create([
                    'number' => $tender,
                    'dealer_id' => $request->input('dealer', null),
                    'dealer_flag' => $dealerFlag,
                    'status_id' => 2,
                    'source_id' => $request->input('source'),
                    'state_id' => 1,
                    'portal_status' => 'В работе',
                    'short_number' => (mb_strlen($tender) < 15) ? 1 : 0
                ]);
            }
        }

        return redirect('tenders');
    }

    public function filter(Request $request, string $number)
    {
        if (($request->related == 1 && $request->unrelated == 1) ||
            (!$request->related && !$request->unrelated)) {
            return redirect()->route('tender.show', $number);
        }

        $tenders = Tender::with('status', 'state')
            ->get();

        return view('tenders.show', [
            'tender' => $this->filterService->filter($request, $number),
            'tenders' => $tenders,
            'related' => $request->related,
            'unrelated' => $request->unrelated
        ]);
    }
}
