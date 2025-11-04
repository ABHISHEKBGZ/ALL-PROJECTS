 @if (Auth::user()->role != 'user')
    <div class="card account-nav border-0 shadow mb-4 mb-lg-0">
        <div class="card-body p-0">
            <ul class="list-group list-group-flush ">
                @if (Auth::user()->role == 'creater')
                    <li class="list-group-item d-flex justify-content-between p-3">
                        <a href="{{ route('admin.users') }}">Users</a>
                    </li>
                @elseif(Auth::user()->role != 'creater')
                @endif
                
                <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <a href="{{ route('admin.jobs') }}">Jobs</a>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <a href="{{ route('admin.jobApplications') }}">Job Applications</a>
                </li>
                @auth
                    @if(auth()->user()->role == 'admin' || auth()->user()->role == 'creater')
                    <li class="list-group-item d-flex justify-content-between align-items-center p-3"> 
                        <a href="{{ route('admin.contacts') }}" >View CONTACT</a>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center p-3"> 
                        <a href="{{ route('admin.complaints') }}" >View Complaint</a>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center p-3"> 
                        <a href="{{ route('admin.Review') }}" >View Review</a>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center p-3"> 
                        <a href="{{ route('admin.Query') }}" >View Query</a>
                    </li>
                    @endif
                @endauth  
                <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <a href="{{ route('account.logout') }}">Log out</a>
                </li>                                                        
            </ul>
        </div>
    </div>
@else
    <div class="col-lg-12">
            @include('front.message')
        <div class="card border-0 shadow mb-4">
            <div class="card-body dashboard text-center">
                <p class="h2"> USER NOT ALLOWED!!</p>
            </div>
        </div>
    </div>
@endif
    