@extends('layouts.manager-layout')

@section('title', 'Promotions & Discounts - CaféEase Manager')

@section('content')
    <div class="page-title">
        <h2><i class="fas fa-tag me-2"></i>Promotions & Discounts</h2>
        <a href="{{ route('manager.promotions.create') }}" class="btn-add">
            <i class="fas fa-plus me-2"></i>Create Promotion
        </a>
    </div>

    <div class="manager-card">
        <div class="empty-state">
            <i class="fas fa-sparkles"></i>
            <h4>No Active Promotions</h4>
            <p>Create promotional offers and discounts to boost sales and attract customers.</p>
            <a href="{{ route('manager.promotions.create') }}" class="btn-add">
                <i class="fas fa-plus me-2"></i>Create Your First Promotion
            </a>
        </div>
    </div>
@endsection
