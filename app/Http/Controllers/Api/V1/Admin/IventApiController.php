<?php
namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyIventRequest;
use App\Http\Resources\Admin\ExpenseCategoryResource;
use App\Traits\NotimeTrait;
use App\Ivent;
use App\User;
use Gate;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class iventApiController extends Controller
{

    use  NotimeTrait;


    public function index()
    {
        abort_if(Gate::denies('episode_access') , Response::HTTP_FORBIDDEN, '403 Forbidden');

        $ivents = Ivent::latest()->get();

        return response(['msg'=>'all data','events'=>$ivents]);

       
    }

    public function eventmaster()
    {
        abort_if(Gate::denies('episode_access') , Response::HTTP_FORBIDDEN, '403 Forbidden');

        $ivents = Ivent::latest()->get();

         return response(['msg'=>'only for admin event data','events'=>$ivents]);

       
    }
// code for check image is base 64 use in now
    public  function is_base64($str){
        if($str === base64_encode(base64_decode($str))){
            return true;
        }
        return false;
    }



    function fetchcity(Request $request)
    {
        // code for prouct name
      if($request->get('term'))
                $search = $request->search;

            if($request->get('search')){
                $search = $request->get('search');



                $employees = DB::table('ivents')->select('ev_city')->where('ev_city', 'like', '%' .$search . '%')->groupBy('ev_city')->limit(5)->orderby('ev_city','asc')->get();

                $response = array();
                foreach($employees as $employee){
                

                    $response[] = array("value"=>'8',"label"=>$employee->ev_city);
                }

               return response(['fetch city name'=>$response]);
            }
        }

    public function create()
    {
        abort_if(Gate::denies('episode_create') , Response::HTTP_FORBIDDEN, '403 Forbidden');
    
    }

    public function allpend(Request $request)
 {

  
   
     return  new ExpenseCategoryResource(Ivent::all()->where('ev_status', '=', 'UNFINISHED'));



   }

    public function pendevent(Request $request)
    {

        $gol = $request->nivent;

        // $userId = Auth::user()->id;
        $ivent = Ivent::where('id', $gol)->where('ev_status', '=', 'UNFINISHED')
            ->first();
        if ($ivent)
        {

            if ($ivent->ev_step == 1)
            {

                $ivent = $ivent->id;

                 return response(['step' =>2, 'Event'=>$ivent]);
           

            }
            elseif ($ivent->ev_step == 2)
            {

                $ivent = $ivent->id;
                return response(['step' =>3, 'Event'=>$ivent]);
           
                
            }

        }
        else
        {
            return response(['msg' => 'No Pending Ad Found', 'event' => $ivent]);
        }

    }

    public function createStep1(Request $request)
    {

        if (isset($request->ivent))
        {
            $asd = $request->get('ivent');
            $ivent = Ivent::where('id', $asd)->first();
        


             return response(['data' =>$ivent, 'msg'=>'You back from Step2']);
        }
        else
        {

         

           return response(['data' =>'', 'msg'=>'Show Fields']);

        }

    }

    public function postCreateStep1(Request $request)
    {

        $validatedData = $request->validate([

        'ev_step' => 'required', 'ev_status' => 'required'

        ]);

        if (!isset($request->ivent))

        {

      
                            $ivent = Ivent::create($request->all());

                   $ivent = $ivent->id;
                  //  $data= $request->all();

                
                 return response(['id' =>$ivent, 'msg'=>'Data added go for step 2']);
                   //    return (new ExpenseCategoryResource($ivent))
           // ->response()
           // ->setStatusCode(Response::HTTP_CREATED);
                }

          
        else
        {
            $ivent = Ivent::where('id', $request['ivent'])->first();
            $ivent->update($request->all());

            $ivent = $request['ivent'];
            return response(['id' =>$ivent, 'msg'=>'Data added go for step 2']);

        /*    return (new ExpenseCategoryResource($ivent))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED); */
        }



    }
  

    public function createStep2(Ivent $ivent)
    {

   
    return response(['id' =>$ivent, 'msg'=>'Data Updated go for step 2']);

       
    }

    public function postCreateStep2(Request $request, Ivent $ivent)
    {


        $validatedData = $request->validate(['ev_by' => 'required', 'ev_step' => 'required', 'ev_status' => 'required']);
        $uid= auth()->user()->id;

                    //$files = $request->file('ev_pic');
                    $str = $request->input('ev_pic');
                    if($this->is_base64($str))
                    {
                        

       $destinationPath = 'public/image/uvaevent/';
      
 
 $imageName = $uid."event-".time() . '.'.'jpg';
 $file =  $destinationPath.$imageName;
file_put_contents($file,base64_decode($str));


$validatedData['ev_pic'] = $imageName;
                      

                          $ivent = Ivent::where('id', $request['ivent_id'])->first();
                           
        $ivent->update($validatedData);
                
                   }
                    else
                    {


                          $ivent = Ivent::where('id', $request['ivent_id'])->first();

        $ivent->update($validatedData);
                        
                    }


       //  $ivent =$request['ivent_id'];
                      return (new ExpenseCategoryResource($ivent))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);

                  //   return response(['id' =>$ivent, 'msg'=>'Data posted go for step 3']);
        

    }

    public function createStep3(Ivent $ivent)
    {

       return response(['id' =>$ivent, 'msg'=>'create step 3 Review data']);  

       
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $ip = request()->ip();

        $ads = Ivent::where('id', $request['nid'])->update(['ev_status' => $request['ev_status'], 'ip' => $ip, 'ev_step' => $request['ev_step']]);

        $ivent = Ivent::find($request['nid']);
     
                  $uid=$ivent['created_by_id'];
              $fdata = $ivent['ev_title'];
              $a_admin=1;
              $mf='store';
          $mc='Event';
               
                  $this->notidata($uid,$fdata,$a_admin,$mf,$mc);

                  
        return response(['msg'=>'Event Created  Successfully and Under Review']);  
       
    }

    public function edit(Request $request, Ivent $ivent)
    {
    	// Not in use
        //abort_if(Gate::denies('episode_edit') , Response::HTTP_FORBIDDEN, '403 Forbidden');


      return view('admin.events.edit', compact('ivent'));
    }

      public function verifymaster(Ivent $ivent)
    {
    	// code for admin event master
       

return response(['For Admin event verify' =>$ivent]);  
     
    }

    public function evup(Request $request, Ivent $ivent)
    {
        
  return 'not allowed';

       
    }

    public function update(Request $request, Ivent $ivent)
    {
        
    
    
    }

    public function show(Ivent $ivent)
    {
        abort_if(Gate::denies('episode_show') , Response::HTTP_FORBIDDEN, '403 Forbidden');

    

        return view('admin.ivents.show', compact('ivent'));
    }

     public function closeevent(Request $request)
    {

   
       $ads = Ivent::where('id',$request->nivent)->update(['ev_status' => 'CLOSED']);

        return back();
    }


    public function destroy(Ivent $ivent)
    {
        abort_if(Gate::denies('episode_delete') , Response::HTTP_FORBIDDEN, '403 Forbidden');

        $ivent->delete();

        return back();
    }

    public function massDestroy(MassDestroyiventRequest $request)
    {
        Ivent::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}