<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ trans('panel.site_title') }}</title>
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" rel="stylesheet" />
    <link href="https://use.fontawesome.com/releases/v5.2.0/css/all.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/buttons/1.2.4/css/buttons.dataTables.min.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/select/1.3.0/css/select.dataTables.min.css" rel="stylesheet" />
    <link href="https://unpkg.com/@coreui/coreui@2.1.16/dist/css/coreui.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.5/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.5.1/min/dropzone.min.css" rel="stylesheet" />
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet" />
  
     <link href="{{ asset('jqueryui/jquery-ui.min.css') }}" rel="stylesheet" />
 <style>
.app-header {
  color: #000000;
  background: linear-gradient(to right, rgb(255,255,255), rgb(230,230,250)) !important;
   text-shadow: 2px 2px 4px #FFA500;
   border-bottom: 2px solid orange !important;
}
.navbar-brand-full{
	color: #000000;
}

.dropdown-menu {
color: #000000 !important;
  background: linear-gradient(to right, rgb(255,255,255), rgb(230,230,250)) !important;
   border-bottom: 2px solid orange !important;
}

.dropdown-item {
  color: #000000 !important;
   border-bottom: 2px solid orange !important;
  }
  .dropdown-item:hover {
  color: #000000;
    background: linear-gradient(
60deg, #ffa726, #fb8c00)!important;
  }
 .btn {
  text-shadow: 2px 2px 4px #FFA500;
 }

  .sidebar{

   background: linear-gradient(to right, rgb(255,255,255), rgb(230,230,250)) !important;
   text-shadow: 2px 2px 4px #FFA500;
   border-right: 2px solid orange !important;
  }
.nav-icon {

  color: black !important;
  text-shadow: 2px 2px 4px #FFA500;
}
.nav-link {
   color: black !important;
}
.sidebar .nav-link.active {
  
    background: #f2b5f3!important;
}


.sidebar .nav-link:hover {
    color: #000000;
    background: linear-gradient(
60deg, #ffa726, #fb8c00)!important;
}


.card-header {
   background: linear-gradient(to right, rgb(255,255,255), rgb(230,230,250));

  border: 1px solid #eeeeee;
    border-radius: 0.50rem;
    color: black;
    font-weight: 800;
    box-shadow: 0 8px 16px 0 rgba(0,0,0,0.2);
  text-shadow: 2px 2px 4px #FFA500;
  }

table{
  font-family: verdana,arial,sans-serif;
  font-size:11px;
  color:#1B1212 !important; 
  border-width: 1px;
  border-color: #999999;
  border-collapse: collapse !important; ;
}
table th {
  padding: 0px;
  background: #1B1212;
  
  background: linear-gradient(to right, rgb(255,255,255), rgb(230,230,250));

  border: 1px solid #eeeeee;
    border-radius: 0.25rem;
  
}
table td {
  padding: 0px;
  padding-top: 0px !important;
  padding-bottom: 0px !important;
  background: #feffed;
  background-image: radial-gradient(#0000009E7, #000000FE7, #000000FFF);
  text-align: center;
  
  border: 1px solid #eeeeee;
    border-bottom: 2px solid #eeeeee !important;
}

</style>
   
    @yield('styles')
</head>

<body class="app header-fixed sidebar-fixed aside-menu-fixed pace-done sidebar-lg-show">
    <header class="app-header navbar">
        <button class="navbar-toggler sidebar-toggler d-lg-none mr-auto" type="button" data-toggle="sidebar-show">
            <span class="navbar-toggler-icon"></span>
        </button>
        <a class="navbar-brand" href="#">
            <span class="navbar-brand-full">{{ trans('panel.site_title') }}</span>
            <span class="navbar-brand-minimized">{{ trans('panel.site_title') }}</span>
        </a>
     
        <button class="navbar-toggler sidebar-toggler d-md-down-none" type="button" data-toggle="sidebar-lg-show">
            <span class="navbar-toggler-icon"></span>
        </button>
       
      

        <ul class="nav navbar-nav ml-auto">
            @if(count(config('panel.available_languages', [])) > 1)
                <li class="nav-item dropdown d-md-down-none">
                    <a class="nav-link" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
                        {{ strtoupper(app()->getLocale()) }}
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        @foreach(config('panel.available_languages') as $langLocale => $langName)
                            <a class="dropdown-item" href="{{ url()->current() }}?change_language={{ $langLocale }}">{{ strtoupper($langLocale) }} ({{ $langName }})</a>
                        @endforeach
                    </div>
                </li>
            @endif
           
             <li class="dropdown"> <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <span class="fa-stack fa-2x">
  <i class="fa fa-circle fa-stack-2x" style="color: grey;"></i>
  <i class="fa fa-bell fa-stack-1x fa-inverse" style="color: red;"></i>
  <span class="badge" style=" position: relative; margin-left: 60%; margin-top: -60%; color: #FF5733 !important; " >{{Auth::user()->unreadNotifications->count()}}</span>
</span>
                 </a>
                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-notif" aria-labelledby="dd-notification" >

                    <div class="dropdown-menu-notif-list" id="latestUsers">
                       <div class="float-right">
                    <a href="{{ route('markRead')}}" class="btn btn-success mt-1 btn-sm" data-toggle="tooltip" title="@lang('Mark All As Read')"><i class="fas fa-check-square"></i> @lang('Mark All As Read')</a>
                  
                </div>

                &nbsp;
                      
 <div class="scrollmenu" aria-labelledby="navbarDropdown" >
                     @foreach (Auth::user()->unreadNotifications as $notification) 
                            
                                 <a href="{{ $notification->data['module'] }}" class="dropdown-item"> @if(!empty($notification->data['pic']))
                              <img class="p-0 profilepicture rounded-circle" style="width:50px; height: 30 px; " src="{{ $notification->data['pic'] }}">   @endif &nbsp; @php echo $notification->data['title']; @endphp</b></a>  
                      
                    @endforeach
                       
                           </div>
                        </div>

                        <div class="dropdown-menu-notif-more">
                            <a href="#">See More</a>
                        </div>
                    </div>
                </li>


        </ul>
@include('partials._my_nav_menu')
    </nav>
    </header>

    <div class="app-body">
        @include('partials.menu')
        <main class="main">


            <div style="padding-top: 20px" class="container-fluid">
                @if(session('message'))
                    <div class="row mb-2">
                        <div class="col-lg-12">
                            <div class="alert alert-success" role="alert">{{ session('message') }}</div>
                        </div>
                    </div>
                @endif
             
                @if(isset($errors) && $errors->count() > 0)
                    <div class="alert alert-danger">
                        <ul class="list-unstyled">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            
                @yield('content')

            </div>


        </main>
        <form id="logoutform" action="{{ route('logout') }}" method="POST" style="display: none;">
            {{ csrf_field() }}
        </form>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
    <script src="https://unpkg.com/@coreui/coreui@2.1.16/dist/js/coreui.min.js"></script>
    <script src="//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js"></script>
    <script src="//cdn.datatables.net/buttons/1.2.4/js/dataTables.buttons.min.js"></script>
    <script src="//cdn.datatables.net/buttons/1.2.4/js/buttons.flash.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.2.4/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.2.4/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.2.4/js/buttons.colVis.min.js"></script>
    <script src="{{ asset('js/pdfmake.min.js') }}"></script>
    <script src="{{ asset('js/vfs_fonts.js') }}"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/select/1.3.0/js/dataTables.select.min.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/11.0.1/classic/ckeditor.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.22.2/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.5/js/select2.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.5.1/min/dropzone.min.js"></script>
    <script src="{{ asset('jqueryui/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
  <script>
      if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
          navigator.serviceWorker.register('/firebase-messaging-sw.js');
        });
      }
    </script>
