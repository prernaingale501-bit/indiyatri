@extends('layouts.voy')
@section('skin','journey')
@section('title',$scene===1?'Global Explorer':'Discover Japan')
@section('content')
@include('journey.scene')
@endsection
