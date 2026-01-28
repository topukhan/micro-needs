@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <i class="fas fa-ban text-warning me-2"></i>
                    <h4 class="mb-0">Payment Cancelled</h4>
                </div>
                
                <div class="card-body text-center">
                    <div class="mb-4">
                        <i class="fas fa-ban text-warning" style="font-size: 4rem;"></i>
                    </div>
                    
                    <h2 class="text-warning mb-3">Payment Cancelled</h2>
                    <p class="lead mb-4">You have cancelled the payment process.</p>
                    
                    <div class="alert alert-info">
                        If you cancelled by mistake or want to try again, you can initiate a new payment from the beginning.
                    </div>
                    
                    <div class="mt-4">
                        <a href="{{ route('gateway.sslcommerz.index') }}" class="btn btn-primary me-2">
                            <i class="fas fa-arrow-left me-1"></i> Try Again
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