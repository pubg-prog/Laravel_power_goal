<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyfollowRequest;
use App\Traits\WebmeTrait;
use App\Follow;
use App\User;
use App\Userfollow;
use Gate;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class followController extends Controller
{

   use  WebmeTrait;

    public function index()
    {
        abort_if(Gate::denies('like_access') , Response::HTTP_FORBIDDEN, '403 Forbidden');

       

        $follows = Follow::latest()->limit(1000)->get();

        return view('admin.follows.index', compact('follows'));
    }

    public function followmaster()
    {
        abort_if(Gate::denies('masterfollow_access') , Response::HTTP_FORBIDDEN, '403 Forbidden');

        $follows = Follow::latest()->get();

        return view('admin.follows.master', compact('follows'));
    }

   public function applyfollow()
    {
        abort_if(Gate::denies('like_access') , Response::HTTP_FORBIDDEN, '403 Forbidden');

        $follows = Follow::withoutGlobalScope('created_by_id')->where('so_status','Approve')->latest()->get();

        return view('admin.applyfollows.index', compact('follows'));
    }


 public function likeme(Request $request){

    $userId = Auth()->user()->id;



    $a_like = Userfollow::withTrashed()->where('user_id',$userId)->where('follow_id', '=', $request->follow)->first();

    if (is_null($a_like)) {
        $interest = Userfollow::create(['user_id' => $userId,'follow_id' => $request->follow]);
        Follow::withoutGlobalScope('created_by_id')->where('id', '=', $request->follow)->increment('so_like');
        $output = '1';
        echo $output;
    } else {
        if (is_null($a_like->deleted_at)) {
            $a_like->delete();
            Follow::withoutGlobalScope('created_by_id')->where('id', '=', $request->follow)->decrement('so_like');
            $output = '2';
            echo $output;
        } else {
            $a_like->restore();
           Follow::withoutGlobalScope('created_by_id')->where('id', '=', $request->follow)->increment('so_like');
            $output = '1';
            echo $output;
        }
    }

}


   public function tagfollow($tag)
    {
        $follows=Follow::withoutGlobalScope('created_by_id')->withAnyTag($tag)->orderBy('created_at', 'DESC')->paginate(5);


      
    return view('admin.applyfollows.index', compact('follows'));
       
    }


    function fetchcity(Request $request)
    {
     /*
        // code for prouct name
      if($request->get('term'))
                $search = $request->search;

            if($request->get('search')){
                $search = $request->get('search');



                $employees = DB::table('follows')->select('ev_city')->where('ev_city', 'like', '%' .$search . '%')->groupBy('ev_city')->limit(5)->orderby('ev_city','asc')->get();

                $response = array();
                foreach($employees as $employee){
                

                    $response[] = array("value"=>'8',"label"=>$employee->ev_city);
                }

                echo json_encode($response);
                exit;
            }  */
        }

    public function create()
    {
        abort_if(Gate::denies('like_create') , Response::HTTP_FORBIDDEN, '403 Forbidden');
    
    }

    public function pendfollow(Request $request)
    {

        $gol = $request->nfollow;
     

        
        $follow = Follow::where('id', $gol)->where('so_status', '=', 'UNFINISHED')
            ->first();

        if ($follow)
        {

            if ($follow->so_step == 1)
            {

                $follow = $follow->id;
                return redirect()
                    ->route('admin.follows.create-step2', $follow);

            }
            elseif ($follow->so_step == 2)
            {

                $follow = $follow->id;
                return redirect()
                    ->route('admin.follows.create-step3', $follow);
            }

        }
        else
        {
            return response(['msg' => 'No Pending Ad Found', 'ad' => $follow]);
        }

    }

    public function createStep1(Request $request)
    {

        if (isset($request->follow))
        {
            $asd = $request->get('follow');
            $follow = Follow::where('id', $asd)->first();
        


            return view('admin.follows.create-step1', compact('follow'));
        }
        else
        {

         

            return view('admin.follows.create-step1');

        }

    }

    public function postCreateStep1(Request $request)
    {

        $validatedData = $request->validate([

        'so_step' => 'required', 'so_status' => 'required'

        ]);

        if (!isset($request->follow))

        {

      
                        

        $tags = explode(",", $request->tags);


        $follow = Follow::create($request->except(['follow']));
        $follow->tag($tags);

                    $follow = $follow->id;
                    return redirect()
                        ->route('admin.follows.create-step2', $follow);

                }

          
        else
        {
            $follow = Follow::where('id', $request['follow'])->first();
             $tags = explode(",", $request->tags);
            $follow->update($request->all());
            $follow->retag($tags);
           


            $follow = $request['follow'];
        }

        return redirect()->route('admin.follows.create-step2', $follow);

    }

    public function createStep2(Follow $follow)
    {

   

        return view('admin.follows.create-step2', compact('follow'));
    }

    public function postCreateStep2(Request $request, Follow $follow)
    {


       $validatedData = $request->validate([ 'so_imga' => 'mimes:jpeg,png,jpg,gif,mp4,svg|max:2048', 'so_imgb' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048','so_imgc' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048','so_imgd' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048','so_imge' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048', 'so_step' => 'required', 'so_status' => 'required']);

   
        $uid= auth()->user()->id;

                    $files1 = $request->file('so_imga');
                    $files2 = $request->file('so_imgb');
                    $files3 = $request->file('so_imgc');
                    $files4 = $request->file('so_imgd');
                    $files5 = $request->file('so_imge');
                    $destinationPath = 'public/image/uvafollow';
                   
                    if (isset($files1))
                    {
                       $fileName1 = $uid."-a-follow-" . time() . '.' . $request->so_imga->getClientOriginalExtension();

                        $files1->move($destinationPath, $fileName1);
                        $validatedData['so_imga'] = $fileName1;

                        }

                    if (isset($files2))
                    {
                       $fileName2 = $uid."-b-follow-" . time() . '.' . $request->so_imgb->getClientOriginalExtension();

                        $files2->move($destinationPath, $fileName2);
                        $validatedData['so_imgb'] = $fileName2;

                        }
                        if (isset($files3))
                    {
                       $fileName3 = $uid."-c-follow-" . time() . '.' . $request->so_imgc->getClientOriginalExtension();

                        $files3->move($destinationPath, $fileName3);
                        $validatedData['so_imgc'] = $fileName3;

                        }
                              if (isset($files4))
                    {
                       $fileName4 = $uid."-d-follow-" . time() . '.' . $request->so_imgd->getClientOriginalExtension();

                        $files4->move($destinationPath, $fileName4);
                        $validatedData['so_imgd'] = $fileName4;

                        }
                                 if (isset($files5))
                    {
                       $fileName5 = $uid."-e-follow-" . time() . '.' . $request->so_imge->getClientOriginalExtension();

                        $files5->move($destinationPath, $fileName5);
                        $validatedData['so_imge'] = $fileName5;

                        }
                   
                   

                          $follow = Follow::where('id', $request['follow_id'])->first();
        $follow->update($validatedData);
                   

        // $follow =$request['follow_id'];
        

        return redirect()
            ->route('admin.follows.create-step3', $follow);

    }

    public function createStep3(Follow $follow)
    {

        

        return view('admin.follows.create-step3', compact('follow'));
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

        $ads = Follow::where('id', $request['nid'])->update(['so_status' => $request['so_status'], 'ip' => $ip, 'so_step' => $request['so_step']]);

        $follow = Follow::find($request['nid']);
              

              $uid=$follow['created_by_id'];
              $fdata = $follow['so_title'];
              $a_admin=1;
              $mf='store';
          $mc='Post';
               
                  $this->notidata($uid,$fdata,$a_admin,$mf,$mc);

      
          
          
        return redirect()->route('admin.follows.index');
    }

    public function edit(Request $request, follow $follow)
    {
        // Not in use
        //abort_if(Gate::denies('like_edit') , Response::HTTP_FORBIDDEN, '403 Forbidden');


      return view('admin.follows.edit', compact('follow'));
    }

      public function verifyfollow(Follow $follow)
    {
        // code for admin follow master

                     $uid=$follow['created_by_id'];
              $fdata = $follow['so_title'];
              $a_admin=0;
              $mf='process';
              $mc='Post';
       $this->notidata($uid,$fdata,$a_admin,$mf,$mc);

                


      return view('admin.follows.edit', compact('follow'));
    }

    public function followverify(Request $request, Follow $follow)
    {
        
    // code for admin follow verify
      
        $expiry_day = Carbon::now()->addDays($request['exp_date']);

$user_id = Auth()->user()->id;
        $follow->update(['so_status' => $request['so_status'], 'so_exp_date' => $expiry_day,'approved_by_id' => $user_id]);
 

                   $uid=$follow['created_by_id'];
              $fdata = $follow['so_title'] .' is '. $request['so_status'];
              $a_admin=0;
              $mf='verify';
              $mc='Post';
       $this->notidata($uid,$fdata,$a_admin,$mf,$mc);

        return redirect()->route('admin.follows.followmaster')->withSuccess('follow Verified Successfully '); 
    }

    public function update(Request $request, follow $follow)
    {
        
    
    
    }

    public function show(Follow $follow)
    {
        abort_if(Gate::denies('like_show') , Response::HTTP_FORBIDDEN, '403 Forbidden');

    

        return view('admin.follows.show', compact('follow'));
    }

     public function closefollow(Request $request)
    {

   
       $ads = Follow::where('id',$request->nfollow)->update(['ev_status' => 'CLOSED']);

        return back();
    }


    public function destroy(Follow $follow)
    {
        abort_if(Gate::denies('like_delete') , Response::HTTP_FORBIDDEN, '403 Forbidden');

        $follow->delete();

        return back();
    }

    public function massDestroy(MassDestroyfollowRequest $request)
    {
        Follow::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}