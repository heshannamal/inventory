@extends('layouts.app')

@section('content')

    <style>
        .card {
            animation: fadeIn 0.6s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        body {
            background: linear-gradient(to bottom right, #f8f9fa, #eef1f5);
        }
    </style>

    @section('topic')
        <div>
            <span class="top_topic_text">POS</span>
        </div>
    @endsection

    <div class="col-lg-12 mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow-sm border-0 text-center p-5" style="border-radius: 12px;">

                    {{-- Icon --}}
                    <div class="mb-4">
                        <i class="fas fa-cash-register" style="font-size: 50px; color: #6c757d;"></i>
                    </div>

                    {{-- Title --}}
                    <h2 class="mb-2 fw-bold">POS Module Coming Soon</h2>

                    {{-- Description --}}
                    <p class="text-muted mb-4">
                        We're working on bringing a powerful Point of Sale system to streamline your sales and inventory
                        operations.
                    </p>

                    {{-- Progress bar --}}
                    <div class="progress mb-4" style="height: 8px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 60%;"></div>
                    </div>

                    <small class="text-muted d-block mb-4">Development in progress...</small>

                    {{-- Actions --}}
                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
                            Go Back
                        </a>

                        {{-- <a href="#" class="btn btn-success">
                            Notify Me
                        </a> --}}
                    </div>

                </div>

            </div>
        </div>
    </div>

@endsection