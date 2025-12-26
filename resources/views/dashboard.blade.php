@extends('layouts.app')

@section('title', 'Dashboard - CJS Accommodation')

@section('pageTitle', 'Dashboard')
@section('pageSubtitle', 'Real-time overview of accommodation statistics')
@section('icon', 'tachometer-alt')

@section('content')
    <livewire:dashboard />
@endsection

@push('scripts')
<script>
    // Auto-refresh dashboard data every 30 seconds
    setInterval(() => {
        Livewire.dispatch('refreshDashboard');
    }, 30000);
    
    // Initialize dashboard animations
    document.addEventListener('DOMContentLoaded', function() {
        // Add animations to stat cards
        const statCards = document.querySelectorAll('.stat-card');
        statCards.forEach((card, index) => {
            card.style.animationDelay = `${index * 100}ms`;
            card.classList.add('animate__animated', 'animate__fadeInUp');
        });
        
        // Initialize tooltips
        const tooltips = document.querySelectorAll('[data-tooltip]');
        tooltips.forEach(tooltip => {
            tooltip.addEventListener('mouseenter', function() {
                const tooltipText = this.getAttribute('data-tooltip');
                const tooltipEl = document.createElement('div');
                tooltipEl.className = 'absolute z-50 px-3 py-2 text-sm text-white bg-gray-900 rounded-lg shadow-lg';
                tooltipEl.textContent = tooltipText;
                tooltipEl.style.top = `${this.offsetTop - 40}px`;
                tooltipEl.style.left = `${this.offsetLeft}px`;
                tooltipEl.id = 'tooltip-' + Date.now();
                document.body.appendChild(tooltipEl);
                this.dataset.tooltipId = tooltipEl.id;
            });
            
            tooltip.addEventListener('mouseleave', function() {
                const tooltipId = this.dataset.tooltipId;
                if (tooltipId) {
                    const tooltipEl = document.getElementById(tooltipId);
                    if (tooltipEl) {
                        tooltipEl.remove();
                    }
                }
            });
        });
    });
    
    // Listen for Livewire events
    document.addEventListener('livewire:init', () => {
        Livewire.on('dashboardRefreshed', () => {
            // Show refresh notification
            showNotification('success', 'Dashboard data refreshed successfully');
            
            // Reinitialize charts if needed
            if (typeof initializeCharts === 'function') {
                initializeCharts();
            }
        });
    });
</script>
@endpush