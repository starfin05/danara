@extends('layouts.admin')

@section('title','Dashboard Admin')

@section('content')

@include('admin.partials.header')

@include('admin.partials.stats')

@include('admin.partials.pending-table')

@include('admin.partials.verified-payments')

@endsection