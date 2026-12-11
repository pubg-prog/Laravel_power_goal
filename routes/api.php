<?php

Route::group(['prefix' => 'v1', 'as' => 'api.', 'namespace' => 'Api\V1\Admin'], function () 
{
  
  Route::get('uvamails', 'EmailApiController@uvamail');
   Route::get('uvapages', 'EmailApiController@pages');


});

Route::group(['prefix' => 'v1', 'as' => 'api.', 'namespace' => 'Api\V1\Admin'], function () 
{
  Route::post('login', 'RegisterApiController@login');
  Route::post('register', 'RegisterApiController@register');
  Route::post('forgot', 'RegisterApiController@forgot');
  Route::post('verifyotp', 'RegisterApiController@verifyotp');
  Route::post('uppassword', 'RegisterApiController@uppassword');
  Route::get('countrys', 'RegisterApiController@getcountry');

});

Route::group(['prefix' => 'v1', 'as' => 'api.', 'namespace' => 'Api\V1\Admin', 'middleware' => ['auth:api']], function () 
{
  Route::get('logout', 'RegisterApiController@logout');
  // Permissions
  Route::apiResource('permissions', 'PermissionsApiController');
//
  Route::post('ulpassword', 'FeedbackApiController@ulpassword');
Route::resource('feedbacks', 'FeedbackApiController');
Route::resource('jprofiles', 'JprofileApiController');
  // Roles
  Route::apiResource('roles', 'RolesApiController');
  // Users
  Route::post('ads/alluserdata', 'UsersApiController@alluserdata');
  Route::apiResource('users', 'UsersApiController');
  // Expensecategories
  Route::apiResource('expense-categories', 'ExpenseCategoryApiController');
  // Incomecategories
  Route::apiResource('income-categories', 'IncomeCategoryApiController');
  // Expenses
  Route::apiResource('expenses', 'ExpenseApiController');
  //  for news 
  Route::apiResource('news', 'NewsApiController');
  // Incomes
  Route::apiResource('degrees', 'DegreeApiController');
  // // Expenses

Route::get('adtrendsrch', 'BuyAdApiController@trendadsrch');
Route::get('jobtrendsrch', 'ApplyjobApiController@trendjobsrch');
Route::get('evetrendsrch', 'ApplyeventApiController@trendeventsrch');

  Route::apiResource('incomes', 'IncomeApiController');
  Route::get('nots/getall', 'NotificationApiController@allnoti');
  Route::get('nots/noticounter', 'NotificationApiController@noticounter');
  Route::post('nots/readall', 'NotificationApiController@markread');
  Route::post('nots/deleteall', 'NotificationApiController@deletealls');
  // Expensereports
 
  Route::get('ads/pendad/', 'AdApiController@pendad');
   Route::get('ads/allpendad/', 'AdApiController@allpendad');
  Route::get('ads/fadtitle/', 'AdApiController@fadtitle');
  Route::get('ads/fetchpincode/{search?}', 'AdApiController@fetchpincode');
  Route::get('ads/soldad/{nad?}', 'AdApiController@soldad');
  Route::post('ads/sendfcm', 'AdApiController@sendfcm');
  Route::post('ads/adact', 'AdApiController@adact');

  Route::get('ads/fetch/{id?}', 'AdApiController@fetch');
  Route::get('ads/pendapp', 'AdApiController@pendapp');
  Route::get('ads/draftad', 'AdApiController@draftad');

  Route::get('ads/createStep1', 'AdApiController@createStep1');
  Route::post('ads/postCreateStep1', 'AdApiController@postCreateStep1');

  Route::get('ads/createStep2/{ad?}', 'AdApiController@createStep2');
  Route::post('ads/postCreateStep2', 'AdApiController@postCreateStep2');
  Route::get('ads/createStep3/{ad}', 'AdApiController@createStep3');
  Route::post('ads/postCreateStep3', 'AdApiController@postCreateStep3');

  Route::get('ads/createStep4/{ad}', 'AdApiController@createStep4');
  Route::post('ads/postCreateStep4', 'AdApiController@postCreateStep4');
  Route::get('ads/createStep5/{ad}', 'AdApiController@createStep5');
  Route::resource('ads', 'AdApiController');
  

  Route::resource('adcats', 'AdcatApiController');
  Route::resource('adscats', 'AdscatApiController');
     Route::get('buyads/afdelete/', 'BuyAdApiController@afdelete');
  Route::get('buyads/afdata/', 'BuyAdApiController@afdata');
  Route::get('buyads/trendad/', 'BuyAdApiController@trendad');
  Route::get('buyads/searchad/', 'BuyAdApiController@searchad');
  
   Route::get('buyads/adetail/{id}', 'BuyAdApiController@adetail');
  Route::resource('buyads', 'BuyAdApiController');
  Route::get('adsaveds/getallad/', 'AdsavedApiController@getallad');
  Route::get('adsaveds/getsavead/', 'AdsavedApiController@getsavead');
  Route::post('adsaveds/adsave/', 'AdsavedApiController@adsave');
  Route::resource('adsaveds', 'AdsavedApiController');

  // for job
  Route::get('jobs/fsjobtitle/{search?}', 'JobApiController@fsjobtitle');
  Route::get('jobs/allpendjob/', 'JobApiController@allpendjob');
  Route::get('jobs/dycata/', 'JobApiController@dycata');
  Route::get('jobs/dycatb/', 'JobApiController@dycatb');
  Route::get('jobs/dycatc/', 'JobApiController@dycatc');
  Route::get('jobs/dycatd/', 'JobApiController@dycatd');
  Route::post('jobs/iuplod', 'JobApiController@iuplod');
  Route::get('jobs/fjobtitle/', 'JobApiController@fjobtitle');
  Route::get('jobs/skills', 'JobApiController@skills');
  Route::get('jobs/degrees', 'JobApiController@degrees');
  Route::get('jobs/branchs', 'JobApiController@branchs');
  Route::get('jobs/entitys', 'JobApiController@entitys');
  Route::get('jobs/fetchname/', 'JobApiController@fetchname');
  Route::get('jobs/fetcompsin/', 'JobApiController@fetcompsin');
  Route::get('jobs/pendjob/', 'JobApiController@pendjob');
  Route::get('jobs/draftjob/', 'JobApiController@draftjob');
  Route::get('jobs/createStep1', 'JobApiController@createStep1');
  Route::post('jobs/postCreateStep1', 'JobApiController@postCreateStep1');
  Route::get('jobs/createStep2/{job?}', 'JobApiController@createStep2');
  Route::post('jobs/postCreateStep2', 'JobApiController@postCreateStep2');
  Route::get('jobs/createStep3/{job?}', 'JobApiController@createStep3');
  Route::get('jobs/fsjobtitle/{search?}', 'JobApiController@fsjobtitle');
  Route::resource('jobs', 'JobApiController');
  Route::get('skills/searchskill/', 'SkillApiController@searchskill');
  Route::resource('skills', 'SkillApiController');
   Route::get('applyjobs/jfdelete/', 'ApplyjobApiController@jfdelete');
  Route::get('applyjobs/jfdata/', 'ApplyjobApiController@jfdata');
  Route::get('applyjobs/trendjob/', 'ApplyjobApiController@trendjob');
  Route::get('applyjobs/searchjob/', 'ApplyjobApiController@searchjob');
  Route::get('applyjobs/getalljob/', 'ApplyjobApiController@getalljob');
  Route::get('applyjobs/getappliedjob/', 'ApplyjobApiController@getappliedjob')->name('applyjobs.getappliedjob');
  Route::get('applyjobs/getsavejob/', 'ApplyjobApiController@getsavejob')->name('applyjobs.getsavejob');
  Route::get('applyjobs/applicantd/{job?}', 'ApplyjobApiController@applicantd');
  Route::post('applyjobs/jobsave/', 'ApplyjobApiController@jobsave')->name('applyjobs.jobsave');
  Route::post('applyjobs/joapply', 'ApplyjobApiController@joapply')->name('applyjobs.joapply');
  Route::post('applyjobs/japply', 'ApplyjobApiController@japply')->name('applyjobs.japply');
  Route::resource('applyjobs', 'ApplyjobApiController');
  Route::resource('experiances', 'ExperianceApiController');
  Route::get('educations/uvabanner', 'EducationApiController@uvabanner');
  Route::get('educations/fetchdegreen/', 'EducationApiController@fetchdegreen');
  Route::get('educations/fetchcollege/', 'EducationApiController@fetchcollege');
  Route::get('educations/fetchfos/', 'EducationApiController@fetchfos');
  Route::post('educations/fetchdegree', 'EducationApiController@fetchdegree')->name('educations.fetchdegree');
  Route::resource('educations', 'EducationApiController');
  Route::resource('certifications', 'CertificationApiController');
   Route::get('profiles/oldskill', 'ProfileApiController@oldskill')->name('profiles.oldskill');
  Route::get('profiles/profilev/{pid?}/{uid?}/{jid?}', 'ProfileApiController@profilev')->name('profiles.profilev');
  Route::post('profiles/skilldel', 'ProfileApiController@skilldel');
  Route::post('profiles/addskill', 'ProfileApiController@addskill')->name('profiles.addskill');
  Route::post('profiles/pskill', 'ProfileApiController@pskill')->name('profiles.pskill');
  Route::post('profiles/uploadpic', 'ProfileApiController@uploadpic')->name('profiles.uploadpic');
  Route::delete('profiles/destroy', 'ProfileApiController@massDestroy')->name('profiles.massDestroy');
  Route::post('profiles/profileupdate', 'ProfileApiController@profileupdate');
  Route::post('profiles/uploadresume', 'ProfileApiController@uploadresume');
  Route::resource('profiles', 'ProfileApiController');

  // event Api  
  Route::get('events/allpend', 'IventApiController@allpend');
  Route::get('events/fetchcity/{search?}', 'IventApiController@fetchcity');
  Route::put('events/evup/{ivent}', 'IventApiController@evup')->name('events.evup');
  //  Route::get('events/verifymaster/{ivent}', 'IventApiController@verifymaster')->name('events.verifymaster');
  Route::get('events/closeevent/{nivent}', 'IventApiController@closeevent')->name('events.closeevent');
  //  Route::get('events/eventmaster/', 'IventApiController@eventmaster')->name('events.eventmaster');
  Route::get('events/pendevent/{nivent}', 'IventApiController@pendevent')->name('events.pendevent');
  Route::get('events/create-step1', 'IventApiController@createStep1')->name('events.create-step1');
  Route::post('events/postcreate-step1', 'IventApiController@postCreateStep1')->name('events.postcreate-step1');

  Route::get('events/create-step2/{ivent?}', 'IventApiController@createStep2')->name('events.create-step2');
  Route::post('events/postCreateStep2', 'IventApiController@postCreateStep2')->name('events.postCreateStep2');
  Route::get('events/create-step3/{ivent?}', 'IventApiController@createStep3')->name('events.create-step3');
 
  Route::delete('events/destroy', 'IventApiController@massDestroy')->name('events.massDestroy');
  Route::resource('events', 'IventApiController');
  Route::get('applyevents/efdelete/', 'ApplyeventApiController@efdelete');
  Route::get('applyevents/fdata/', 'ApplyeventApiController@fdata');
  Route::get('applyevents/trendevent/', 'ApplyeventApiController@trendevent');
  Route::get('applyevents/searchevent/', 'ApplyeventApiController@searchevent');
  Route::get('applyevents/getallevent/', 'ApplyeventApiController@getallevent');
  Route::get('applyevents/appliedevent/', 'ApplyeventApiController@appliedevent')->name('applyevents.appliedevent');
  Route::get('applyevents/getsaveevent/', 'ApplyeventApiController@getsaveevent')->name('applyevents.getsaveevent');
  Route::get('applyevents/viewlist/{ivent?}', 'ApplyeventApiController@viewlist')->name('applyevents.viewlist');  
  Route::post('applyevents/eintested/', 'ApplyeventApiController@eintested')->name('applyevents.eintested');
  Route::post('applyevents/evbook/', 'ApplyeventApiController@evbook')->name('applyevents.evbook');
  Route::resource('applyevents', 'ApplyeventApiController');

    //  code for social 
   
     Route::get('applyfollows/index/{tag}', 'FollowApiController@tagfollow')->name('applyfollows.tagfollow');
     Route::get('applyfollows/index', 'FollowApiController@applyfollow')->name('applyfollows.index');
      Route::post('applyfollows/sview', 'FollowApiController@sview')->name('applyfollows.sview');
     Route::post('follows/likeme/', 'FollowApiController@likeme')->name('follows.likeme');
     Route::get('follows/pendfollow/{nfollow}', 'FollowApiController@pendfollow')->name('follows.pendfollow');
   Route::get('follows/create-step1', 'FollowApiController@createStep1')->name('follows.create-step1');
Route::post('follows/postcreate-step1', 'FollowApiController@postCreateStep1')->name('follows.postcreate-step1');

     Route::get('follows/create-step2/{follow}', 'FollowApiController@createStep2')->name('follows.create-step2');
Route::post('follows/postCreateStep2', 'FollowApiController@postCreateStep2')->name('follows.postCreateStep2');
Route::get('follows/create-step3/{follow}', 'FollowApiController@createStep3')->name('follows.create-step3');
 Route::delete('follows/destroy', 'FollowApiController@massDestroy')->name('follows.massDestroy');
      Route::resource('follows', 'FollowApiController');
      Route::post('comment/store', 'CommentApiController@store')->name('comment.add');
Route::post('reply/store', 'CommentApiController@replyStore')->name('reply.add');
 Route::post('comment/getreply', 'CommentApiController@getreply')->name('comment.getreply');

});