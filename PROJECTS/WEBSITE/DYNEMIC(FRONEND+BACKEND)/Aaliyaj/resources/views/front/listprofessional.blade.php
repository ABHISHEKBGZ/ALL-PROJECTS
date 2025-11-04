@extends('front.layouts.app')
 
@section('main')
    {{-- @if (Auth::user()->role != 'user')
       @if (Auth::user()->role == 'creater') --}}
            <section class="section-5 bg-2">
                <div class="container py-5">
                    <div class="row">
                        <div class="col">
                            <div aria-label="breadcrumb" class=" rounded-3 p-3 mb-4">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{ route('list.professional') }}" style="color:black;">Professionals</a></li>
                                </ol>
                            </div>
                        </div>
                    </div>
        <div class="row">
            {{-- <div class="col-lg-3">
                @include('admin.sidebar')
            </div> --}}
            <div class="col-lg-12">
                @include('front.message')
                <div class="card border-0 shadow mb-4">
                    <div class="card-body card-form">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h3 class="fs-4 mb-1">Users</h3>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table ">
                                <thead class="bg-light">
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Mobile</th>
                                        <th scope="col">Role</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="border-0">
                                    @if ($users->isNotEmpty())
                                        @foreach ($users as $user)
                                         @if ($user->role == "workperson") 
                                            <tr class="active">
                                                <td> {{ $user->id }}</td>
                                                    <td>
                                                        <div class="job-name fw-500">{{ $user->name }}</div>
                                                    </td>
                                                    @if(!Auth::check())	
                                                    <td><a  href="{{ route('account.login') }}">Login to see</a></td>
                                                    @else
                                                    <td>{{ $user->email }}</td>
                                                    @endif
                                                    @if(!Auth::check())	
                                                    <td><a  href="{{ route('account.login') }}">Login to see</a></td>
                                                    @else
                                                    @if (Auth::user()->role == 'creater')
                                                       <td>{{ $user->mobile }}</td>
                                                    @else
                                                        <td>None</td>
                                                    @endif
                                                    @endif
                                                    <td style="font-size: 13px; color:rgb(138, 95, 170); ">PROFESSIONAL</td>
                                                    <td>
                                                        @if (!Auth::user())
                                                            <a  href="{{ route('list.jobs',$user->id) }}"><i class="fa fa-edit" aria-hidden="true"></i> See jobs</a>
                                                        @elseif (Auth::user()->role == 'admin' || Auth::user()->role == 'creater' )
                                                            <div class="action-dots">
                                                                <button href="#" class="btn" data-bs-toggle="dropdown" aria-expanded="false">
                                                                    <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                                                </button>
                                                                <ul class="dropdown-menu dropdown-menu-end">
                                                                    <li><a class="dropdown-item" href="{{ route('list.jobs',$user->id) }}"><i class="fa fa-edit" aria-hidden="true"></i> See jobs</a></li>
                                                                    <li>
                                                                        <a class="dropdown-item" href="{{ route('admin.users.edit',$user->id) }}"><i class="fa fa-edit" aria-hidden="true"></i> Edit</a>
                                                                    </li>
                                                                    <li>
                                                                        <BUTTON class="dropdown-item" onclick="deleteUser({{ $user->id }})"><i class="fa fa-trash" aria-hidden="true"></i> Delete
                                                                        </BUTTON>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        @else
                                                             <a  href="{{ route('list.jobs',$user->id) }}"><i class="fa fa-edit" aria-hidden="true"></i> See jobs</a>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endif
                                        @endforeach
                                        @else
                                            <tr>
                                                <td colspan="5">You have Not Created Any Job.</td>
                                            </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        <div>
                            {{ $users->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('customjs')

 <script type="text/javascript">
    function deleteUser(id ){
        if(confirm("Are you sure you want to delete?")){
            $.ajax({
                url: '{{ route("admin.users.destroy") }}',
                type: 'delete',
                data: {id: id},
                dataType: 'json',
                success: function(response){
                    window.location.href='{{ route("list.professional") }}'
                }
            });
        }
    }
 </script>
 
 @endsection