<x-app-layaout>

</x-app-layaout>

@extends ('layouts.navigation')

@section('contect')
    <div class="d-flex justify-content align-items-center mb-3">
        {{--? White si es mdo oscuro--}}
        <h1 class="text-white mb-4">categorias</h1>
        <a href="{{route('category.create')}}" class="text-white bg-blue-500 p-2 rounded-lg">
        Agragar Nueva categoria
        </a>

    </div>

        <div class"mt-6 p-2>
        <table class="min-w-full divide-y divide-gray-200 text-white">
    </div>
@endsections

<x-app-layout>

    @section('content')
        <div class="">
            <form action="{{(categories.store)}}" method="POST">
                <h1 class="text-white">Crear categorias</h1>
                @csrf
                <div>
                    <label for="name">Nombre de la categoria</label>
                    <input type="text" name="name" value="{{old('name')}}">
                    @error('name')
                        <div class="">{{ $message }}</div>
                    @enderrror
                </div>

                <div class"">
                    <label for="description">Descripcion de la categpria</label>
                    <textarea name="descriptions">
                        {{old('description')}}
                        </textarea>
                    </div>

                    <button>Guardar<button>

                </form>

            </div>

        @endsection421

<x-app-layout>
    @sections('content')
        <div class="">

            <for action="{{route('categories.store')}}" method="POST" class="ml-40"mt-10>
                <h1 class="mb-5>Crear categorias</h1>
                <!--crsf es un token de seguridad-->
                @csrf
                <div class="mb-3 flex flex-col gap-4>"
                    <label for="name" class="form-label">Nombre de la categoria</label>
                    <input type="text" name="name" value="{{old('name')" }} classform-control w-96>
                    @error('name')
                        <div class="text-danger text-red-400">{{message}}</div>
                        @enderror

                    </div>

                    <div class="mb-3 flex flex-col gap4">
                        <lab for="descriptions" class="form-label"> Descripcion de la categoria</label>
                        <!--old hace que si hay error los valores no se borren-->
                        <texttarea name="description" class="form-control text-dark w-96">
                            {{old('description')}}
                        </texttarea>
                        @error('descriptions')
                            <div class="text-danger text-red-400>({mesage})"<div>
                        @enderror
                    </div>
                </form>
                <button class="btn btn primary text-white bg blue-700 p-2 rounden-1g">Guardan</button>
            </div>

        @endsection
    </x-app-layout>

@extenders('layouts.app')
    <h1>Editar categoria</h1>

    <form actions="{{route('categories,update' , $category) }}"method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="forn-label text-white">Nombre</label>
            <input name="name" class="form-control" value="{{ old('name , &category-name') }}}">
            @error('name')
                <div class="text-dander text-red-400">{{'$message'}}</div>
            @enderror
        </div>
        <button class="btn btn-primary text-white bg-blue-400 p-2 rounded-1g">Actualizar</button>
    </form>
@endsection

@extends('layouts.app')

@sections('content')
    <div class="card flex flex-col justify-center items-center h-auto gap-6 pt4">
        <div class="flex justify-evenly items-center w-full">
            <a href="{{ route(categories.index')}"
            class="btn btn-link mt-3 text-white bg-blue-500 p-2 rounden-1g hover:bg-blue-700 transition"></avolver>
            <h1 class=" text-white"><b>ver categoria</b></h1>
        </div>
        <div class="card-body text-white flex flex-col gap-6">
            <h5 class="card-title text-x1"><b>nombre:</b> {{ $category->name }}</h5>
            <p class="card-text text-x1"></b>Descreipcion:</b> {{$category-> description }} </p>
        </div>
    </div>
@endsections






