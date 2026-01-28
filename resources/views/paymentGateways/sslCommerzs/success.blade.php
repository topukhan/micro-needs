@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <i class="fas fa-check-circle text-success me-2"></i>
                    <h4 class="mb-0">Payment Successful</h4>
                </div>
                
                <div class="card-body text-center">
                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                    </div>
                    
                    <h2 class="text-success mb-3">Thank You!</h2>
                    <p class="lead mb-4">Your payment has been processed successfully.</p>
                    
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    
                    @if(session('info'))
                        <div class="alert alert-info">
                            {{ session('info') }}
                        </div>
                    @endif
                    
                    <div class="mt-4">
                        <a href="{{ route('gateway.sslcommerz.index') }}" class="btn btn-primary me-2">
                            <i class="fas fa-arrow-left me-1"></i> Make Another Payment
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