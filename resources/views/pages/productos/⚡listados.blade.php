<?php

use Livewire\Component;

new class extends Component
{
};
?>

@extends('layouts.app')
@section('contenido')

{{-- Matriz de roles: crear o editar productos solo admin --}}
@section('form')
@can('es-admin')
    @livewire('productos-form')
@endcan

@livewire('productos-index')

@endsection
