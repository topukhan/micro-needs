@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <i class="fas fa-times-circle text-danger me-2"></i>
                    <h4 class="mb-0">Payment Failed</h4>
                </div>
                
                <div class="card-body text-center">
                    <div class="mb-4">
                        <i class="fas fa-times-circle text-danger" style="font-size: 4rem;"></i>
                    </div>
                    
                    <h2 class="text-danger mb-3">Payment Failed</h2>
                    <p class="lead mb-4">Unfortunately, your payment could not be processed.</p>
                    
                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif
                    
                    <div class="mt-4">
                        <a href="{{ route('gateway.sslcommerz.index') }}" class="btn btn-primary me-2">
                            <i class="fas fa-redo me-1"></i> Try Again
                        </a>
                        <a href="/" class="btn btn-secondary">
                            <i class="fas fa-home me-1"></i> Go Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection