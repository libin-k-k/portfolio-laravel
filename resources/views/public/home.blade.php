@extends('public.layouts.app')

@section('content')
    <x-public::navbar :navigation="$navigation" />
    <main id="main">
        <x-public::banner :banner="$banner" />
        <x-public::proof-bar :proof="$proof" />
        <x-public::services :services="$services" />
        <x-public::industries :industries="$industries" />
        <x-public::writing :writing="$writing" />
        <x-public::work :work="$work" />
        <x-public::approach :approach="$approach" />
        <x-public::experience :experience="$experience" />
        <x-public::packages :packages="$packages" :skills="$skills" />
        <x-public::architectures :architectures="$architectures" />
        <x-public::engagement :engagement="$engagement" />
        <x-public::contact-strip :profile="$profile" />
    </main>
@endsection
