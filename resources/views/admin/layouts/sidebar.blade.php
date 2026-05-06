<div class="main-sidebar sidebar-style-2" style="background-color:antiquewhite;">
    <aside id="sidebar-wrapper">
      <div class="sidebar-brand">
        <a href="#"> <img alt="image" src="{{ asset('images/inspire-logos.png') }}" class="header-logo" /> <span
            class="logo-name"></span>
        </a>
      </div>
     <ul class="sidebar-menu">
      <li class="menu-header">Main</li>
      <li class="dropdown active">
        <a href="{{ route('admin.dashboard') }}" class="nav-link"><i data-feather="monitor"></i><span>Dashboard</span></a>
      </li>
      
        <li><a class="nav-link" href="{{ route('leads') }}"><i data-feather="users"></i><span>Leads</span></a></li>

      <li class="dropdown">
        <a href="#" class="menu-toggle nav-link has-dropdown"><i data-feather="briefcase"></i><span>Services</span></a>
        <ul class="dropdown-menu">
          <li><a class="nav-link" href="{{ route('service.catagory') }}">Add Category</a></li>
          <li><a class="nav-link" href="{{ route('service.create') }}">Add Service</a></li>
          <li><a class="nav-link" href="{{ route('service') }}">All Services</a></li>
        </ul>
      </li>

      <li class="dropdown">
        <a href="#" class="menu-toggle nav-link has-dropdown"><i data-feather="briefcase"></i><span>Projects</span></a>
        <ul class="dropdown-menu">
          <li><a class="nav-link" href="{{ route('project.catagory') }}">Add Category</a></li>
          <li><a class="nav-link" href="{{ route('project.create') }}">Add Project</a></li>
          <li><a class="nav-link" href="{{ route('project') }}">All Projects</a></li>
        </ul>
      </li>
      
       {{-- <li class="dropdown">
        <a href="#" class="menu-toggle nav-link has-dropdown"><i data-feather="book"></i><span>Blogs</span></a>
        <ul class="dropdown-menu">
          <li><a class="nav-link" href="{{ route('blog.catagory') }}">Add Category</a></li>
          <li><a class="nav-link" href="{{ route('blog.create') }}">Add Blog</a></li>
          <li><a class="nav-link" href="{{ route('blogs') }}">All Blogs</a></li>
        </ul>
      </li> --}}
      
       <li class="dropdown">
        <a href="#" class="menu-toggle nav-link has-dropdown"><i data-feather="briefcase"></i><span>CMS</span></a>
        <ul class="dropdown-menu">
          <li><a class="nav-link" href="{{ route('cms.hero.section') }}">Hero section</a></li>
          <li><a class="nav-link" href="{{ route('cms.aboutUs.section') }}">about us section</a></li>
          <li><a class="nav-link" href="{{ route('cms.why-choose-us.section') }}">why choose us section</a></li>
          <li><a class="nav-link" href="{{ route('cms.how-we-work.section') }}">how we work section</a></li>
           <li><a class="nav-link" href="{{ route('cms.company-logos') }}">Companies Logos</a></li>
          <li><a class="nav-link" href="{{route('cms.our.skill.section')}}">our skills section</a></li>
          <li><a class="nav-link" href="{{route('cms.testimonials.section')}}">testimonials section</a></li>
          <li><a class="nav-link" href="{{route('cms.qa.section')}}">FAQS section</a></li>
          <li><a class="nav-link" href="{{route('cms.site')}}">Site Settings</a></li>
        </ul>
      </li>

      <li><a class="nav-link" href="{{ route('seo') }}"><i data-feather="info"></i><span>SEO Setup</span></a></li>

     

    
    </ul>
    </aside>
  </div>