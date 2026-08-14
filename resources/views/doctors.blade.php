@extends('layouts.app')

@section('title', 'Our Specialists - GIMS Hospital')

@section('content')
  @include('partials.home.doctors', ['showAllDoctors' => true])
@endsection
