@extends('front.layouts.app')

 @section('main')
     
<section class="section-4 bg-2">    
    <div class="container pt-5">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb" class=" rounded-3 p-3">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.Query') }}"><i class="fa fa-arrow-left" aria-hidden="true"></i> &nbsp;Back to Querys</a></li>
                    </ol>
                </nav>
            </div>
        </div> 
    </div>
    
    <div class="container job_details_area">
        <div class="row pb-5">
            <div class="col-md-10">
                @include('front.message')
                <div class="card shadow border-0">
                    <div class="job_details_header">
                        <div class="single_jobs white-bg d-flex justify-content-between">
                        <table class="table">
                        <div class="jobs_left d-flex align-items-center">
                                <thead class="bg-white" >
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                {{-- <tbody class="border-0">
                                    @forelse($suggestions as $suggestion)
                                    <tr>
                                        <td>{{ $suggestion->id }}</td>
                                        <td>{{ $suggestion->name }}</td>
                                        <td>{{ $suggestion->email }}</td>
                                        <td>{{ $suggestion->created_at->format('d-m-Y H:i') }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No complaints found.</td>
                                    </tr>
                                    @endforelse
                                </tbody> --}}
                            </table>
                            </div>
                        </div>
                    </div>
                    {{-- <div class="descript_wrap white-bg">
                        <table class="table bg-white">
                                <th>SUBJECT:</th>
                                <td >{{ $suggestion->subject}}</td>
                        </table>
                            <hr>
                        <table class="table bg-white">
                                <th>Message:</th>
                                <td>{{ $suggestion->message }}</td> 
                        </table>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

