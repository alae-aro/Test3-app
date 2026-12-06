@extends('layout.home')

@section('content')
    <h1>Dashboard</h1>

    <section class="content-card" style="margin-bottom: 24px;">
        <h2>Revenue</h2>
        <canvas id="revenueChart"></canvas>
    </section>

    <section class="content-card">
        <h2>Sales</h2>
        <canvas id="salesChart"></canvas>
    </section>
@endsection