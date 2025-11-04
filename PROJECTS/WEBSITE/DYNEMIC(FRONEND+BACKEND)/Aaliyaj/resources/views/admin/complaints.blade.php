
@extends('front.layouts.app')

@section('main')
@if (Auth::user()->role != 'user')   
    <section class="section-5 bg-2">
        <div class="container py-5">
            <div class="row">
                <div class="col">
                    <nav aria-label="breadcrumb" class=" rounded-3 p-3 mb-4">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item active">Complaint</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3">
                    @include('admin.sidebar')
                </div>
                <div class="col-lg-9">
                    @include('front.message')
                    <div class="card border-0 shadow mb-4">
                    <div class="card-body card-form">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h3 class="fs-4 mb-1">COMPLAINTS</h3>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table ">
                                <thead class="bg-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Subject</th>
                                        <th>Message</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody class="border-0">
                                    @forelse($complaints as $complaint)
                                    <tr>
                                        <td>{{ $complaint->id }}</td>
                                        <td>{{ $complaint->name }}</td>
                                        <td>{{ $complaint->email }}</td>
                                        <td >{{ Str::words (strip_tags($complaint->subject),$words=1,'.') }}</td>
                                        <td >{{ Str::words (strip_tags( $complaint->message),$words=1,'..') }}</td>
                                        <td>{{ $complaint->created_at->format('d-m-Y H:i') }}</td>
                                        <td><div class="dropdown">
                                    <button  data-bs-toggle="dropdown">
                                        <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                        </button>
                                        
                                        <ul class="dropdown-menu">
                                            <li>
                                                <form action="{{ route('admin.complaints.delete', $complaint->id) }}" method="POST" onsubmit="return confirm('Are you sure to delete this complaint?');">
                                                    <li><a class="dropdown-item" href="{{ route('View.complaints',$complaint->id) }}"> <i class="fa fa-eye" aria-hidden="true" ></i> View</a></li>
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="dropdown-item text-danger">Delete</button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div></td>
                                    </tr>
                                    
                                        
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No complaints found.</td>
                                    </tr>
                                    @endforelse
                                    

                                
                                </tbody>
                            </table>
                        </div>
                        <div>
                        </div>
                    </div>
                </div>

                </div>
            </div>
        </div>
    </section>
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
 @endsection

 @section('customjs')
 
 @endsection


