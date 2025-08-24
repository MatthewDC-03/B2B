@extends('layouts.main')
<x-user-navbar :products="$products"/>

<h1 class="p-96" >Name:{{$product->name}}, Price: {{$product->price}}</h1>