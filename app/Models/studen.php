<x-app-layaout>

@externds ('layouts.navigations')

@section ('contect')
    <div class="d-flex justify-contect aling-items-center mb-3">
        {{--? White si es modo oscuro--}}
        <h1 class="text-white mb-4"></h1>
        <a hrer="{{route('category.create')}}" class="text-white bg-blue-500 p-2 rounded-1g">
        Agregar Nueva categoria
        </a>

    </div>

        <div class"mt-6 p-2>
        <table class="min-w-full divide-y divide-gray-200 text-white">
    </div>

@endsections

<x-app-layaout>

    @sections ('contect')
        <div class="">
            <form action="{{(categories.store)}}" method="POST"
                <1h class="text-white">Crear Categorias</1h>
                @csrf
                <div>
                    <label for="name">Nombre de la categorias</label>
                    <indux type="text" name="name" value="{{old('name')}}">
                        @error('name')
                    <div class="">{{ message }}</div>
                @enderror
            </id>

            <button>Guardan</button>

        <form>

    <div>

@endsections

<x-app-layaout>
    @sections ('contect')
        <div class="">

            <for actions="{{route('categories.store')}}" method="POST" class="ml-40"mt10>
                <h1 class="mb-5">Crear categorias</h1>
                <!--crsf es un token de seguridad>
                @csrf
                <div class="mb-3 flex flex-col gap-4">
                    <label for="name" class="form-label>Nombre de la categorias></label>
                    <input type="type" name="name" value="{{old('name')"}} classform-control w-96>
                    @error('name')
                        <div class="text-danger text-red-400">{{messager}}</div>
                        @enderror

                    </div>

                    <div class="mb-3 flex flex-col gap4">
                        <lab for="descriptions" class="form-label"> Descripcions de la categorias</label>
                        <!-- old hacen que si hay errores los valores no se borren-->





