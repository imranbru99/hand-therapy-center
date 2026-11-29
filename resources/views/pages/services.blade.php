@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Tendora provides certified hand therapy, custom orthoses, tendon and fracture rehab, edema management, repetitive-strain recovery, and return-to-work conditioning across Greater Portland.</p>
        <div class="grid-3">
            @foreach([
                ['post-op-hand-rehab','Post-Op Hand Rehab','https://images.unsplash.com/photo-1576765608866-5b51046452be?auto=format&fit=crop&w=1600&q=80'],
                ['custom-splinting','Custom Splinting','https://images.unsplash.com/photo-1581594693702-fbdc51b2763b?auto=format&fit=crop&w=1600&q=80'],
                ['fracture-recovery','Fracture Recovery','https://images.unsplash.com/photo-1581056771107-24ca5f033842?auto=format&fit=crop&w=1600&q=80'],
                ['tendon-repair-rehab','Tendon Repair Rehab','https://images.unsplash.com/photo-1576765608535-5f04d1e3d045?auto=format&fit=crop&w=1600&q=80'],
                ['repetitive-strain-recovery','Repetitive-Strain Recovery','https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?auto=format&fit=crop&w=1600&q=80'],
                ['return-to-work-conditioning','Return-to-Work Conditioning','https://images.unsplash.com/photo-1554224154-26032ffc0d07?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
