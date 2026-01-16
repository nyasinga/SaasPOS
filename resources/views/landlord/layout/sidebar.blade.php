        <ul id="side-main-menu" class="side-menu list-unstyled d-print-none">
    <li><a href="{{route('superadmin.dashboard')}}" class="{{request()->routeIs('superadmin.dashboard') ? 'active' : ''}}"> <i class="dripicons-meter"></i><span>{{__('db.Dashboard')}}</span></a></li>
    
    <li><a href="#client" aria-expanded="false" data-toggle="collapse" class="{{request()->is('superadmin/tenants*') ? 'active' : ''}}"> <i class="dripicons-user-group"></i><span>{{__('db.Client')}}</span><i class="dripicons-chevron-right chevron-icon"></i></a>
        <ul id="client" class="collapse list-unstyled {{request()->is('superadmin/tenants*') ? 'show' : ''}}">
            <li id="tenant-list-menu"><a href="{{url('superadmin/tenants')}}" class="{{request()->is('superadmin/tenants') && !request()->is('superadmin/tenants/*') ? 'active' : ''}}">{{__('db.All Clients')}}</a></li>
            <li id="tenant-create-menu"><a href="{{url('superadmin/tenants')}}#add-client">{{__('db.Add Client')}}</a></li>
        </ul>
    </li>

    <li><a href="{{url('superadmin/payments')}}"> <i class="dripicons-card"></i><span>{{__('db.Payments')}}</span></a></li>
    
    <li><a href="{{route('superadmin.coupons.index')}}"> <i class="dripicons-ticket"></i><span>{{__('db.Coupon List')}}</span></a></li>

    <li><a href="#package" aria-expanded="false" data-toggle="collapse"> <i class="dripicons-view-stack"></i><span>{{__('db.Package')}}</span><i class="dripicons-chevron-right chevron-icon"></i></a>
        <ul id="package" class="collapse list-unstyled">
            <li id="package-list-menu"><a href="{{url('superadmin/packages')}}">{{__('db.All Packages')}}</a></li>
            <li id="package-create-menu"><a href="{{url('superadmin/packages/create')}}">{{__('db.Add Package')}}</a></li>
        </ul>
    </li>

    <li><a href="#cms" aria-expanded="false" data-toggle="collapse"> <i class="dripicons-document"></i><span>{{__('db.CMS')}}</span><i class="dripicons-chevron-right chevron-icon"></i></a>
        <ul id="cms" class="collapse list-unstyled">
            <li id="page-menu"><a href="{{url('superadmin/pages')}}">{{__('db.Pages')}}</a></li>
            <li id="menu-menu"><a href="{{url('superadmin/menus')}}">{{__('db.Menus')}}</a></li>
        </ul>
    </li>

    <li><a href="{{url('superadmin/support-tickets')}}"> <i class="dripicons-inbox"></i><span>{{__('db.Support Tickets')}}</span></a></li>

    <li><a href="#setting" aria-expanded="false" data-toggle="collapse"> <i class="dripicons-gear"></i><span>{{__('db.Settings')}}</span><i class="dripicons-chevron-right chevron-icon"></i></a>
        <ul id="setting" class="collapse list-unstyled">
            <li id="general-setting-menu"><a href="{{url('superadmin/settings/general')}}">{{__('db.General Setting')}}</a></li>
            <li id="mail-setting-menu"><a href="{{url('superadmin/settings/mail')}}">{{__('db.Mail Setting')}}</a></li>
            <li id="addons-menu"><a href="{{url('superadmin/settings/addons')}}">{{__('db.Addons')}}</a></li>
        </ul>
    </li>

    <li><a href="{{url('superadmin/documentation')}}"> <i class="dripicons-book"></i><span>{{__('db.Documentation')}}</span></a></li>
</ul>

