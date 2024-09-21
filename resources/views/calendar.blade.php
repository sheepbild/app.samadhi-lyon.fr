@extends('layouts.app')

@section('title', 'Calendar •')

@section('content')
    <div>
        <x-frontend.disciplines.schedule :discipline="$discipline" :nextDate="$nextDate" ></x-frontend.disciplines.schedule>
    </div>
@endsection

