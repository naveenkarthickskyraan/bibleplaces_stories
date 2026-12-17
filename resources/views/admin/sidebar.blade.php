@php
  $filename = request()->segments();
  $file     = request()->segment(count(request()->segments()));
  $seg      = $filename[1] ?? '';   // safe second segment

  // Bible Stories menu state
  $storyCatPages   = ['bible_story_categories', 'add_bible_story_category'];
  $storyGroupPages = ['bible_story_groups', 'add_bible_story_group'];
  $storyPages      = ['bible_stories', 'add_bible_story'];
  $storyOpen = in_array($file, array_merge($storyCatPages, $storyGroupPages, $storyPages), true)
            || in_array($seg, ['edit_bible_story_category', 'edit_bible_story_group', 'edit_bible_story'], true);
@endphp

<style>
  /* ...keep your existing style block exactly as it is... */
</style>

<div class="vertical-menu">

  <div data-simplebar class="h-100">

      <!--- Sidemenu -->
      <div id="sidebar-menu" class="mm-active">
        @php $AccessModule = Auth::guard('admin')->user()->accountAccessModule @endphp
        @php $explode_1 = explode('|',$AccessModule);@endphp
          <ul class="metismenu list-unstyled" id="side-menu">
              <li class="menu-title mm-active"> Home </li>

              <li class="waves-effect @php echo ($file == 'dashboard') ? 'mm-active':'' @endphp">
                  @php
                    $startDate = \Carbon\Carbon::now()->subDays(7)->format('d-m-Y');
                    $endDate =  \Carbon\Carbon::now()->format('Y-m-d');
                    $urlParameter ="daterange_By=$startDate%20-%20$endDate";
                  @endphp
                  <a href="{{url('admin/dashboard')}}" class="waves-effect @php echo ($file == 'dashboard') ? 'active':'' @endphp">
                      <i class="dripicons-home"></i>
                      <span>Dashboard</span>
                  </a>
              </li>

              {{-- Bible Places --}}
              <li class="@php echo ($file == 'bible_places' || $file == 'add_bible_place' || $seg == 'edit_bible_place') ? 'mm-active':'' @endphp">
                  <a href="javascript: void(0);" class="has-arrow waves-effect">
                      <i class="dripicons-location"></i>
                      <span> Bible Places </span>
                  </a>
                  <ul class="sub-menu" aria-expanded="false">
                      <li><a href="{{url('admin/bible_places')}}" class="waves-effect @php echo ($file == 'bible_places') ? 'active':'' @endphp">Bible Places List</a></li>
                      <li><a href="{{url('admin/add_bible_place')}}" class="waves-effect @php echo ($file == 'add_bible_place') ? 'active':'' @endphp">Add Bible Place</a></li>
                      @if($seg == 'edit_bible_place')
                        <li><a href="/admin/edit_bible_place/{{$file}}" class="waves-effect active">Manage</a></li>
                      @endif
                  </ul>
              </li>

              {{-- Bible Stories --}}
              <li class="@php echo $storyOpen ? 'mm-active':'' @endphp">
                  <a href="javascript: void(0);" class="has-arrow waves-effect">
                      <i class="dripicons-bookmarks"></i>
                      <span> Bible Stories </span>
                  </a>
                  <ul class="sub-menu" aria-expanded="false">
                      <li>
                        <a href="{{url('admin/bible_story_categories')}}"
                           class="waves-effect @php echo (in_array($file, $storyCatPages, true) || $seg == 'edit_bible_story_category') ? 'active':'' @endphp">
                           Categories
                        </a>
                      </li>
                      <li>
                        <a href="{{url('admin/bible_story_groups')}}"
                           class="waves-effect @php echo (in_array($file, $storyGroupPages, true) || $seg == 'edit_bible_story_group') ? 'active':'' @endphp">
                           Groups
                        </a>
                      </li>
                      <li>
                        <a href="{{url('admin/bible_stories')}}"
                           class="waves-effect @php echo (in_array($file, $storyPages, true) || $seg == 'edit_bible_story') ? 'active':'' @endphp">
                           Stories
                        </a>
                      </li>
                  </ul>
              </li>

              <li class="menu-title mm-active">Admin Menu</li>

              {{-- Admin List --}}
              <li class="@php echo ($file == 'superadmin' || $file == 'admin_add_sub_admin' || $seg == 'edit_admin') ? 'mm-active':'' @endphp">
                  <a href="javascript: void(0);" class="has-arrow waves-effect">
                      <i class="dripicons-web"></i>
                      <span> Admin List </span>
                  </a>
                  <ul class="sub-menu" aria-expanded="false">
                      <li><a href="{{url('admin/superadmin')}}" class="waves-effect @php echo ($file == 'superadmin') ? 'active':'' @endphp">Admin List</a></li>
                      <li><a href="{{url('admin/admin_add_sub_admin')}}" class="waves-effect @php echo ($file == 'admin_add_sub_admin') ? 'active':'' @endphp">Add Admin</a></li>
                      @if($seg == 'edit_admin')
                        <li><a href="/admin/edit_admin/{{$file}}" class="waves-effect active">Manage</a></li>
                      @endif
                  </ul>
              </li>

              <li class="waves-effect">
                  <a href="{{route('admin.logout')}}" class="waves-effect">
                      <i class="dripicons-exit font-size-16 align-middle me-2"></i>
                      <span>Logout</span>
                  </a>
              </li>

          </ul>
      </div>
      <!-- Sidebar -->
  </div>
</div>