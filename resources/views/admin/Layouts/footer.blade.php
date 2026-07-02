@extends('admin.layouts.app')

@section('content')

<h2 class="text-3xl font-bold mb-6">

    Welcome Administrator 👋

</h2>

<div class="grid grid-cols-4 gap-6">

    <div class="bg-white p-6 rounded-lg shadow">

        <h3 class="text-gray-500">Pharmacies</h3>

        <p class="text-3xl font-bold">0</p>

    </div>

    <div class="bg-white p-6 rounded-lg shadow">

        <h3 class="text-gray-500">Patients</h3>

        <p class="text-3xl font-bold">0</p>

    </div>

    <div class="bg-white p-6 rounded-lg shadow">

        <h3 class="text-gray-500">Riders</h3>

        <p class="text-3xl font-bold">0</p>

    </div>

    <div class="bg-white p-6 rounded-lg shadow">

        <h3 class="text-gray-500">Products</h3>

        <p class="text-3xl font-bold">0</p>

    </div>

</div>

@endsection