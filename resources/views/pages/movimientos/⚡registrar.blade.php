<?php

use Livewire\Component;

new class extends Component
{
};
?>

@extends('layouts.app')
@section('contenido')
    @livewire('movimiento-registrar')
    @livewire('producto-kardex')
@endsection


@section('form')
 @can('registrar-movimiento')
 @livewire('movimientos-form')
 @endcan
@endsection