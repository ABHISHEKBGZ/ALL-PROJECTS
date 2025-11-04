@extends('front.layouts.app')

@section('main')

<div class="container">
    <div class="container">
        <div class="row">
            <div class="col">
                <div aria-label="breadcrumb" class=" rounded-3 pt-3">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa fa-arrow-left" aria-hidden="true"></i> &nbsp;Back to Home</a></li>
                    </ol>
                </div>
            </div>
        </div> 
    </div>
    <h2 style="text-align: center;">Complaint</h2>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('complaint.submit') }}">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            @if(!Auth::check())	
                <input type="text" name="name" class="form-control" value="{{ old('name') }}">
            @else
                <input type="text" name="name" class="form-control" value="{{ $user->name }}">
            @endif
            @error('name')<small class="text-danger" >{{ $message }}</small>@enderror
        </div>
        <div class="mb-3">
            <label>Email</label>
            @if(!Auth::check())
                <input type="text" name="email" class="form-control" value="{{ old('name') }}">
            @else
                <input type="text" name="email" class="form-control" value="{{ $user->email }}">
            @endif
            @error('email')<small class="text-danger">{{ $message }}</small>@enderror
        </div>
        <div class="mb-3">
            <label>Subject</label>
            <input type="text" name="subject" class="form-control" value="{{ old('subject') }}">
            @error('subject')<small class="text-danger">{{ $message }}</small>@enderror
        </div>
        <div class="mb-3">
            <label>COMPLAINT</label>
            <textarea name="message" class="form-control" style="height:160px;">{{ old('message') }}</textarea>
            @error('message')<small class="text-danger" >{{ $message }}</small>@enderror
        </div>
        <button type="submit" class="btn btn-primary mb-5">Send Message</button>
    </form>
</div>
 @endsection

 @section('customjs')
 
 @endsection
