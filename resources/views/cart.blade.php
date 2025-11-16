@extends('layouts.home')
@section('title')
    Pesananku - 
@endsection
@section('content')
    <livewire:cart :carts="$carts"/>
@endsection