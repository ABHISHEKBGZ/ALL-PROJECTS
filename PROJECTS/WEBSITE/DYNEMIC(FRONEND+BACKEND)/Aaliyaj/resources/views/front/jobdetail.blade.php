@extends('front.layouts.app')

 @section('main')
     
<section class="section-4 bg-2">    
    <div class="container pt-5">
        <div class="row">
            <div class="col">
                <div aria-label="breadcrumb" class=" rounded-3 p-3">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('jobs') }}"><i class="fa fa-arrow-left" aria-hidden="true"></i> &nbsp;Back to Jobs</a></li>
                    </ol>
                </div>
            </div>
        </div> 
    </div>
    <div class="container job_details_area">
        <div class="row pb-5">
            <div class="col-lg-8 col-md-12">
                @include('front.message')
                <div class="card shadow border-0">
                    <div class="job_details_header">
                        <div class="single_jobs white-bg d-flex justify-content-between">
                            <div class="jobs_left d-flex align-items-center">
                                
                                <div class="jobs_conetent">
                                    <a href="#" style="color:black;">
                                        <h4>{{ $job->title }}</h4>
                                    </a>
                                    <div class="links_locat d-flex align-items-center">
                                        <div class="location">
                                            <p> <i class="fa fa-map-marker"></i> {{ $job->location }}</p>
                                        </div>
                                        <div class="location">
                                            <p> <i class="fa fa-clock-o"></i> {{ $job->jobType->name }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="jobs_right">
                                <div class="apply_now">
                                    <a class="heart_mark" onclick="saveJob( {{ $job->id }} )" href="javascript:void(0);"> <i class="fa fa-heart-o" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="descript_wrap white-bg">
                        <div class="single_wrap">
                            <h4>Job description</h4>
                            @if (!empty(($job->description)))
                                <p>{!! nl2br($job->description) !!}</p>
                            @endif
                        </div>
                            @if (!empty(($job->responsibility)))
                            <div class="single_wrap">
                            <h4>Responsibility</h4>
                                <p> {!!  nl2br($job->responsibility) !!}</p>
                            </div>
                            @endif
                            @if (!empty(($job->qualifications)))
                            <div class="single_wrap">
                                <h4>Qualifications</h4>
                                <p>{!! nl2br($job->qualifications) !!}</p>
                            </div>
                            @endif
                            @if (!empty(($job->benefits)))
                            <div class="single_wrap">
                                <h4>Benefits</h4>
                                <p>{!!  nl2br($job->benefits) !!}</p>
                            </div>
                            @endif
                        <div class="border-bottom"></div>
                        <div class="pt-3 text-end">
                            @if (Auth::check())
                                <a  onclick="saveJob( {{ $job->id }} )" class="btn btn-secondary">Save</a>
                            @else
                                <a href="javascript:void(0);" class="btn btn-secondary disabled">Login to Save</a>
                            @endif
                            @if (Auth::check())
                                <button  onclick="applyJob( {{ $job->id }} )" class="btn btn-primary">Apply</button>
                            @else
                                <a href="javascript:void(0);" class="btn btn-primary disabled">Login to Apply</a>
                            @endif
                        </div>
                    </div>
                </div>
                @if (Auth::user())
                    @if (Auth::user()->id == $job->user_id)
                        <div class="card shadow border-0 mt-4">
                            <div class="job_details_header">
                                <div class="single_jobs white-bg d-flex justify-content-between">
                                    <div class="jobs_left d-flex align-items-center">
                                        <div class="jobs_conetent">
                                                <h4>Applicants</h4>
                                        </div>
                                    </div>
                                    <div class="jobs_right">
                                    </div>
                                </div>
                            </div>
                            <div class="descript_wrap white-bg">
                            <div class="applicants-list">
                                @if ($applications->isNotEmpty())
                                    @foreach ($applications as $application)
                                        <div class="applicant-item">
                                            <h5>{{ $application->user->name }}</h5>
                                            <p><strong>Email:</strong> {{ $application->user->email }}</p>
                                            <p><strong>Mobile:</strong> {{ $application->user->mobile }}</p>
                                            <p><strong>Applied Date:</strong> {{ \Carbon\Carbon::parse($application->applied_date)->format('d M, Y') }}</p>
                                            <p><strong>Status:</strong>
                                                <select name="" id="">
                                                    <option value="0" {{ ($application->job->status == 0) ? 'selected' : ''}}>block</option>
                                                    <option value="1" {{ ($application->job->status == 1) ? 'selected' : ''}}>Active</option>
                                                </select>
                                            </p>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="applicant-item">
                                        <p>Applicants not found.</p>
                                    </div>
                                @endif
                            </div>
                            <table class="table table-striped">
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Mobile</th>
                                        <th>Applied Date</th>
                                        <th>Status</th>
                                    </tr>
                                    @if ($applications->isNotEmpty())
                                        @foreach ($applications as $application)
                                            <tr>
                                                <td>{{ $application->user->name }}</td>
                                                <td>{{ $application->user->email }}</td>
                                                <td>{{ $application->user->mobile }}</td>
                                                <td>
                                                    {{
                                                \Carbon\Carbon::parse($application->applied_date)->format('d M, Y')
                                                    }}
                                                </td>
                                                <td>
                                                    <select name="" id="">
                                                        <option value="0" {{ ($application->job->status == 0) ? 'selected' : ''}}>block</option>
                                                        <option value="1" {{ ($application->job->status == 1) ? 'selected' : ''}}>Active</option>
                                                    </select>
                                                </td>
                                            </tr>
                                        @endforeach
                                        @else
                                            <tr>
                                                <td colspan="3">Applicants not found.</td>
                                            </tr>
                                    @endif
                            </table>
                            </div>
                        </div>
                    @endif
                @endif
            </div>
            <div class="col-lg-4 col-md-12">
                <div class="card shadow border-0">
                    <div class="job_sumary">
                        <div class="summery_header pb-1 pt-4">
                            <h3>Job Summery</h3>
                        </div>
                        <div class="job_content pt-3">
                            <ul>
                                <li>Serving From: <span>{{ \Carbon\Carbon::parse($job->created_at )->format('d M, Y') }}</span></li>
                                <li>Vacancy: <span>{{ $job->vacancy }}</span></li>
                               
                                 @if (!empty(($job->salary)))
                                      <li>Cost: <span>{{ $job->salary }}</span></li>
                                @endif
                              
                                 @if (!empty(($job->location)))
                                          <li>Location: <span>{{ $job->location }}</span></li>
                                @endif
                                <li>Service Timing: <span>{{ $job->jobType->name }}</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card shadow border-0 my-4">
                    <div class="job_sumary">
                        <div class="summery_header pb-1 pt-4">
                            <h3>Workperson Details</h3>
                        </div>
                        <div class="job_content pt-3">
                            <ul>
                                <li>Name: <span>{{ $job->user->name}}</span></li>
                                   @if ($categories)
                                        @foreach ($categories as $category)
                                            <li value="{{ $category->id }}">Profession: <span>{{ $category->name }}</span></li>
                                        @endforeach
                                    @endif
                                           <li>Office location: <span>{{ $job->user->location }}</span></li>
                                        <li>Official Email: <span>{{ $job->user->email }}</span></li>
                                 @if (!empty(($job->company_website)))
                                         <li>Webite: <span><a href="{{ $job->company_website }}">{{ $job->company_website }}</a></span></li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

 @endsection

 @section('customCss')
<style>
    @media (max-width: 767px) {
        .job_details_area .row {
            display: flex;
            flex-direction: column;
        }
        .job_details_area .col-lg-8 {
            order: 2;
            padding-left: 10px;
            padding-right: 10px;
        }
        .job_details_area .col-lg-4 {
            order: 1;
            padding-left: 10px;
            padding-right: 10px;
        }
        .job_details_header .single_jobs {
            flex-direction: column;
            align-items: flex-start !important;
            padding: 25px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .job_details_header .jobs_left {
            margin-bottom: 25px;
            width: 100%;
        }
        .job_details_header .jobs_right {
            align-self: flex-end;
            width: 100%;
            text-align: center;
        }
        .descript_wrap {
            padding: 25px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .job_sumary {
            padding: 25px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .job_content ul li {
            font-size: 18px;
            margin-bottom: 15px;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .job_content ul li:last-child {
            border-bottom: none;
        }
        .pt-3.text-end {
            text-align: center !important;
            padding-top: 25px !important;
        }
        .pt-3.text-end .btn {
            width: 100%;
            margin-bottom: 15px;
            padding: 15px;
            font-size: 18px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .breadcrumb {
            margin-bottom: 25px;
            background: #fff;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .breadcrumb-item a {
            font-size: 18px;
            padding: 10px 0;
            color: #007bff;
        }
        .table {
            display: none;
        }
        .applicants-list {
            display: block;
        }
        .applicants-list .applicant-item {
            background: #fff;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            border-left: 4px solid #007bff;
        }
        .applicant-item h5 {
            margin-bottom: 10px;
            font-size: 16px;
        }
        .applicant-item p {
            margin-bottom: 5px;
            font-size: 14px;
        }
        .card {
            margin-bottom: 25px;
            border: none;
        }
        .single_wrap h4 {
            font-size: 22px;
            margin-bottom: 20px;
            color: #333;
        }
        .single_wrap p {
            font-size: 16px;
            line-height: 1.7;
        }
        .summery_header h3 {
            font-size: 24px;
            color: #333;
        }
        .apply_now {
            margin-top: 15px;
        }
        .heart_mark {
            font-size: 28px;
            padding: 12px;
            background: #fff;
            border-radius: 50%;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .jobs_conetent h4 {
            font-size: 24px;
            margin-bottom: 10px;
        }
        .links_locat {
            margin-bottom: 15px;
        }
        .links_locat .location {
            margin-bottom: 8px;
        }
        .links_locat .location p {
            font-size: 16px;
        }
    }
</style>
@endsection

@section('customjs')
 <script type="text/javascript">
    function applyJob(id){
        if(confirm("Are you sure want to apply on this job?")){
            $.ajax({
                url: '{{ route("applyJob") }}',
                type: 'post',
                data: {id:id},
                dataType: 'json',
                success: function(response){
                    window.location.href="{{ url()->current() }}";
                }

            });
        }

        }

    function saveJob(id){
            $.ajax({
                url: '{{ route("saveJob") }}',
                type: 'post',
                data: {id:id},
                dataType: 'json',
                success: function(response){
                    window.location.href="{{ url()->current() }}";
                }

            });
     }
</script>
 @endsection