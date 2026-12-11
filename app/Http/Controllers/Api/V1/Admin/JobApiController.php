<?php

	namespace App\Http\Controllers\Api\V1\Admin;

	use App\Http\Controllers\Controller;
	use App\Http\Requests\MassDestroyJobRequest;
	 use App\Http\Resources\Admin\JobResource;
use App\Dycat;
	use App\Job;
	use App\Applyjob;
	use App\User;
	use App\Jprofile;
	use App\Cbranch;
	use App\Jobcat;
	use App\Adentity;
	use App\Skill;
	use App\Degree;
	use App\Profile;
	use App\Traits\NotimeTrait;
	use Gate;
	use Illuminate\Http\Request;
	 use Illuminate\Support\Facades\DB;
	  use Illuminate\Support\Facades\Auth;
	use Symfony\Component\HttpFoundation\Response;


	class JobApiController extends Controller
	{

    use  NotimeTrait;

		public function index()
		{
			abort_if(Gate::denies('ujob_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

			$jobs = Job::latest()->with('jprofiles','cbranchs:id,name','skills:id,name','degrees:id,name')->get();  

	
			
return response(['job'=>$jobs]);
		//	return new JobResource($job);

			// return new JobResource(Job::with(['created_by','job_cats','jprofiles','cbranchs','skills','degrees'])->get());

			
		}

 function fsjobtitle(Request $request)
    {

    
        $search = $request->search;

      if($request->get('search')){
        $search = $request->get('search');



        $employees = Applyjob::select('job_t')->where('job_t', 'like', '%' .$search . '%')->limit(5)->groupBy('job_t')->orderby('job_t','asc')->get();

     

        $response = array();
        foreach($employees as $employee){
        

          $response[] = array("value"=>'8',"label"=>$employee->job_t);
        }
        return  response(['jobtitle'=>$response]);
      
             }
    }


public function allpendjob(Request $request)
 {


   
     return new JobResource(Job::latest()->where('jstatus', '=', 'UNFINISHED')->with('jprofiles','cbranchs:id,name','skills:id,name','degrees:id,name')->get());

  //   return  response(['part_ad' =>$ad]);

   }


   function fjobtitle(Request $request)
    {

    
       // $search = $request->search;

     // if($request->get('search')){
     //   $search = $request->get('search');



       // $employees = Job::select('job_t')->where('job_t', 'like', '%' .$search . '%')->limit(5)->groupBy('job_t')->orderby('job_t','asc')->get();

        $employees = Applyjob::select('job_t')->groupBy('job_t')->orderby('job_t','asc')->get();

        $response = array();
        foreach($employees as $employee){
        

          $response[] = array("value"=>'8',"label"=>$employee->job_t);
        }
        return  response(['jobtitle'=>$response]);
      
            //  }
    }


	function fetcompsin(Request $request)
		{
	// code for prouct name
		/*

                $search = $request->get('search');
            
				$employees = Company::where('cmname', '=', $search)->with('cbranchs')->first();
			return response()->json([
    "data" => $employees
       
]);
		*/		
			
		}


		function fetchname(Request $request)
		{
	// code for prouct name
		
/*

				$employees = Company::orderby('cmname','asc')->select('id','cmname','email','logo','cpname','contact_no','pan_nmbr','inco_cert')->with('cbranchs')->get();

				$response = array();
				foreach($employees as $employee){
				


					$response[] = array("value"=>$employee->id,"label"=>$employee->cmname,"email"=>$employee->email,"logo"=>$employee->logo,"cname"=>$employee->cpname,"mno"=>$employee->contact_no,"pan"=>$employee->pan_nmbr,"cert"=>$employee->inco_cert);
				}

				
				return response(['data'=>$response]);
				
			*/
		}


		public function create()
		{
			abort_if(Gate::denies('ujob_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

	}


	public function skills(Request $request)
	{
$skills = Skill::select('id','name')->get();
			

			 return response(['skills'=>$skills]);

	}

		public function degrees(Request $request)
	{
$degrees = Degree::select('id','name')->get();
			

			 return response(['degrees'=>$degrees]);

	}

		public function dycata(Request $request)
	{
$dycata = Dycat::select('id','cat_name')->where('cat_type','cat1') ->get();
			

			 return response(['dycat'=>$dycata]);

	}
			public function dycatb(Request $request)
	{
$dycatb = Dycat::select('id','cat_name')->where('cat_type','cat2') ->get();
			

			 return response(['dycat'=>$dycatb]);

	}
			public function dycatc(Request $request)
	{
$dycatc = Dycat::select('id','cat_name')->where('cat_type','cat3') ->get();
			

			 return response(['dycat'=>$dycatc]);

	}

			public function dycatd(Request $request)
	{
$dycatd = Dycat::select('id','cat_name')->where('cat_type','cat4') ->get();
			

			 return response(['dycat'=>$dycatd]);

	}

		public function iuplod(Request $request)
	{
   //$files = $request->input('image');
		$files = $request->file('image');
                  

                      
                        $destinationPath = 'public/image/clogo';
                      
                       $fileName = "uvajlogo-" . time() . '.' . $request->image->getClientOriginalExtension();
                            
                           
                      
                       $files->move($destinationPath, $fileName);
                     
			

			 return response(['degrees'=>$files]);

	}


	public function branchs(Request $request)
	{
$cbranchs = Cbranch::select('id','name')->get();
			

			 return response(['cbranchs'=>$cbranchs]);

	}

		public function entitys(Request $request)
	{
$entitys = Adentity::select('id','name')->get();
			

			 return response(['entitys'=>$entitys]);

	}

	public function draftjob(Request $request)
	{

		


		$job = Job::where('id',$request['id'])->where('jstatus', '=', 'UNFINISHED')->with('jprofiles')->first();
		if($job)
		{

			if($job->jstep==1)
			{

			
				
				 return response(['step' =>2, 'job'=>$job]);

			}
			elseif($job->jstep==2) {

			

			   return response(['step' =>3, 'job'=>$job]);
			}

		}
		else{
			return response(['step' =>10]);
		}

	}




	public function pendjob(Request $request)
	{

		

      $userId = Auth::user()->id;

		$job = Job::where('created_by_id',$userId)->where('jstatus', '=', 'UNFINISHED')->with('jprofiles')->first();
		if($job)
		{

			if($job->jstep==1)
			{

			
				
				 return response(['step' =>2, 'job'=>$job]);

			}
			elseif($job->jstep==2) {

			

			   return response(['step' =>3, 'job'=>$job]);
			}

		}
		else{
			return response(['step' =>10]);
		}

	}


// code for check image is base 64 use in now
    public  function is_base64(&$str){
        if($str === base64_encode(base64_decode($str))){
            return true;
        }
        else{
          return false;
        }
        
    }


	public function createStep1(Request $request)
	{

		if(isset($request->job)) {
			$asd = $request->get('job');
			$job = Job::where('id',$asd)->first();
			$job->load('Job_cats','jprofiles');

			$job_categories = Jobcat::select('id','name')->get();
			$uid=auth()->user()->id;
            $user = Profile::where('created_by_id', $uid)->first();
			$cbranchs = Cbranch::select('id','name')->get();
			 $ad_entitys = Adentity::select('id','name')->get();			

           return response(['job_categories' =>$job_categories, 'job'=>$job , 'user'=>$user , 'entitys'=>$ad_entitys , 'cbranchs'=>$cbranchs]);


			
		}
		else{

			$uid=auth()->user()->id;
            $user = Profile::where('created_by_id', $uid)->first();
			//$cbranchs = Cbranch::select('id','name')->get();
			// $ad_entitys = Adentity::select('id','name')->get();

			$data = Jobcat::select('id','name')->get();
				//$joc = new JobResource($data);

		//	$cbranchs = Cbranch::select('id','name')->get();
			

			 return response(['job_categories'=>$data, 'user'=>$user]);
			
             

		}

	}


	public function postCreateStep1(Request $request)
	{


$uid=auth()->user()->id;
        if (!isset($request->job))

        {

         
                if (empty($request->cmp_id))
                {

               $validatedData= $request->all();
 if ($request->jppica ==''){

   $request->validate([ 'jppica' => 'required']);
   
   return response(['error'=>'First Image select field is required']);

 }
 else{
  

  $str = $request->input('jppica');
  $str1 = $request->input('jppicb');
  $str2 = $request->input('jppicc');
  $str3 = $request->input('jppicd');
  $str4 = $request->input('jppice');
  $destinationPath = 'public/image/clogo/';

    
  if($this->is_base64($str))
  {
     $fileName1 = $uid."-a-jp-".time() . '.'.'jpg';
 $file1 =  $destinationPath.$fileName1;
file_put_contents($file1,base64_decode($str));

   $validatedData['jppica'] = $fileName1;

 }

 if($this->is_base64($str1))
 {
  $fileName2 = $uid."-b-jp-".time() . '.'.'jpg';
 $file2 =  $destinationPath.$fileName2;
file_put_contents($file2,base64_decode($str1));
   $validatedData['jppicb'] = $fileName2;

 }
if($this->is_base64($str2))
 {
  $fileName3 = $uid."-c-jp-".time() . '.'.'jpg';
 $file3 =  $destinationPath.$fileName3;
file_put_contents($file3,base64_decode($str2));
   $validatedData['jppicc'] = $fileName3;

 }
 if($this->is_base64($str3))
 {
  $fileName4 = $uid."-d-jp-".time() . '.'.'jpg';
 $file4 =  $destinationPath.$fileName4;
file_put_contents($file4,base64_decode($str3));
   $validatedData['jppicd'] = $fileName4;

 }
 if($this->is_base64($str4))
 {
    $fileName5 = $uid."-e-jp-".time() . '.'.'jpg';
 $file5 =  $destinationPath.$fileName5;
file_put_contents($file5,base64_decode($str4));
   $validatedData['jppice'] = $fileName5;

 }

            $jprofile = Jprofile::create($validatedData);

                    $ncid = $jprofile->id;

                    $job = Job::create(['jstep' => 1, 'jstatus' => 'UNFINISHED', 'created_by_id' => $uid, 'cmp_id' => $ncid

                    ]);

                    return response(['id'=>$job]);
                }

                }

                else
                {
                   
                    $job = Job::create(['jstep' => 1, 'jstatus' => 'UNFINISHED', 'created_by_id' => $uid, 'cmp_id' => $request['cmp_id']

                    ]);
                
                    return response(['id'=>$job]);

                }

            }
        

        else
        {
            $ad = Job::where('id', $request['job'])->first();
            $ad->update($request->all());

            $job = $request['job'];

            return response(['id'=>$job]);
        }


		

		}


		public function createStep2(Job  $job)
		{

             $data['job']= $job;
			$data['skills'] = Skill::all()->pluck('name', 'id');
			$data['degrees'] = Degree::all()->pluck('name', 'id');


			 return (new JobResource($data));

		//return response(['job'=>$job]);
		}


		public function postCreateStep2(Request $request, Job  $job)
		{

			$validatedData = $request->validate([
				'job_t' => 'required',
				'job_dsc' => 'required',

				'jminsal' => 'required',
				'jminexp' => 'required',
				'jvacancy' => 'required',
				'jchat'   => '',
				'jtype'  => 'required',
				'jstep'  => 'required',
				'jstatus'  => 'required'


			]);

			$job = Job::where('id',$request['job_id'])->first();
			 if($job->jprog < 50)
  {
   $job->increment('jprog',50);

 }
			$job->update($validatedData);

			$job->skills()->sync($request->input('skills', []));
			$job->degrees()->sync($request->input('degrees', []));

	 // $job =$request['job_id'];





			return response(['job'=>$job]);


		}

		public function createStep3(Job  $job)
		{




			$job->load('jprofiles','cbranchs','skills','degrees');

			return response(['job'=>$job]);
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

	    	$job = Job::where('id',$request['nid'])->update(['jstatus' => $request['jstatus'], 'ip' => $ip, 'jstep' => $request['jstep']]);

	    	$job = Job::find($request['nid']);
	    	 if($job->jprog < 100)
  {
   $job->increment('jprog',50);

 }

                  $uid=$job['created_by_id'];
              $fdata = $job['job_t'];
              $a_admin=1;
              $mf='store';
          $mc='Job';
               
                  $this->notidata($uid,$fdata,$a_admin,$mf,$mc);

	    	return (new JobResource($job))
         ->response()
         ->setStatusCode(Response::HTTP_ACCEPTED);
	    }


	    public function edit(Job $job)
	    {
	    	abort_if(Gate::denies('ujob_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

	    	$job_categories = Jobcat::all()->pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

	    	$job->load('job_cats','jprofiles','cbranchs','skills','degrees');

	    	return response(['job'=>$job]);
	    }

	    public function update(Request $request, Job $job)
	    {
	    	$job->update($request->all());

	    	return response(['job'=>$job]);
	    }

	    public function show(Job $job)
	    {
	    	abort_if(Gate::denies('ujob_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');
$job->load('job_cats','jprofiles','cbranchs','skills','degrees');

			return response(['job'=>$job]);
	    }

	    public function destroy(Job $job)
	    {
	    	abort_if(Gate::denies('ujob_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

	    	$job->delete();

	    	return response(['job'=>'Job Deleted']);
	    }

	    public function massDestroy(MassDestroyJobRequest $request)
	    {
	    	Job::whereIn('id', request('ids'))->delete();

	    	return response(null, Response::HTTP_NO_CONTENT);
	    }
	}
