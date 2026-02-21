@extends('layouts.manager-layout')

@section('title', 'Customer Feedback - CaféEase Manager')

@section('content')
    <div class="page-title">
        <h2><i class="fas fa-comments me-2"></i>Customer Feedback</h2>
    </div>

    <div class="manager-card">
        <div class="empty-state">
            <i class="fas fa-message"></i>
            <h4>No Customer Feedback Yet</h4>
            <p>Feedback will appear here as customers submit their ratings and comments via QR codes on receipts.</p>
        </div>
    </div>
@endsection