<!--
   <script src="https://js.pusher.com/7.0/pusher.min.js"></script>


    <script type="text/javascript">
      var notificationsWrapper   = $('.dropdown-notifications');
      var notificationsToggle    = notificationsWrapper.find('a[data-toggle]');
      var notificationsCountElem = notificationsToggle.find('i[data-count]');
      var notificationsCount     = parseInt(notificationsCountElem.data('count'));
      var notifications          = notificationsWrapper.find('ul.dropdown-menu');

      if (notificationsCount <= 0) {
        notificationsWrapper.hide();
      }

      // Enable pusher logging - don't include this in production
      Pusher.logToConsole = true;

      var pusher = new Pusher('e5768062b9892b77d87c', {
        cluster: 'ap2'
        //encrypted: true
      });

      // Subscribe to the channel we specified in our Laravel Event
      var channel = pusher.subscribe('ad-liked');

//alert(notificationsWrapper);
//alert(notificationsToggle);
//alert(notificationsCountElem);
      // Bind a function to a Event (the full Laravel class)
      channel.bind('App\\Events\\AdLiked', function(data) {
     
       
        alert('An event was triggered with message: ' + data.message);
         alert(JSON.stringify(data));
       // alert(data);
       
        var existingNotifications = notifications.html();
         alert(existingNotifications);
        var avatar = Math.floor(Math.random() * (71 - 20 + 1)) + 20;
        var newNotificationHtml = `
          <li class="notification active">
              <div class="media">
                <div class="media-left">
                  <div class="media-object">
                    <img src="http://dentos.uvatech.co/public/image/31605694361.jpg" class="img-circle" alt="50x50" style="width: 50px; height: 50px;">
                  </div>
                </div>
                <div class="media-body">
                  <strong class="notification-title">'+data.adsaved.ad_id+'</strong>
                 p class="notification-desc">Extra description can go here</p->
               
                  <div class="notification-meta">
                    <small class="timestamp">about a minute ago</small>
                  </div>
                </div>
              </div>
          </li>
        `;
        alert(newNotificationHtml);
        notifications.html(newNotificationHtml + existingNotifications);

        notificationsCount += 1;
        notificationsCountElem.attr('data-count', notificationsCount);
        notificationsWrapper.find('.notif-count').text(notificationsCount);
        notificationsWrapper.show();
      });
    </script>   -->
    <!--
    <script src="https://js.pusher.com/7.0/pusher.min.js"></script>
  <script>

    // Enable pusher logging - don't include this in production
    Pusher.logToConsole = true;

    var pusher = new Pusher('e5768062b9892b77d87c', {
      cluster: 'ap2'
    });

    var channel = pusher.subscribe('my-channel');
    alert(channel)
    channel.bind('App\\Events\\AdLiked', function(adsaved) {
      alert(JSON.stringify(adsaved));
    });
  </script>  -->
    <script>
        $(function() {
  let copyButtonTrans = '{{ trans('global.datatables.copy') }}'
  let csvButtonTrans = '{{ trans('global.datatables.csv') }}'
  let excelButtonTrans = '{{ trans('global.datatables.excel') }}'
  let pdfButtonTrans = '{{ trans('global.datatables.pdf') }}'
  let printButtonTrans = '{{ trans('global.datatables.print') }}'
  let colvisButtonTrans = '{{ trans('global.datatables.colvis') }}'

  let languages = {
    'en': 'https://cdn.datatables.net/plug-ins/1.10.19/i18n/English.json'
  };

  $.extend(true, $.fn.dataTable.Buttons.defaults.dom.button, { className: 'btn' })
  $.extend(true, $.fn.dataTable.defaults, {
    language: {
      url: languages['{{ app()->getLocale() }}']
    },
    columnDefs: [{
        orderable: false,
        className: 'select-checkbox',
        targets: 0
    }, {
        orderable: false,
        searchable: false,
        targets: -1
    }],
    select: {
      style:    'multi+shift',
      selector: 'td:first-child'
    },
    order: [],
    scrollX: true,
    pageLength: 100,
    dom: 'lBfrtip<"actions">',
    buttons: [
      {
        extend: 'copy',
        className: 'btn-default',
        text: copyButtonTrans,
        exportOptions: {
          columns: ':visible'
        }
      },
      {
        extend: 'csv',
        className: 'btn-default',
        text: csvButtonTrans,
        exportOptions: {
          columns: ':visible'
        }
      },
      {
        extend: 'excel',
        className: 'btn-default',
        text: excelButtonTrans,
        exportOptions: {
          columns: ':visible'
        }
      },
      {
        extend: 'pdf',
        className: 'btn-default',
        text: pdfButtonTrans,
        exportOptions: {
          columns: ':visible'
        }
      },
      {
        extend: 'print',
        className: 'btn-default',
        text: printButtonTrans,
        exportOptions: {
          columns: ':visible'
        }
      },
      {
        extend: 'colvis',
        className: 'btn-default',
        text: colvisButtonTrans,
        exportOptions: {
          columns: ':visible'
        }
      }
    ]
  });

  $.fn.dataTable.ext.classes.sPageButton = '';
});

    </script>
    @yield('scripts')
</body>

</html>
