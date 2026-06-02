<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <div>
                        </div>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="info pt-3">
                <a href="#" class="d-block">{{ Auth::guard('admin')->user()->name }}</a>
            </div>
        </div>

        {{-- Store switcher – only visible to Super Admin (id=1) --}}
        @if(Auth::guard('admin')->id() == 1)
        @php
            $__allStores       = \App\Models\Store::where('is_active', 1)->orderBy('name')->get();
            $__selectedStoreId = Session::get('selected_store_id');
        @endphp
        <div style="padding:0 12px 10px; border-bottom:1px solid rgba(255,255,255,0.1); margin-bottom:4px;">
            <div style="font-size:0.68em; color:rgba(255,255,255,0.45); text-transform:uppercase; letter-spacing:0.8px; margin-bottom:5px;">
                <i class="fas fa-store mr-1"></i> Store View
            </div>
            <select onchange="window.location='{{ url('admin/switch-store') }}/'+this.value"
                    style="width:100%; padding:5px 8px; border-radius:4px;
                           border:1px solid rgba(255,255,255,0.2); background:rgba(0,0,0,0.3);
                           color:#fff; font-size:0.88em; cursor:pointer; outline:none;">
                <option value="0" {{ !$__selectedStoreId ? 'selected' : '' }} style="background:#2d3748; color:#fff;">All Stores</option>
                @foreach($__allStores as $__s)
                <option value="{{ $__s->id }}" {{ $__selectedStoreId == $__s->id ? 'selected' : '' }} style="background:#2d3748; color:#fff;">
                    {{ $__s->name }}
                </option>
                @endforeach
            </select>
            @if($__selectedStoreId)
            <a href="{{ url('admin/switch-store/0') }}"
               style="font-size:0.71em; color:rgba(255,255,255,0.45); margin-top:3px; display:block; text-align:right;">
                <i class="fas fa-times-circle mr-1"></i>Clear filter
            </a>
            @endif
        </div>
        @endif

        <!-- SidebarSearch Form -->
        <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                @if(getModulePermission(8))
                <li class="nav-item icons">
                    <a href="{{ url('admin/pos') }}" class="nav-link {{ Session::get('active_tab') == 'pos' ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M20,3H4A1,1,0,0,0,3,4V8a1,1,0,0,0,.555.894L5,9.618V20a1,1,0,0,0,1,1H18a1,1,0,0,0,1-1V9.618l1.445-.724A1,1,0,0,0,21,8V4A1,1,0,0,0,20,3ZM17,19H7V10H17Zm2-11.382-1,.5V9H6V8.118l-1-.5V5H19ZM9,12h6a1,1,0,0,1,0,2H9a1,1,0,0,1,0-2Zm0,4h4a1,1,0,0,1,0,2H9a1,1,0,0,1,0-2Z"/></svg>
                        <p>POS / Billing</p>
                    </a>
                </li>
                @endif

                @if(getModulePermission(1))
                <li class="nav-item icons">
                    <a href="{{ url('admin/dashboard') }}" class="nav-link {{ Session::get('active_tab') == 'dashboard' ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" data-name="Layer 1" viewBox="0 0 24 24">
                            <path d="M14,10c0,1.019-.308,1.964-.832,2.754l-2.875-2.875c-.188-.188-.293-.442-.293-.707V5.101c2.282,.463,4,2.48,4,4.899Zm-6-.414V5.101c-2.55,.518-4.396,2.976-3.927,5.767,.325,1.934,1.82,3.543,3.729,3.992,1.47,.345,2.86,.033,3.952-.691l-3.169-3.169c-.375-.375-.586-.884-.586-1.414Zm11-4.586h-2c-.553,0-1,.448-1,1s.447,1,1,1h2c.553,0,1-.448,1-1s-.447-1-1-1Zm0,4h-2c-.553,0-1,.448-1,1s.447,1,1,1h2c.553,0,1-.448,1-1s-.447-1-1-1Zm0,4h-2c-.553,0-1,.448-1,1s.447,1,1,1h2c.553,0,1-.448,1-1s-.447-1-1-1Zm5-7V14c0,2.757-2.243,5-5,5h-6v2h4c.553,0,1,.448,1,1s-.447,1-1,1H7c-.553,0-1-.448-1-1s.447-1,1-1h4v-2H5c-2.757,0-5-2.243-5-5V6C0,3.243,2.243,1,5,1h14c2.757,0,5,2.243,5,5Zm-2,0c0-1.654-1.346-3-3-3H5c-1.654,0-3,1.346-3,3V14c0,1.654,1.346,3,3,3h14c1.654,0,3-1.346,3-3V6Z"/>
                        </svg>
                        <p>Dashboard</p>
                    </a>
                </li>
                @endif
                @if(getModulePermission(2))
                <li class="nav-item icons">
                    <a href="{{ url('admin/manage-admin') }}" class="nav-link {{ Session::get('active_tab') == 'admin' ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" viewBox="0 0 24 24" data-name="Layer 1"><path d="m9.494 12c3.752 0 5.5-1.748 5.5-5.5s-1.747-5.5-5.5-5.5-5.5 1.748-5.5 5.5 1.748 5.5 5.5 5.5zm0-9c2.649 0 3.5.851 3.5 3.5s-.851 3.5-3.5 3.5-3.5-.851-3.5-3.5.851-3.5 3.5-3.5zm.506 11.979c.015.552-.421 1.012-.973 1.026-4.28.112-5.913 1.744-6.027 6.021-.014.543-.459.974-.999.974h-.027c-.552-.015-.988-.475-.973-1.026.143-5.369 2.602-7.826 7.973-7.968.572-.012 1.011.422 1.026.974zm12.33 3.655-.927-.535c.058-.339.096-.699.096-1.099s-.038-.76-.096-1.099l.927-.535c.479-.276.642-.888.366-1.366-.277-.482-.897-.64-1.366-.366l-.758.437c-.492-.529-1.179-.863-2.072-.998v-1.074c0-.552-.448-1-1-1s-1 .448-1 1v1.074c-.893.135-1.58.469-2.072.998l-.758-.437c-.469-.274-1.089-.117-1.366.366-.276.478-.113 1.09.366 1.366l.927.535c-.058.339-.096.699-.096 1.099s.038.76.096 1.099l-.927.535c-.479.276-.642.888-.366 1.366.277.482.897.64 1.366.366l.758-.437c.492.529 1.179.863 2.072.998v1.074c0 .552.448 1 1 1s1-.448 1-1v-1.074c.893-.135 1.58-.469 2.072-.998l.758.437c.469.274 1.089.117 1.366-.366.276-.478.113-1.09-.366-1.366zm-4.83.366c-1.589 0-2-.411-2-2s.411-2 2-2 2 .411 2 2-.411 2-2 2z"/></svg>
                        <p>Admins</p>
                    </a>
                </li>
                @endif
                @if(getModulePermission(6))
                <li class="nav-item icons">
                    <a href="{{ url('admin/roles') }}" class="nav-link {{ Session::get('active_tab') == 'roles' ? 'active' : '' }}">
                 
                   <svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" data-name="Layer 1" viewBox="0 0 24 24" width="512" height="512"><path d="M20.572,4.312l-6-3.6a4.987,4.987,0,0,0-5.145,0l-6,3.6A5.027,5.027,0,0,0,1,8.6v6.8a5.027,5.027,0,0,0,2.427,4.288l6,3.6a4.985,4.985,0,0,0,5.145,0l6-3.6A5.027,5.027,0,0,0,23,15.4V8.6A5.027,5.027,0,0,0,20.572,4.312ZM10.457,2.428a2.989,2.989,0,0,1,3.086,0l6,3.6a2.978,2.978,0,0,1,.46.341l-8,4.8-8-4.8a2.931,2.931,0,0,1,.46-.341Zm-6,15.545A3.015,3.015,0,0,1,3,15.4V8.6a2.881,2.881,0,0,1,.039-.475L11,12.9v8.928a3.022,3.022,0,0,1-.543-.257ZM21,15.4a3.017,3.017,0,0,1-1.457,2.573l-6,3.6a3.022,3.022,0,0,1-.543.257V12.9l7.961-4.776A2.881,2.881,0,0,1,21,8.6Z"/></svg>
                        <p>Roles</p>
                    </a>
                </li>
                @endif

                @if(getModulePermission(7))
                <li class="nav-item icons">
                    <a href="{{ url('admin/products') }}" class="nav-link {{ Session::get('active_tab') == 'inventory' ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M20,3H4A1,1,0,0,0,3,4V8a1,1,0,0,0,1,1H4v11a1,1,0,0,0,1,1H19a1,1,0,0,0,1-1V9h0a1,1,0,0,0,1-1V4A1,1,0,0,0,20,3ZM18,19H6V9H18Zm1-12H5V5H19ZM11,11h2v6H11Z"/></svg>
                        <p>Inventory</p>
                    </a>
                </li>
                @endif

                @if(getModulePermission(9))
                <li class="nav-item icons">
                    <a href="{{ url('admin/orders') }}" class="nav-link {{ Session::get('active_tab') == 'orders' ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M19,3H5A3,3,0,0,0,2,6V18a3,3,0,0,0,3,3H19a3,3,0,0,0,3-3V6A3,3,0,0,0,19,3Zm1,15a1,1,0,0,1-1,1H5a1,1,0,0,1-1-1V6A1,1,0,0,1,5,5H19a1,1,0,0,1,1,1ZM7,8H17a1,1,0,0,1,0,2H7A1,1,0,0,1,7,8Zm0,4H17a1,1,0,0,1,0,2H7a1,1,0,0,1,0-2Zm0,4h7a1,1,0,0,1,0,2H7a1,1,0,0,1,0-2Z"/></svg>
                        <p>Orders</p>
                    </a>
                </li>
                @endif

                @if(Auth::guard('admin')->id() == 1)
                <li class="nav-item icons">
                    <a href="{{ url('admin/stores') }}" class="nav-link {{ Session::get('active_tab') == 'stores' ? 'active' : '' }}">
                        <i class="nav-icon fas fa-store"></i>
                        <p>Stores</p>
                    </a>
                </li>
                @endif

                <li class="nav-header">Settings</li>
                @if(getModulePermission(3))
                <li class="nav-item {{ Session::get('active_tab') == 'setting' ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ Session::get('active_tab') == 'setting' ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Settings
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                    @if(getModulePermission(4))
                        <li class="nav-item">
                            <a href="{{ url('admin/update-password') }}" class="nav-link {{ Session::get('active_child_tab') == 'update-password' ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Update Admin Password</p>
                            </a>
                        </li>
                        @endif
                        @if(getModulePermission(5))
                        <li class="nav-item">
                            <a href="{{ url('admin/update-admin-details') }}" class="nav-link {{ Session::get('active_child_tab') == 'update-admin-detail' ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Update Admin Details</p>
                            </a>
                        </li>
                        @endif
                       
                    </ul>
                </li>
@endif
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
