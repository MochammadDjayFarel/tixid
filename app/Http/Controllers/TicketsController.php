<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\Promo;
use App\Models\Tickets;
use App\Models\Schedule;
use App\Models\TicketPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Ticket;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Concerns\ToArray;

use function Symfony\Component\Clock\now;

class TicketsController extends Controller
{

    public function showSeats($scheduleid, $hourid)
    {
        $schedule = Schedule::with('cinema')->findOrFail($scheduleid);
        $hour = $schedule->hours[$hourid] ?? null;
        $seats = Tickets::whereHas('ticketpayment', function($q){
            $q->whereDate('paid_date', now()->format('Y-m-d'));
        })->whereTime('hour', $hour)->pluck('rows_of_seates');
        $seatsFormat = array_merge(...$seats);
        // dd($seatsFormat);
        return view('schedule.show-seats', compact('schedule', 'hour', 'seatsFormat'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ticketActive = Tickets::whereHas('ticketPayment', function($q){
            $q->whereDate('booked_date', now()->format('Y-m-d'))->where('paid_date', '<>', NULL);
        })->get();
        $ticketNonActive = Tickets::whereHas('ticketPayment', function($q){
            $q->whereDate('booked_date', '<', now()->format('Y-m-d'))->where('paid_date', '<>', NULL);
        })->get();
        return view('ticket.index', compact('ticketActive', 'ticketNonActive',));
    }

    public function chartData()
    {
        $month = now()->format('m');
        $tickets = Tickets::whereHas('ticketPayment', function($q) use($month) {
            $q->whereMonth('booked_date', $month)->where('paid_date', "<>", null);
        })->get()->groupBy(function ($ticket){
            return \Carbon\Carbon::parse($ticket['ticketpayment']['booked_date'])->format('Y-m-d');
        })->toArray();
        $Labels = array_keys($tickets);
        $data = [];
    foreach ($tickets as $ticket){
        array_push($data, count($ticket));
    }
    return response()->json([
        'labels' => $Labels,
        'data' => $data
    ]);
        // dd($ticket);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => "required",
            'schedule_id' => "required",
            'rows_of_seates' => "required",
            'quantity' => "required",
            'total_price' => "required",
            'hour' => "required",
        ]);

        $createData = Tickets::create([
            'user_id' => $request->user_id,
            'schedules_id' => $request->schedule_id,
            'rows_of_seates' => $request->rows_of_seates,
            'quantity' => $request->quantity,
            'total_price' => $request->total_price,
            'actived' => 1,
            'service_fee' => 4000 * $request->quantity,
            'hour' => $request->hour,
        ]);

        return response()->json([
            'message' => 'Berhasil membuat data tiket',
            'data' => $createData
        ]);
    }

    public function ticketOrder($ticketId)
    {
        $ticket = Tickets::where('id', $ticketId)->with(['schedule.cinema', 'schedule.movie'])->first()->toArray();
        $promos = Promo::where('actived', 1)->get();
        // dd($ticket);
        return view('schedule.order', compact('ticket','promos'));
    }

    public function createBarcode(Request $request, $ticketId)
    {
        $barcodeKode = 'TICKET' . $ticketId . rand(1,10);
        $qrImage = QrCode::format('svg')->size(100)->margin(2)->generate($barcodeKode);
        $fillName = $barcodeKode. '.svg';
        $path = 'barcode/' . $fillName;
        Storage::disk('public')->put($path, $qrImage);

        $createData = TicketPayment::create([
            'ticket_id' => $ticketId,
            'barcode' => $path,
            'states' => 'process',
            'booked_date' => now()
        ]);

        if($request->promo_id != NULL){
            $ticket = Tickets::find($ticketId);
            $promo = Promo::find($request->promo_id);
            if($promo && $promo['type'] == 'percent'){
                $totalPrice = $ticket['total_price'] - ($ticket['total_price'] * $promo['discount'] / 100);
            }else{
                $totalPrice = $ticket['total_price'] - $promo['discount'];
            }
            $ticket->update(['promo_id' => $request->promo_id, 'total_price' => $totalPrice]);
        }
        return response()->json(['message' => 'Berhasil membuat barcode pembayaran', 'data' => $createData]);
    }

    public function paymentPage($ticketId)
    {
        $ticket = Tickets::where('id', $ticketId)->with(['promo', 'ticketPayment'])->first();
        return view('schedule.payment', compact('ticket'));
    }

    public function proofPayment($ticketId)
    {
        $updateData = TicketPayment::where('ticket_id', $ticketId)->update([
            'paid_date' => now()
        ]);

        return redirect()->route('tickets.show', $ticketId)->with('success', 'Pembayaran berhasil dikonfirmasi.');
    }

    /**
     * Display the specified resource.
     */
    public function show($ticketId)
    {
        $ticket = Tickets::where('id', $ticketId)->with(['schedule', 'schedule.Cinema', 'schedule.movie', 'ticketPayment'])->first();
        return view('schedule.ticket-recelpt', compact('ticket'));
    }

    public function exportPdf($ticketId)
    {
        $ticket = Tickets::where('id', $ticketId)->with(['schedule', 'schedule.Cinema', 'schedule.movie', 'ticketPayment'])->first()->toArray();
        view()->share('ticket', $ticket);
        $pdf = Pdf::loadView('schedule.pdf', $ticket);
        $fillName = 'TICKET' . $ticket['id'] . '.pdf';
        return $pdf->download($fillName);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tickets $tickets)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tickets $tickets)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tickets $tickets)
    {
        //
    }
}
