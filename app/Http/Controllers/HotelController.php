<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class HotelController extends Controller
{
    private function currentCustomer(Request $request): ?Customer { return $request->session()->get('customer_id') ? Customer::find($request->session()->get('customer_id')) : null; }
    private function isAvailable(Room $room, string $checkIn, string $checkOut): bool
    {
        return $room->status === 'Available' && !Booking::where('room_id', $room->id)->where('status', '!=', 'Cancelled')->where('check_in', '<', $checkOut)->where('check_out', '>', $checkIn)->exists();
    }
    public function home(Request $request) { return view('home', ['rooms' => Room::where('status','Available')->take(3)->get(), 'customer' => $this->currentCustomer($request)]); }
    public function rooms(Request $request)
    {
        $query = Room::query(); $checkIn = $request->query('check_in'); $checkOut = $request->query('check_out'); $guests = max(1,(int)$request->query('guests',2));
        $query->where('capacity','>=',$guests);
        if ($request->filled('type') && $request->type !== 'all') $query->where('type',$request->type);
        $rooms = $query->get()->filter(fn($room) => $checkIn && $checkOut && $checkOut > $checkIn ? $this->isAvailable($room,$checkIn,$checkOut) : $room->status === 'Available')->values();
        return view('rooms', ['rooms'=>$rooms,'customer'=>$this->currentCustomer($request),'checkIn'=>$checkIn,'checkOut'=>$checkOut,'guests'=>$guests,'type'=>$request->query('type','all'),'types'=>Room::select('type')->distinct()->pluck('type')]);
    }
    public function createBooking(Request $request, Room $room)
    {
        $checkIn=$request->query('check_in',today()->addDay()->toDateString()); $checkOut=$request->query('check_out',today()->addDays(2)->toDateString());
        abort_unless($this->isAvailable($room,$checkIn,$checkOut), 409, 'This room is not available for those dates.');
        return view('booking', ['room'=>$room,'customer'=>$this->currentCustomer($request),'checkIn'=>$checkIn,'checkOut'=>$checkOut,'guests'=>min((int)$request->query('guests',2),$room->capacity)]);
    }
    public function storeBooking(Request $request)
    {
        $data=$request->validate(['room_id'=>['required','exists:rooms,id'],'name'=>['required','string','max:120'],'email'=>['required','email','max:190'],'phone'=>['required','string','max:40'],'check_in'=>['required','date','after_or_equal:today'],'check_out'=>['required','date','after:check_in'],'guests'=>['required','integer','min:1','max:10'],'payment_method'=>['required',Rule::in(['FPX / Online Banking','Credit / Debit Card','E-Wallet'])]]);
        $room=Room::findOrFail($data['room_id']);
        if ($data['guests']>$room->capacity) return back()->withInput()->withErrors(['guests'=>'This room cannot accommodate that number of guests.']);
        if (!$this->isAvailable($room,$data['check_in'],$data['check_out'])) return back()->withInput()->withErrors(['room'=>'This room is no longer available for those dates.']);
        $booking=DB::transaction(function() use ($data,$room,$request) {
            $customer=Customer::updateOrCreate(['email'=>mb_strtolower($data['email'])],['name'=>$data['name'],'phone'=>$data['phone']]);
            $nights=max(1,(int)now()->parse($data['check_in'])->diffInDays(now()->parse($data['check_out'])));
            $booking=Booking::create(['customer_id'=>$customer->id,'room_id'=>$room->id,'name'=>$data['name'],'email'=>$customer->email,'phone'=>$data['phone'],'room_number'=>$room->number,'room_type'=>$room->type,'check_in'=>$data['check_in'],'check_out'=>$data['check_out'],'nights'=>$nights,'guests'=>$data['guests'],'total'=>$nights*$room->price,'payment_method'=>$data['payment_method'],'status'=>'Confirmed']);
            $request->session()->put('customer_id',$customer->id); return $booking;
        });
        return redirect()->route('bookings.mine')->with('success','Booking confirmed! Your reservation has been saved.');
    }
    public function myBookings(Request $request) { $customer=$this->currentCustomer($request); return view('my-bookings',['customer'=>$customer,'bookings'=>$customer?Booking::where('email',$customer->email)->latest()->get():collect()]); }
    public function cancelBooking(Request $request, Booking $booking) { abort_unless($this->currentCustomer($request)?->email === $booking->email,403); if($booking->status!=='Cancelled'){$booking->update(['status'=>'Cancelled']);} return back()->with('success','Booking cancelled. Room dates have been released.'); }
    public function login(Request $request) { $data=$request->validate(['name'=>'required|string|max:120','email'=>'required|email|max:190']); $customer=Customer::updateOrCreate(['email'=>mb_strtolower($data['email'])],['name'=>$data['name']]); $request->session()->put('customer_id',$customer->id); return back()->with('success','Welcome, '.$customer->name.'!'); }
    public function logout(Request $request) { $request->session()->forget('customer_id'); return back()->with('success','Logged out.'); }
    public function admin(Request $request, ?string $section='dashboard')
    {
        $bookings=Booking::latest()->get(); $rooms=Room::all(); $customers=Customer::all();
        return view('admin',['section'=>$section,'customer'=>$this->currentCustomer($request),'bookings'=>$bookings,'rooms'=>$rooms,'customers'=>$customers,'revenue'=>$bookings->where('status','Confirmed')->sum('total')]);
    }
    public function saveRoom(Request $request)
    {
        $id=$request->input('id'); $data=$request->validate(['id'=>'nullable|integer|exists:rooms,id','number'=>['required','string','max:20',Rule::unique('rooms','number')->ignore($id)],'type'=>'required|string|max:100','capacity'=>'required|integer|min:1|max:10','price'=>'required|numeric|min:1','description'=>'nullable|string|max:1000','status'=>['required',Rule::in(['Available','Occupied','Cleaning','Maintenance'])]]);
        $room=isset($data['id'])?Room::findOrFail($data['id']):new Room(); $room->fill($data)->save(); return back()->with('success','Room information saved.');
    }
    public function deleteRoom(Room $room) { if(Booking::where('room_id',$room->id)->where('status','!=','Cancelled')->exists())return back()->with('error','Cannot delete a room with active bookings.'); $room->delete(); return back()->with('success','Room deleted.'); }
    public function roomStatus(Request $request, Room $room) { $data=$request->validate(['status'=>['required',Rule::in(['Available','Occupied','Cleaning','Maintenance'])]]); $room->update($data); return back()->with('success','Room status updated.'); }
    public function bookingStatus(Request $request, Booking $booking) { $data=$request->validate(['status'=>['required',Rule::in(['Confirmed','Pending','Cancelled'])]]); $booking->update($data); return back()->with('success','Booking status updated.'); }
    public function export() { return response()->streamDownload(function(){ $out=fopen('php://output','w'); fputcsv($out,['Booking ID','Customer','Email','Room','Check-in','Check-out','Total RM','Payment','Status']); Booking::orderBy('id')->each(fn($b)=>fputcsv($out,[$b->id,$b->name,$b->email,$b->room_type.' '.$b->room_number,$b->check_in,$b->check_out,$b->total,$b->payment_method,$b->status])); fclose($out); },'stayease-booking-report.csv',['Content-Type'=>'text/csv']); }
}
